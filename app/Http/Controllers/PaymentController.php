<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /**
     * Menampilkan seluruh riwayat pembayaran.
     */
    public function index()
    {
        $payments = Payment::with([
            'order.customer.user',
            'verifier',
        ])
            ->latest()
            ->paginate(15);

        return view('payments.index', compact('payments'));
    }

    /**
     * Mencatat pembayaran baru.
     */
    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_type' => [
                'required',
                'in:DP,PELUNASAN,FULL',
            ],
            'amount' => [
                'required',
                'integer',
                'min:1',
            ],
            'payment_method' => [
                'required',
                'string',
                'max:50',
            ],
            'payment_date' => [
                'nullable',
                'date',
            ],
            'reference_number' => [
                'nullable',
                'string',
                'max:100',
            ],
            'proof_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        if ($order->order_status === 'CANCELLED') {
            throw ValidationException::withMessages([
                'order' => 'Pesanan yang dibatalkan tidak dapat menerima pembayaran.',
            ]);
        }

        $proofPath = null;

        if ($request->hasFile('proof_image')) {
            $proofPath = $request->file('proof_image')
                ->store('payments', 'public');
        }

        try {
            DB::transaction(function () use (
                $order,
                $validated,
                $proofPath
            ) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->order_status === 'CANCELLED') {
                    throw ValidationException::withMessages([
                        'order' => 'Pesanan yang dibatalkan tidak dapat menerima pembayaran.',
                    ]);
                }

                $reservedAmount = Payment::where('order_id', $lockedOrder->id)
                    ->whereIn('payment_status', ['PENDING', 'VERIFIED'])
                    ->sum('amount');

                $remainingAmount = $lockedOrder->total_amount - $reservedAmount;

                if ($remainingAmount <= 0) {
                    throw ValidationException::withMessages([
                        'amount' => 'Tagihan pesanan sudah lunas atau seluruh sisanya sedang menunggu verifikasi.',
                    ]);
                }

                if ($validated['amount'] > $remainingAmount) {
                    throw ValidationException::withMessages([
                        'amount' => 'Nominal pembayaran melebihi sisa tagihan yang tersedia.',
                    ]);
                }

                Payment::create([
                    'order_id' => $lockedOrder->id,
                    'payment_type' => $validated['payment_type'],
                    'amount' => $validated['amount'],
                    'payment_method' => $validated['payment_method'],
                    'payment_date' => $validated['payment_date'] ?? now(),
                    'reference_number' => $validated['reference_number'] ?? null,
                    'proof_image' => $proofPath,
                    'payment_status' => 'PENDING',
                    'notes' => $validated['notes'] ?? null,
                ]);
            });
        } catch (\Throwable $exception) {
            if ($proofPath) {
                Storage::disk('public')->delete($proofPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pembayaran berhasil dicatat dan menunggu verifikasi ADMIN.');
    }

    /**
     * Memverifikasi pembayaran.
     */
    public function verify(Payment $payment)
    {
        $orderId = $payment->order_id;

        DB::transaction(function () use ($payment, $orderId) {
            $order = Order::whereKey($orderId)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedPayment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->payment_status !== 'PENDING') {
                throw ValidationException::withMessages([
                    'payment' => 'Hanya pembayaran berstatus PENDING yang dapat diverifikasi.',
                ]);
            }

            if ($order->order_status === 'CANCELLED') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran pesanan yang dibatalkan tidak dapat diverifikasi.',
                ]);
            }

            $verifiedAmount = Payment::where('order_id', $order->id)
                ->where('payment_status', 'VERIFIED')
                ->sum('amount');

            if (($verifiedAmount + $lockedPayment->amount) > $order->total_amount) {
                throw ValidationException::withMessages([
                    'payment' => 'Verifikasi ditolak karena total pembayaran melebihi tagihan.',
                ]);
            }

            $lockedPayment->update([
                'payment_status' => 'VERIFIED',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            $newVerifiedAmount = $verifiedAmount + $lockedPayment->amount;

            $order->update([
                'payment_status' => $newVerifiedAmount >= $order->total_amount
                    ? 'PAID'
                    : 'PARTIAL',
            ]);
        });

        return redirect()
            ->route('orders.show', $orderId)
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    /**
     * Menolak pembayaran.
     */
    public function reject(Payment $payment)
    {
        $orderId = $payment->order_id;

        DB::transaction(function () use ($payment) {
            $lockedPayment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->payment_status !== 'PENDING') {
                throw ValidationException::withMessages([
                    'payment' => 'Hanya pembayaran berstatus PENDING yang dapat ditolak.',
                ]);
            }

            $lockedPayment->update([
                'payment_status' => 'REJECTED',
            ]);
        });

        return redirect()
            ->route('orders.show', $orderId)
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
}