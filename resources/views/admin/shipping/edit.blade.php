<x-layouts.admin :title="'Envíos a '.$rate->state">
    <a href="{{ route('admin.shipping.index') }}" class="text-sm text-muted-2 hover:text-ink">← Envíos y tarimas</a>
    <h1 class="mt-2 mb-6 font-display text-3xl font-bold">Envíos a {{ $rate->state }}</h1>

    <form method="POST" action="{{ route('admin.shipping.update', $rate) }}" class="card grid max-w-3xl gap-5 p-6 sm:grid-cols-2">
        @csrf @method('PUT')
        <label class="flex items-center gap-3 rounded-xl bg-paper p-4 text-sm font-semibold sm:col-span-2">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="size-5 accent-bio-green" @checked(old('is_active', $rate->is_active))>
            Calcular el flete en línea para este estado
        </label>
        <label class="field">Precio por tarima · a domicilio (MXN)<input class="input" type="number" step="0.01" min="0" name="price_home_per_pallet" value="{{ old('price_home_per_pallet', $rate->price_home_per_pallet) }}">@error('price_home_per_pallet')<span class="error">{{ $message }}</span>@enderror</label>
        <label class="field">Precio por tarima · ocurre (MXN)<input class="input" type="number" step="0.01" min="0" name="price_ocurre_per_pallet" value="{{ old('price_ocurre_per_pallet', $rate->price_ocurre_per_pallet) }}">@error('price_ocurre_per_pallet')<span class="error">{{ $message }}</span>@enderror</label>
        <label class="field">Cobro mínimo por envío (MXN)<input class="input" type="number" step="0.01" min="0" name="min_charge" value="{{ old('min_charge', $rate->min_charge) }}" placeholder="Opcional"><span class="text-xs font-normal text-muted-2">Si el pedido es chico y el cálculo da menos, se cobra este monto.</span></label>
        <label class="field">Fletera<input class="input" name="carrier" value="{{ old('carrier', $rate->carrier) }}" placeholder="Ej. Paquetexpress, Castores…"></label>
        <label class="field">Tiempo de entrega<input class="input" name="delivery_days" value="{{ old('delivery_days', $rate->delivery_days) }}" placeholder="Ej. 2 a 3 días"></label>
        <label class="field sm:col-span-2">Notas internas<textarea class="input" name="notes" rows="3">{{ old('notes', $rate->notes) }}</textarea></label>
        <p class="text-sm text-muted-2 sm:col-span-2">Si dejas un precio vacío, los pedidos con ese tipo de entrega llegan como «Cotizar flete».</p>
        <div class="flex justify-end sm:col-span-2"><button class="btn-primary rounded-full px-8">Guardar</button></div>
    </form>
</x-layouts.admin>
