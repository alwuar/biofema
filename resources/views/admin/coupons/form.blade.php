@php($editing = $coupon->exists)
<x-layouts.admin :title="$editing ? 'Editar cupón' : 'Nuevo cupón'">
    <a href="{{ route('admin.coupons.index') }}" class="text-sm text-muted-2 hover:text-ink">← Cupones</a>
    <h1 class="mt-2 mb-6 font-display text-3xl font-bold">{{ $editing ? $coupon->code : 'Nuevo cupón' }}</h1>

    <form method="POST" action="{{ $editing ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" class="card grid max-w-4xl gap-5 p-6 sm:grid-cols-2">
        @csrf @if ($editing) @method('PUT') @endif
        <label class="field">Código<input class="input font-mono uppercase" name="code" value="{{ old('code', $coupon->code) }}" required>@error('code')<span class="error">{{ $message }}</span>@enderror</label>
        <label class="field">Título en la tienda<input class="input" name="headline" value="{{ old('headline', $coupon->headline) }}" placeholder="10% de descuento" required>@error('headline')<span class="error">{{ $message }}</span>@enderror</label>
        <label class="field sm:col-span-2">Descripción corta<input class="input" name="description" value="{{ old('description', $coupon->description) }}" placeholder="En tu primera compra"></label>
        <label class="field">Tipo
            <select class="input" name="type">
                <option value="percent" @selected(old('type', $coupon->type) === 'percent')>Porcentaje (%)</option>
                <option value="fixed" @selected(old('type', $coupon->type) === 'fixed')>Monto fijo ($)</option>
            </select>
        </label>
        <label class="field">Valor<input class="input" type="number" step="0.01" name="value" value="{{ old('value', $coupon->value) }}" required>@error('value')<span class="error">{{ $message }}</span>@enderror</label>
        <label class="field">Compra mínima (MXN)<input class="input" type="number" step="0.01" name="min_subtotal" value="{{ old('min_subtotal', $coupon->min_subtotal) }}"></label>
        <label class="field">Mínimo de cajas<input class="input" type="number" name="min_boxes" value="{{ old('min_boxes', $coupon->min_boxes) }}"></label>
        <label class="field">Límite de usos<input class="input" type="number" name="max_uses" value="{{ old('max_uses', $coupon->max_uses) }}" placeholder="Sin límite"></label>
        <div class="field">Usos hasta ahora<span class="input flex items-center bg-paper">{{ $coupon->used_count ?? 0 }}</span></div>
        <label class="field">Válido desde<input class="input" type="datetime-local" name="starts_at" value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d\TH:i')) }}"></label>
        <label class="field">Vence<input class="input" type="datetime-local" name="expires_at" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d\TH:i')) }}">@error('expires_at')<span class="error">{{ $message }}</span>@enderror</label>
        <label class="flex items-center gap-2 text-sm font-medium"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="accent-bio-green" @checked(old('is_active', $coupon->is_active))> Activo</label>
        <label class="flex items-center gap-2 text-sm font-medium"><input type="hidden" name="show_on_home" value="0"><input type="checkbox" name="show_on_home" value="1" class="accent-bio-green" @checked(old('show_on_home', $coupon->show_on_home))> Mostrar en la sección de promociones</label>
        <div class="flex justify-end sm:col-span-2"><button class="btn-primary">Guardar</button></div>
    </form>

    @if ($editing)
        <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" class="mt-4" onsubmit="return confirm('¿Eliminar este cupón?')">
            @csrf @method('DELETE')<button class="text-sm text-bio-red-700 underline">Eliminar cupón</button>
        </form>
    @endif
</x-layouts.admin>
