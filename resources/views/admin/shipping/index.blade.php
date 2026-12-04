@php
    use App\Services\Shipping;
    $money = fn ($v) => $v === null ? '—' : '$'.number_format((float) $v, 2);
    $num = fn ($v) => \App\Models\Product::num($v);
@endphp
<x-layouts.admin title="Envíos y tarimas">
    <h1 class="font-display text-3xl font-bold">Envíos y tarimas</h1>
    <p class="mt-1 mb-6 max-w-3xl text-sm text-muted-2">
        El flete se cobra por tarima. El sistema calcula cuántas cajas de cada producto caben en una tarima con las medidas de la tarima y de cada caja.
        Después suma lo que ocupa el pedido, redondea a tarimas completas y lo multiplica por el precio del estado.
        Si un estado no tiene precio, el pedido llega como «Cotizar flete».
    </p>

    <div class="grid gap-6 xl:grid-cols-[360px_1fr]">
        {{-- 1. Tarima --}}
        <section class="card p-6">
            <h2 class="font-display text-xl font-bold">1. Medidas de la tarima</h2>
            <p class="mt-1 mb-4 text-sm text-muted-2">La tarima estándar en México es de 120 × 100 cm.</p>
            <form method="POST" action="{{ route('admin.shipping.pallet') }}" class="flex flex-col gap-4">
                @csrf @method('PUT')
                @foreach (Shipping::PALLET as $key => [$label])
                    <label class="field">{{ $label }}
                        <input class="input" type="number" step="0.1" min="1" name="{{ $key }}" value="{{ old($key, rtrim(rtrim(number_format(Shipping::pallet($key), 2, '.', ''), '0'), '.')) }}" required>
                        @error($key)<span class="error">{{ $message }}</span>@enderror
                    </label>
                @endforeach
                <button class="btn-primary rounded-full">Guardar medidas</button>
            </form>
        </section>

        {{-- 2. Cajas por tarima --}}
        <section class="card min-w-0 p-6">
            <h2 class="font-display text-xl font-bold">2. Cajas por tarima de cada producto</h2>
            <p class="mt-1 mb-4 text-sm text-muted-2">Las medidas y el peso de la caja se capturan en cada producto. Si en la planta acomodan otra cantidad, ahí mismo se puede fijar a mano.</p>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="text-muted-2"><tr>
                        <th class="px-2 py-2">Producto</th><th class="px-2 py-2">Caja (cm)</th><th class="px-2 py-2">Peso</th>
                        <th class="px-2 py-2">Por cama</th><th class="px-2 py-2">Camas</th><th class="px-2 py-2">Cajas por tarima</th><th></th>
                    </tr></thead>
                    <tbody>
                        @foreach ($products as $product)
                            @php($cap = Shipping::palletCapacity($product))
                            <tr class="border-t border-[#eef3ec]">
                                <td class="px-2 py-3 font-semibold">{{ $product->name }}</td>
                                <td class="px-2 py-3 text-muted">{{ $product->box_length_cm ? $num($product->box_length_cm).' × '.$num($product->box_width_cm).' × '.$num($product->box_height_cm) : '—' }}</td>
                                <td class="px-2 py-3 text-muted">{{ $product->box_weight_kg ? $num($product->box_weight_kg).' kg' : '—' }}</td>
                                <td class="px-2 py-3">{{ $cap['per_layer'] ?? '—' }}</td>
                                <td class="px-2 py-3">{{ $cap['layers'] ?? '—' }}</td>
                                <td class="px-2 py-3">
                                    @if ($cap['boxes'])
                                        <b>{{ $cap['boxes'] }}</b>
                                        @if ($cap['manual'])<span class="text-xs text-muted-2">(fijo)</span>@elseif ($cap['by_weight'] !== null && $cap['by_weight'] < $cap['per_layer'] * $cap['layers'])<span class="text-xs text-muted-2">(por peso)</span>@endif
                                    @else
                                        <span class="text-bio-red-700">Faltan medidas</span>
                                    @endif
                                </td>
                                <td class="px-2 py-3 text-right"><a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-bio-green-600 hover:underline">Editar</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- 3. Tarifas --}}
    <section class="card mt-6 p-6">
        <h2 class="font-display text-xl font-bold">3. Tarifas por estado</h2>
        <p class="mt-1 mb-4 text-sm text-muted-2">Precio por tarima con la fletera. Los estados apagados se muestran como «por cotizar».</p>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="text-muted-2"><tr>
                    <th class="px-2 py-2">Estado</th><th class="px-2 py-2">Envíos</th><th class="px-2 py-2">Domicilio / tarima</th>
                    <th class="px-2 py-2">Ocurre / tarima</th><th class="px-2 py-2">Mínimo</th><th class="px-2 py-2">Fletera</th><th class="px-2 py-2">Tiempo</th><th></th>
                </tr></thead>
                <tbody>
                    @foreach ($rates as $rate)
                        <tr class="border-t border-[#eef3ec] {{ $rate->is_active ? '' : 'text-muted-2' }}">
                            <td class="px-2 py-3 font-semibold">{{ $rate->state }}</td>
                            <td class="px-2 py-3">
                                @if ($rate->is_active && $rate->hasPrices())
                                    <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-900">Con tarifa</span>
                                @elseif ($rate->is_active)
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-900">Falta precio</span>
                                @else
                                    <span class="rounded-full bg-gray-200 px-2.5 py-1 text-xs font-semibold text-gray-700">Por cotizar</span>
                                @endif
                            </td>
                            <td class="px-2 py-3">{{ $money($rate->price_home_per_pallet) }}</td>
                            <td class="px-2 py-3">{{ $money($rate->price_ocurre_per_pallet) }}</td>
                            <td class="px-2 py-3">{{ $money($rate->min_charge) }}</td>
                            <td class="px-2 py-3">{{ $rate->carrier ?: '—' }}</td>
                            <td class="px-2 py-3">{{ $rate->delivery_days ?: '—' }}</td>
                            <td class="px-2 py-3 text-right"><a href="{{ route('admin.shipping.edit', $rate) }}" class="font-semibold text-bio-green-600 hover:underline">Editar</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
