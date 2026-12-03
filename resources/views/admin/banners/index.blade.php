<x-layouts.admin title="Banners">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div><h1 class="font-display text-3xl font-bold">Banners del home</h1><p class="text-sm text-muted-2">Se muestra el primero publicado según el orden.</p></div>
        <a href="{{ route('admin.banners.create') }}" class="btn-primary">+ Subir banner</a>
    </div>
    <section class="card p-5">
        @forelse ($banners as $banner)
            <a href="{{ route('admin.banners.edit', $banner) }}" class="flex flex-wrap items-center gap-4 border-t border-[#eef3ec] py-3.5 first:border-t-0 hover:bg-paper">
                <span class="font-mono text-xs text-muted-2">#{{ $banner->sort_order }}</span>
                <div class="min-w-0 flex-1">
                    <div class="font-semibold">{{ $banner->title }} <span class="text-bio-green">{{ $banner->highlight }}</span></div>
                    <div class="text-[13px] text-muted-2">{{ $banner->starts_at?->format('d/m/Y') ?? 'Desde ya' }} – {{ $banner->ends_at?->format('d/m/Y') ?? 'sin fin' }}</div>
                </div>
                <span class="font-mono text-xs">{{ strtoupper($banner->state()) }}</span>
            </a>
        @empty
            <p class="py-4 text-center text-muted-2">Aún no hay banners.</p>
        @endforelse
    </section>
</x-layouts.admin>
