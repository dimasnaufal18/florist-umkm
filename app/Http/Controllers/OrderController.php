<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductCatalog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer.user', 'deliveryZone'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::with('user')
            ->whereHas('user', function ($query) {
                $query->where('role', User::ROLE_CUSTOMER);
            })
            ->orderBy('id')
            ->get();

        $deliveryZones = DeliveryZone::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = ProductCatalog::where('is_available', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('orders.create', compact(
            'customers',
            'deliveryZones',
            'products'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => [
                'required',
                'integer',
                Rule::exists('customers', 'id')->where(function ($query) {
                    $query->whereIn(
                        'user_id',
                        User::where('role', User::ROLE_CUSTOMER)->select('id')
                    );
                }),
            ],
            'delivery_zone_id' => [
                'required',
                'integer',
                'exists:delivery_zones,id',
            ],
            'recipient_name' => [
                'required',
                'string',
                'max:100',
            ],
            'recipient_phone' => [
                'required',
                'string',
                'max:20',
            ],
            'delivery_address' => [
                'required',
                'string',
            ],
            'delivery_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'delivery_time' => [
                'nullable',
                'date_format:H:i',
            ],
            'greeting_text' => [
                'nullable',
                'string',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.product_catalog_id' => [
                'required',
                'integer',
                'distinct',
                'exists:product_catalogs,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'items.*.notes' => [
                'nullable',
                'string',
            ],
        ]);

        $order = DB::transaction(function () use ($validated) {
            $customer = Customer::findOrFail($validated['customer_id']);

            $deliveryZone = DeliveryZone::whereKey(
                $validated['delivery_zone_id']
            )->lockForUpdate()->firstOrFail();

            if (!$deliveryZone->is_active) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'delivery_zone_id' => 'Zona pengiriman sudah tidak aktif.',
                ]);
            }

            $subtotal = 0;
            $orderItems = [];

            foreach ($validated['items'] as $item) {
                $product = ProductCatalog::whereKey(
                    $item['product_catalog_id']
                )->lockForUpdate()->firstOrFail();

                $quantity = (int) $item['quantity'];

                if (!$product->is_available) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'items' => "Produk {$product->name} tidak tersedia.",
                    ]);
                }

                if ($product->stock < $quantity) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}.",
                    ]);
                }

                $unitPrice = (int) $product->price;
                $itemSubtotal = $unitPrice * $quantity;

                $subtotal += $itemSubtotal;

                $orderItems[] = [
                    'product' => $product,
                    'product_name' => $product->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => $itemSubtotal,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            $shippingFee = (int) $deliveryZone->shipping_fee;
            $totalAmount = $subtotal + $shippingFee;

            do {
                $orderNumber = 'ORD-' . now()->format('Ymd') . '-' .
                    Str::upper(Str::random(8));
            } while (Order::where('order_number', $orderNumber)->exists());

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_id' => $customer->id,
                'delivery_zone_id' => $deliveryZone->id,
                'recipient_name' => $validated['recipient_name'],
                'recipient_phone' => $validated['recipient_phone'],
                'delivery_address' => $validated['delivery_address'],
                'delivery_date' => $validated['delivery_date'],
                'delivery_time' => $validated['delivery_time'] ?? null,
                'greeting_text' => $validated['greeting_text'] ?? null,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total_amount' => $totalAmount,
                'order_status' => 'PENDING',
                'payment_status' => 'UNPAID',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($orderItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_catalog_id' => $item['product']->id,
                    'product_name' => $item['product_name'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                    'notes' => $item['notes'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(Order $order)
    {
        $order->load([
            'customer.user',
            'deliveryZone',
            'courier.user',
            'orderItems.productCatalog',
            'payments.verifier',
        ]);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['customer.user', 'deliveryZone', 'orderItems']);

        return view('orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => [
                'required',
                'string',
                Rule::in([
                    'PENDING',
                    'CONFIRMED',
                    'PROCESSING',
                    'READY',
                    'ON_DELIVERY',
                    'DELIVERED',
                    'CANCELLED',
                ]),
            ],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $lockedOrder->order_status;
            $newStatus = $validated['order_status'];

            $allowedTransitions = [
                'PENDING' => ['CONFIRMED', 'CANCELLED'],
                'CONFIRMED' => ['PROCESSING', 'CANCELLED'],
                'PROCESSING' => ['READY', 'CANCELLED'],
                'READY' => ['ON_DELIVERY', 'CANCELLED'],
                'ON_DELIVERY' => ['DELIVERED'],
                'DELIVERED' => [],
                'CANCELLED' => [],
            ];

            if (!in_array($newStatus, $allowedTransitions[$oldStatus] ?? [], true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'order_status' => 'Perubahan status pesanan tidak diperbolehkan.',
                ]);
            }

            if ($newStatus === 'CANCELLED') {
                if ($lockedOrder->payment_status !== 'UNPAID' ||
                    $lockedOrder->payments()->exists()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'order_status' => 'Pesanan yang memiliki catatan pembayaran tidak dapat dibatalkan melalui alur ini.',
                    ]);
                }

                $items = OrderItem::where('order_id', $lockedOrder->id)->get();

                foreach ($items as $item) {
                    if (!$item->product_catalog_id) {
                        continue;
                    }

                    $product = ProductCatalog::whereKey($item->product_catalog_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }
            }

            $updates = [
                'order_status' => $newStatus,
            ];

            if ($newStatus === 'DELIVERED') {
                $updates['delivered_at'] = $lockedOrder->delivered_at ?? now();
            }

            $lockedOrder->update($updates);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
    public function destroy(Order $order)
    {
        return redirect()
            ->route('orders.show', $order)
            ->with('error', 'Pesanan tidak dihapus agar riwayat transaksi tetap tersimpan. Gunakan pembatalan pesanan jika diperlukan.');
    }
}