<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Setting;
use App\Models\ShippingRate;
use App\Services\Shipping;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingController extends Controller
{
    public function index(): View
    {
        // Asegura que existan los 32 estados aunque la base se haya creado antes del módulo.
        foreach (ShippingRate::STATES as $state) {
            ShippingRate::query()->firstOrCreate(['state' => $state]);
        }

        return view('admin.shipping.index', [
            'rates' => ShippingRate::query()->orderByDesc('is_active')->orderBy('state')->get(),
            'products' => Product::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function updatePallet(Request $request): RedirectResponse
    {
        $rules = collect(Shipping::PALLET)->map(fn () => ['required', 'numeric', 'min:1'])->all();
        Setting::put($request->validate($rules));

        return redirect()->route('admin.shipping.index')->with('status', 'Medidas de la tarima guardadas.');
    }

    public function edit(ShippingRate $rate): View
    {
        return view('admin.shipping.edit', ['rate' => $rate]);
    }

    public function update(Request $request, ShippingRate $rate): RedirectResponse
    {
        $data = $request->validate([
            'is_active' => ['nullable', 'boolean'],
            'price_home_per_pallet' => ['nullable', 'numeric', 'min:0'],
            'price_ocurre_per_pallet' => ['nullable', 'numeric', 'min:0'],
            'min_charge' => ['nullable', 'numeric', 'min:0'],
            'carrier' => ['nullable', 'string', 'max:120'],
            'delivery_days' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $rate->update($data);

        return redirect()->route('admin.shipping.index')->with('status', "Tarifa de {$rate->state} guardada.");
    }
}
