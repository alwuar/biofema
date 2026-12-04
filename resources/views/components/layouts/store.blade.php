@props(['title' => null, 'hideInquiryWidget' => false])
@php
    $cartCount = app(\App\Services\Cart::class)->count();
    $setting = fn (string $key, ?string $default = null) => \App\Models\Setting::get($key, $default);
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Biofema · Película plástica grado alimenticio' }}</title>
    <meta name="description" content="Yuca Film y Vita Film: película plástica grado alimenticio, directo de fábrica en Mérida, Yucatán.">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream font-sans text-ink antialiased">
    <div class="bg-bio-green-700 px-4 py-2.5 text-center text-sm font-medium text-white">
        {{ $setting('topbar_text', 'Envíos a todo México · Recoge en planta Mérida') }}
    </div>

    <header class="sticky top-0 z-30 border-b border-line bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-8 gap-y-3 px-5 py-3.5 sm:px-8">
            <a href="{{ route('home') }}" aria-label="Biofema, inicio">
                <img src="{{ asset('images/biofema.png') }}" alt="Biofema" class="block h-9 w-auto">
            </a>
            <nav class="order-3 flex w-full flex-wrap gap-x-7 gap-y-2 text-[15px] font-medium sm:order-none sm:w-auto sm:flex-1" aria-label="Principal">
                <a href="{{ route('home') }}#productos" class="hover:text-bio-green">Productos</a>
                <a href="{{ route('home') }}#promociones" class="hover:text-bio-green">Promociones</a>
                <a href="{{ route('home') }}#marcas" class="hover:text-bio-green">Marcas</a>
                <a href="{{ route('about') }}" @class(['hover:text-bio-green', 'text-bio-green font-semibold' => request()->routeIs('about')])>Nosotros</a>
                <a href="{{ route('inquiries.create') }}" @class(['hover:text-bio-green', 'text-bio-green font-semibold' => request()->routeIs('inquiries.*')])>Contacto</a>
            </nav>
            <a href="{{ route('cart.show') }}" class="btn ml-auto rounded-full bg-bio-green-700 text-white hover:bg-ink sm:ml-0">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#AFC53B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.5 12h12l2-8H6.2"/></svg>
                Carrito
                <span @class(['inline-grid min-w-6 place-items-center rounded-full bg-bio-lime px-1.5 text-[13px] font-bold text-bio-green-700', 'animate-bump' => session('status')])>{{ $cartCount }}</span>
            </a>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer id="contacto" class="mt-20 bg-bio-green-700 text-[#d5e8db]">
        <div data-reveal-stagger class="mx-auto flex max-w-7xl flex-wrap justify-between gap-10 px-5 py-14 text-[15px] leading-relaxed sm:px-8">
            <div class="flex max-w-xs flex-col gap-3">
                <div class="self-start rounded-xl bg-white px-3.5 py-2.5">
                    <img src="{{ asset('images/biofema.png') }}" alt="Biofema" class="block h-7 w-auto">
                </div>
                <span>{{ $setting('address') }}</span>
            </div>
            <div class="flex flex-col gap-1">
                <b class="font-display text-white">Horario</b>
                <span>{{ $setting('hours_weekdays') }}</span>
                <span>{{ $setting('hours_saturday') }}</span>
            </div>
            <div class="flex flex-col gap-1">
                <b class="font-display text-white">Contacto</b>
                @if ($phone = $setting('phone'))
                    <a href="tel:{{ preg_replace('/\D/', '', $phone) }}" class="hover:text-white">{{ $phone }}</a>
                @endif
                @if ($wa = $setting('whatsapp'))
                    <a href="https://wa.me/52{{ preg_replace('/\D/', '', $wa) }}" class="hover:text-white">WhatsApp {{ $wa }}</a>
                @endif
                @if ($email = $setting('email'))
                    <a href="mailto:{{ $email }}" class="hover:text-white">{{ $email }}</a>
                @endif
            </div>
            <div class="flex flex-col gap-1">
                <b class="font-display text-white">Pagos y factura</b>
                <span>Tarjeta · Transferencia · OXXO</span>
                <span>Facturamos (CFDI 4.0)</span>
            </div>
        </div>
        <div class="border-t border-white/15 px-5 py-5 text-center text-xs text-[#b9d3c2]">
            © {{ date('Y') }} {{ $setting('company_name', 'Grupo Biofema') }} · Desarrollado por <a href="https://agenciavandu.com" class="text-white underline-offset-2 hover:underline">agenciavandu.com</a>
        </div>
    </footer>
    @unless ($hideInquiryWidget)
        {{-- Botón flotante de preguntas: sin JS es un enlace a /preguntas; con JS abre la ventana. --}}
        @php($widgetOpen = (session('inquiry_sent') && old('origin', 'widget') === 'widget') || ($errors->any() && old('origin') === 'widget'))
        <a href="{{ route('inquiries.create') }}" data-inquiry-open class="fixed right-4 bottom-4 z-40 flex min-h-13 items-center gap-2 rounded-full bg-bio-green-700 py-3 pr-5 pl-4 font-semibold text-white shadow-[0_10px_30px_-8px_rgba(18,102,63,.6)] transition-transform hover:-translate-y-0.5 sm:right-6 sm:bottom-6">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#AFC53B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/><path d="M9 10h6M9 14h4"/></svg>
            ¿Preguntas o cotización?
        </a>
        <dialog data-inquiry-dialog @if ($widgetOpen) data-open-on-load @endif class="m-auto w-[min(560px,calc(100%-2rem))] rounded-3xl bg-white p-0 text-ink shadow-2xl backdrop:bg-ink/50 sm:mr-6 sm:mb-24">
            <div class="flex items-start justify-between gap-4 border-b border-line px-6 pt-5 pb-4">
                <div>
                    <p class="font-display text-xl font-extrabold text-bio-green-700">Escríbenos</p>
                    <p class="text-sm text-muted">Pregunta o pide una cotización. Te contestamos por correo.</p>
                </div>
                <form method="dialog"><button class="grid size-11 place-items-center rounded-full hover:bg-paper" aria-label="Cerrar">✕</button></form>
            </div>
            <div class="max-h-[70vh] overflow-y-auto px-6 py-5">
                @if (session('inquiry_sent') && old('origin', 'widget') === 'widget')
                    @include('store._inquiry-sent')
                @else
                    @include('store._inquiry-form', ['origin' => 'widget'])
                @endif
            </div>
        </dialog>
    @endunless
</body>
</html>
