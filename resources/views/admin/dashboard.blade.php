@php($money = fn ($v) => '$'.number_format((float) $v, 2))
<x-layouts.admin title="Dashboard">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="eyebrow">// Esta semana</p>
            <h1 class="font-display text-3xl font-bold">Hola, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h1>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn-outline">Ver todos los pedidos</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['VENTAS DE LA SEMANA', $money($sales), 'Sin cancelados'],
            ['PEDIDOS NUEVOS', $newOrders, 'Por confirmar'],
            ['FLETES POR COTIZAR', $freightPending, $freightPending ? 'Responder hoy' : 'Al día'],
            ['STOCK BAJO', $lowStock->count(), $lowStock->pluck('sku')->join(', ') ?: 'Todo en orden'],
        ] as [$label, $value, $note])
            <div class="card p-5">
                <div class="font-mono text-xs text-muted-2">{{ $label }}</div>
                <div class="mt-1.5 font-display text-3xl font-bold">{{ $value }}</div>
                <div class="mt-1 truncate text-[13px] text-muted-2">{{ $note }}</div>
            </div>
        @endforeach
    </div>

    <section class="card mt-6 p-6">
        <h2 class="mb-3 font-display text-xl font-bold">Pedidos recientes</h2>
        @include('admin.orders._table', ['orders' => $orders])
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="card p-6">
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 class="font-display text-xl font-bold">Banners del home</h2>
                <a href="{{ route('admin.banners.create') }}" class="btn-primary">+ Subir banner</a>
            </div>
            @forelse ($banners as $banner)
                <a href="{{ route('admin.banners.edit', $banner) }}" class="flex items-center gap-3.5 border-t border-[#eef3ec] py-3 hover:bg-paper">
                    <div class="min-w-0 flex-1"><div class="truncate font-semibold">{{ $banner->title }} {{ $banner->highlight }}</div><div class="text-[13px] text-muted-2">{{ $banner->ends_at ? 'Hasta '.$banner->ends_at->format('d/m/Y') : 'Sin fecha de fin' }}</div></div>
                    <span class="font-mono text-xs">{{ strtoupper($banner->state()) }}</span>
                </a>
            @empty
                <p class="text-sm text-muted-2">Aún no hay banners.</p>
            @endforelse
        </section>
        <section class="card p-6">
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 class="font-display text-xl font-bold">Cupones</h2>
                <a href="{{ route('admin.coupons.create') }}" class="btn-primary">+ Crear cupón</a>
            </div>
            @forelse ($coupons as $coupon)
                <a href="{{ route('admin.coupons.edit', $coupon) }}" class="flex flex-wrap items-center gap-3.5 border-t border-[#eef3ec] py-3 hover:bg-paper">
                    <span class="rounded-md bg-[#f3f7e4] px-2.5 py-1 font-mono font-bold">{{ $coupon->code }}</span>
                    <span class="flex-1 text-sm">{{ $coupon->summary() }} · {{ $coupon->description }}</span>
                    <span class="text-[13px] text-muted-2">{{ $coupon->used_count }}{{ $coupon->max_uses ? ' de '.$coupon->max_uses : '' }} usos</span>
                </a>
            @empty
                <p class="text-sm text-muted-2">Aún no hay cupones.</p>
            @endforelse
        </section>
    </div>
</x-layouts.admin>
