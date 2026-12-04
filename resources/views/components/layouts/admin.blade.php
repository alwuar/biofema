@props(['title' => 'Panel'])
@php
    $menu = [
        ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
        ['admin.orders.index', 'Pedidos', 'admin.orders.*'],
        ['admin.inquiries.index', 'Preguntas y cotizaciones', 'admin.inquiries.*'],
        ['admin.products.index', 'Productos e inventario', 'admin.products.*'],
        ['admin.shipping.index', 'Envíos y tarimas', 'admin.shipping.*'],
        ['admin.banners.index', 'Banners', 'admin.banners.*'],
        ['admin.coupons.index', 'Cupones', 'admin.coupons.*'],
        ['admin.about.index', 'Página Nosotros', 'admin.about.*'],
        ['admin.settings.edit', 'Empresa y contacto', 'admin.settings.*'],
    ];
    $freightPending = \App\Models\Order::query()->where('status', \App\Enums\OrderStatus::CotizarFlete)->count();
    $newInquiries = \App\Models\Inquiry::query()->where('status', 'nueva')->count();
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} · Panel Biofema</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper font-sans text-ink antialiased">
<div class="flex min-h-screen flex-wrap">
    <nav aria-label="Menú del panel" class="flex w-full flex-col gap-1 bg-bio-green-700 px-4 py-6 text-[#d5e8db] lg:min-h-screen lg:w-64">
        <a href="{{ route('admin.dashboard') }}" class="mb-5 flex items-center gap-3 px-2">
            <span class="rounded-lg bg-white px-2.5 py-1.5"><img src="{{ asset('images/biofema.png') }}" alt="Biofema" class="h-6 w-auto"></span>
            <span class="text-sm font-semibold text-white">Panel</span>
        </a>
        <div class="flex flex-wrap gap-1 lg:flex-col">
            @foreach ($menu as [$route, $label, $pattern])
                <a href="{{ route($route) }}" @class([
                    'flex items-center justify-between rounded-xl px-3 py-2.5 text-[15px] font-medium',
                    'bg-white text-bio-green-700' => request()->routeIs($pattern),
                    'hover:bg-white/10 hover:text-white' => ! request()->routeIs($pattern),
                ])>
                    {{ $label }}
                    @if ($route === 'admin.inquiries.index' && $newInquiries)
                        <span class="rounded-full bg-bio-red px-2 text-xs font-bold text-white" title="Sin responder">{{ $newInquiries }}</span>
                    @endif
                    @if ($route === 'admin.orders.index' && $freightPending)
                        <span class="rounded-full bg-bio-red px-2 text-xs font-bold text-white" title="Fletes por cotizar">{{ $freightPending }}</span>
                    @endif
                </a>
            @endforeach
        </div>
        <div class="mt-auto flex flex-col gap-2 px-2 pt-6 text-sm">
            <a href="{{ route('home') }}" target="_blank" class="hover:text-white">Ver tienda ↗</a>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="hover:text-white">Cerrar sesión</button></form>
        </div>
    </nav>

    <main class="min-w-0 flex-1 p-5 sm:p-8">
        @if (session('status'))
            <p class="mb-5 rounded-xl bg-[#e6f4ea] px-4 py-3 text-sm text-[#1a6b37]">{{ session('status') }}</p>
        @endif
        {{ $slot }}
    </main>
</div>
</body>
</html>
