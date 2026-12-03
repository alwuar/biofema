@php($editing = $banner->exists)
<x-layouts.admin :title="$editing ? 'Editar banner' : 'Nuevo banner'">
    <a href="{{ route('admin.banners.index') }}" class="text-sm text-muted-2 hover:text-ink">← Banners</a>
    <h1 class="mt-2 mb-6 font-display text-3xl font-bold">{{ $editing ? 'Editar banner' : 'Nuevo banner' }}</h1>

    <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" class="card grid max-w-4xl gap-5 p-6 sm:grid-cols-2">
        @csrf @if ($editing) @method('PUT') @endif
        <label class="field sm:col-span-2">Etiqueta superior<input class="input" name="eyebrow" value="{{ old('eyebrow', $banner->eyebrow) }}" placeholder="Promoción del mes"></label>
        <label class="field">Título<input class="input" name="title" value="{{ old('title', $banner->title) }}" required>@error('title')<span class="error">{{ $message }}</span>@enderror</label>
        <label class="field">Texto resaltado (en lima)<input class="input" name="highlight" value="{{ old('highlight', $banner->highlight) }}"></label>
        <label class="field sm:col-span-2">Subtítulo<textarea class="input" name="subtitle" rows="2">{{ old('subtitle', $banner->subtitle) }}</textarea></label>
        <label class="field">Texto del botón<input class="input" name="cta_text" value="{{ old('cta_text', $banner->cta_text) }}"></label>
        <label class="field">Enlace del botón<input class="input" name="cta_url" value="{{ old('cta_url', $banner->cta_url) }}" placeholder="/#productos"></label>
        <label class="field">Publicar desde<input class="input" type="datetime-local" name="starts_at" value="{{ old('starts_at', $banner->starts_at?->format('Y-m-d\TH:i')) }}"></label>
        <label class="field">Publicar hasta<input class="input" type="datetime-local" name="ends_at" value="{{ old('ends_at', $banner->ends_at?->format('Y-m-d\TH:i')) }}">@error('ends_at')<span class="error">{{ $message }}</span>@enderror</label>
        <label class="field">Orden<input class="input" type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 0) }}"></label>
        <label class="field">Imagen (opcional; si no hay, salen las mascotas)
            <input class="input" type="file" name="image" accept="image/*">
            @if ($banner->image_path)<img src="{{ $banner->imageUrl() }}" alt="" class="mt-2 h-24 w-auto rounded-lg">@endif
        </label>
        <label class="flex items-center gap-2 text-sm font-medium"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="accent-bio-green" @checked(old('is_active', $banner->is_active))> Activo</label>
        <div class="flex justify-end sm:col-span-2"><button class="btn-primary">Guardar</button></div>
    </form>

    @if ($editing)
        <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" class="mt-4" onsubmit="return confirm('¿Eliminar este banner?')">
            @csrf @method('DELETE')<button class="text-sm text-bio-red-700 underline">Eliminar banner</button>
        </form>
    @endif
</x-layouts.admin>
