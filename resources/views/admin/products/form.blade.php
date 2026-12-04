@php($editing = $product->exists)
<x-layouts.admin :title="$editing ? 'Editar producto' : 'Nuevo producto'">
    <a href="{{ route('admin.products.index') }}" class="text-sm text-muted-2 hover:text-ink">← Productos</a>
    <h1 class="mt-2 mb-6 font-display text-3xl font-bold">{{ $editing ? $product->name : 'Nuevo producto' }}</h1>

    <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" class="card grid max-w-4xl gap-5 p-6 sm:grid-cols-2">
        @csrf @if ($editing) @method('PUT') @endif
        <label class="field">Marca
            <select class="input" name="brand">
                @foreach (\App\Models\Product::BRANDS as $value => $label)<option value="{{ $value }}" @selected(old('brand', $product->brand) === $value)>{{ $label }}</option>@endforeach
            </select>
        </label>
        <label class="field">SKU<input class="input font-mono" name="sku" value="{{ old('sku', $product->sku) }}" required>@error('sku')<span class="error">{{ $message }}</span>@enderror</label>
        <label class="field sm:col-span-2">Nombre<input class="input" name="name" value="{{ old('name', $product->name) }}" required>@error('name')<span class="error">{{ $message }}</span>@enderror</label>
        <label class="field sm:col-span-2">Descripción<textarea class="input" name="description" rows="3">{{ old('description', $product->description) }}</textarea></label>
        <label class="field">Ancho (cm)<input class="input" type="number" step="0.01" name="width_cm" value="{{ old('width_cm', $product->width_cm) }}"></label>
        <label class="field">Largo (m)<input class="input" type="number" step="0.01" name="length_m" value="{{ old('length_m', $product->length_m) }}"></label>
        <label class="field">Calibre (µm)<input class="input" type="number" name="gauge_um" value="{{ old('gauge_um', $product->gauge_um) }}"></label>
        <label class="field">Rollos por caja<input class="input" type="number" name="rolls_per_box" value="{{ old('rolls_per_box', $product->rolls_per_box) }}"></label>

        <fieldset class="grid gap-4 rounded-xl bg-paper p-4 sm:col-span-2 sm:grid-cols-4">
            <legend class="font-display font-bold">Caja para envío</legend>
            <p class="-mt-1 text-sm text-muted-2 sm:col-span-4">Con estas medidas se calcula cuántas cajas caben en una tarima y el costo del flete.</p>
            <label class="field">Largo (cm)<input class="input" type="number" step="0.1" name="box_length_cm" value="{{ old('box_length_cm', $product->box_length_cm) }}"></label>
            <label class="field">Ancho (cm)<input class="input" type="number" step="0.1" name="box_width_cm" value="{{ old('box_width_cm', $product->box_width_cm) }}"></label>
            <label class="field">Alto (cm)<input class="input" type="number" step="0.1" name="box_height_cm" value="{{ old('box_height_cm', $product->box_height_cm) }}"></label>
            <label class="field">Peso por caja (kg)<input class="input" type="number" step="0.01" name="box_weight_kg" value="{{ old('box_weight_kg', $product->box_weight_kg) }}"></label>
            @if ($product->exists)
                @php($cap = \App\Services\Shipping::palletCapacity($product))
                <p class="text-sm sm:col-span-4">
                    @if ($cap['boxes'] && ! $cap['manual'])
                        Caben <b>{{ $cap['boxes'] }} cajas por tarima</b> ({{ $cap['per_layer'] }} por cama × {{ $cap['layers'] }} camas{{ $cap['by_weight'] !== null && $cap['by_weight'] < $cap['per_layer'] * $cap['layers'] ? ', limitado por peso' : '' }}).
                    @elseif ($cap['manual'])
                        Usando el número fijo: <b>{{ $cap['boxes'] }} cajas por tarima</b>.
                    @else
                        Faltan medidas para calcular cuántas caben en una tarima.
                    @endif
                </p>
            @endif
            <label class="field sm:col-span-2">Cajas por tarima (opcional)
                <input class="input" type="number" name="boxes_per_pallet" value="{{ old('boxes_per_pallet', $product->boxes_per_pallet) }}" placeholder="Se calcula solo">
                <span class="text-xs font-normal text-muted-2">Llénalo solo si en la planta acomodan un número distinto al calculado.</span>
            </label>
        </fieldset>
        <label class="field">Precio por caja (MXN)<input class="input" type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>@error('price')<span class="error">{{ $message }}</span>@enderror</label>
        <label class="field">Stock (cajas)<input class="input" type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required></label>
        <label class="field">Avisar stock bajo desde (cajas)<input class="input" type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" required></label>
        <label class="field">Orden en la tienda<input class="input" type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}"></label>
        <label class="field sm:col-span-2">Foto del producto (opcional)
            <input class="input" type="file" name="image" accept="image/*">
            @if ($product->image_path)<img src="{{ $product->imageUrl() }}" alt="" class="mt-2 h-24 w-auto rounded-lg">@endif
            @error('image')<span class="error">{{ $message }}</span>@enderror
        </label>
        <label class="flex items-center gap-2 text-sm font-medium"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="accent-bio-green" @checked(old('is_active', $product->is_active))> Visible en la tienda</label>
        <div class="flex justify-end gap-3 sm:col-span-2"><button class="btn-primary">Guardar</button></div>
    </form>

    @if ($editing)
        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="mt-4" onsubmit="return confirm('¿Eliminar este producto?')">
            @csrf @method('DELETE')
            <button class="text-sm text-bio-red-700 underline">Eliminar producto</button>
        </form>
    @endif
</x-layouts.admin>
