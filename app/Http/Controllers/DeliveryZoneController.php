<?php

namespace App\Http\Controllers;

use App\Models\DeliveryZone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeliveryZoneController extends Controller
{
    public function index()
    {
        $deliveryZones = DeliveryZone::latest()->paginate(10);

        return view('delivery-zones.index', compact('deliveryZones'));
    }

    public function create()
    {
        return view('delivery-zones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:delivery_zones,name'],
            'description' => ['nullable', 'string'],
            'shipping_fee' => ['required', 'integer', 'min:0'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active')
            ? $request->boolean('is_active')
            : true;

        DeliveryZone::create($validated);

        return redirect()
            ->route('delivery-zones.index')
            ->with('success', 'Zona pengiriman berhasil ditambahkan.');
    }

    public function show(DeliveryZone $deliveryZone)
    {
        return view('delivery-zones.show', compact('deliveryZone'));
    }

    public function edit(DeliveryZone $deliveryZone)
    {
        return view('delivery-zones.edit', compact('deliveryZone'));
    }

    public function update(Request $request, DeliveryZone $deliveryZone)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('delivery_zones', 'name')->ignore($deliveryZone->id),
            ],
            'description' => ['nullable', 'string'],
            'shipping_fee' => ['required', 'integer', 'min:0'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if ($request->has('is_active')) {
            $validated['is_active'] = $request->boolean('is_active');
        }

        $deliveryZone->update($validated);

        return redirect()
            ->route('delivery-zones.index')
            ->with('success', 'Zona pengiriman berhasil diperbarui.');
    }

    public function destroy(DeliveryZone $deliveryZone)
    {
        if ($deliveryZone->orders()->exists()) {
            return redirect()
                ->route('delivery-zones.index')
                ->with('error', 'Zona pengiriman tidak dapat dihapus karena sudah digunakan oleh pesanan.');
        }

        $deliveryZone->delete();

        return redirect()
            ->route('delivery-zones.index')
            ->with('success', 'Zona pengiriman berhasil dihapus.');
    }
}
