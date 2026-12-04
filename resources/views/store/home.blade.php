@php
    $banner = $banners->first();
    $money = fn ($v) => '$'.number_format((float) $v, 2);
    $num = fn ($v) => \App\Models\Product::num($v);
    $check = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#219A50" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>';
@endphp
<x-layouts.store>
    {{-- Banner principal --}}
    <section id="inicio" class="relative overflow-hidden bg-cream">
        <div class="mx-auto grid max-w-7xl items-center gap-8 px-5 pt-12 sm:px-8 lg:grid-cols-[1.05fr_1fr] lg:pt-16">
            <div class="relative z-10 pb-4 lg:pb-20">
                @if ($banner)
                    @if ($banner->eyebrow)
                        <p class="intro inline-block -rotate-2 rounded-md bg-bio-red px-3 py-1 text-sm font-bold text-white">{{ $banner->eyebrow }}</p>
                    @endif
                    <h1 style="--d:.08s" class="intro mt-5 font-display text-[42px] leading-[1.04] font-extrabold tracking-tight text-bio-green-700 sm:text-6xl lg:text-[66px]">
                        {{ $banner->title }}
                        @if ($banner->highlight)<span class="relative inline-block text-ink">{{ $banner->highlight }}<svg class="absolute -bottom-2 left-0 h-3 w-full text-bio-lime" viewBox="0 0 200 12" preserveAspectRatio="none" aria-hidden="true"><path d="M2 8c50-6 140-8 196-2" stroke="currentColor" stroke-width="5" fill="none" stroke-linecap="round"/></svg></span>@endif
                    </h1>
                    @if ($banner->subtitle)
                        <p style="--d:.18s" class="intro mt-6 max-w-lg text-lg leading-relaxed text-muted">{{ $banner->subtitle }}</p>
                    @endif
                    <div style="--d:.28s" class="intro mt-8 flex flex-wrap items-center gap-2">
                        @if ($banner->cta_text)
                            <a href="{{ $banner->cta_url ?: '#productos' }}" class="btn-primary rounded-full px-7">{{ $banner->cta_text }}</a>
                        @endif
                        <a href="#promociones" class="btn rounded-full px-5 text-bio-green-700 underline decoration-bio-lime decoration-2 underline-offset-4 hover:text-ink">Ver promociones</a>
                    </div>
                @else
                    <h1 class="font-display text-6xl font-extrabold text-bio-green-700">Biofema</h1>
                @endif

                <ul style="--d:.38s" class="intro mt-10 flex flex-wrap gap-x-6 gap-y-2 text-sm font-semibold">
                    <li class="flex items-center gap-2">{!! $check !!}Certificado SGS</li>
                    <li class="flex items-center gap-2">{!! $check !!}Aprobado FDA para alimentos</li>
                    <li class="flex items-center gap-2">{!! $check !!}Facturamos</li>
                </ul>
            </div>

            <div class="relative flex min-h-[320px] items-end justify-center self-stretch sm:min-h-[460px]">
                @if ($banner?->image_path)
                    <img src="{{ $banner->imageUrl() }}" alt="" class="intro relative max-h-[520px] w-auto object-contain">
                @else
                    {{-- Bloque verde donde están paradas las mascotas --}}
                    <div class="absolute inset-x-0 bottom-0 h-[76%] overflow-hidden rounded-t-[48px] bg-bio-green" aria-hidden="true">
                        <svg class="absolute -top-8 -right-8 h-56 w-56 text-bio-green-600" viewBox="0 0 100 100"><path fill="currentColor" d="M50 8c24 0 42 18 42 42-28 0-42-14-42-42zM50 8C26 8 8 26 8 50c28 0 42-14 42-42z"/></svg>
                    </div>
                    <span style="--d:.25s" class="intro-pop relative z-10 -mr-4"><img src="{{ asset('images/mascota-yuca.webp') }}" alt="Mascota de Yuca Film" class="h-[290px] w-auto animate-float sm:h-[420px]"></span>
                    <span style="--d:.4s" class="intro-pop relative z-10"><img src="{{ asset('images/mascota-vita.webp') }}" alt="Mascota de Vita Film" class="h-[240px] w-auto animate-float-slow sm:h-[350px]"></span>
                    <span style="--d:.6s" class="intro-pop absolute top-2 right-1 z-20 grid size-24 rotate-12 place-items-center rounded-full bg-bio-lime text-center font-display text-[13px] leading-tight font-extrabold text-bio-green-700 shadow-md sm:top-6 sm:right-4 sm:size-32 sm:text-base">Hecho en<br>Yucatán</span>
                @endif
            </div>
        </div>
    </section>

    {{-- Cupones --}}
    @if ($coupons->isNotEmpty())
        <section id="promociones" class="scroll-mt-24 bg-white py-16">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div data-reveal class="mb-8 flex flex-wrap items-end justify-between gap-x-6 gap-y-2">
                    <h2 class="font-display text-3xl font-extrabold text-bio-green-700 sm:text-4xl">Promociones</h2>
                    <p class="text-muted">Copia el código y úsalo en tu carrito.</p>
                </div>
                <div data-reveal-stagger class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($coupons as $coupon)
                        @php($tone = ['bg-bio-red text-white', 'bg-bio-lime text-bio-green-700', 'bg-bio-green-700 text-white'][$loop->index % 3])
                        <article class="flex overflow-hidden rounded-2xl {{ $tone }}">
                            <div class="flex-1 p-6">
                                <h3 class="font-display text-2xl leading-tight font-extrabold">{{ $coupon->headline }}</h3>
                                @if ($coupon->description)<p class="mt-1 text-[15px] opacity-90">{{ $coupon->description }}</p>@endif
                                @if ($coupon->expires_at)<p class="mt-4 text-xs opacity-80">Válido hasta el {{ $coupon->expires_at->format('d/m/Y') }}</p>@endif
                            </div>
                            <div class="flex w-36 shrink-0 flex-col items-center justify-center gap-2 border-l-2 border-dashed border-current/30 px-3 py-6 text-center">
                                <span class="text-xs opacity-80">Código</span>
                                <span class="font-display text-[15px] leading-tight font-extrabold break-all">{{ $coupon->code }}</span>
                                <button type="button" data-copy="{{ $coupon->code }}" class="min-h-11 rounded-full bg-white px-4 text-sm font-semibold text-ink hover:bg-cream">Copiar</button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Productos --}}
    <section id="productos" class="mx-auto max-w-7xl scroll-mt-24 px-5 pt-16 sm:px-8">
        <div data-reveal class="mb-8 flex flex-wrap items-end justify-between gap-x-6 gap-y-2">
            <h2 class="font-display text-3xl font-extrabold text-bio-green-700 sm:text-4xl">Nuestros productos</h2>
            <p class="text-muted">Se venden por caja. Entre más cajas, mejor precio.</p>
        </div>

        <div data-reveal-stagger class="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $product)
                @php($isYuca = $product->brand === 'yuca-film')
                <article class="group flex flex-col">
                    <div @class([
                        'relative flex aspect-[4/3] items-center justify-center overflow-hidden rounded-3xl',
                        'bg-[#fbeee9]' => $isYuca,
                        'bg-[#f1f6dc]' => ! $isYuca,
                    ])>
                        <img src="{{ $product->brandLogo() }}" alt="{{ $product->brandName() }}" class="absolute top-5 left-5 h-6 w-auto">
                        @if ($product->isLowStock() && $product->stock > 0)
                            <span class="absolute top-4 right-4 rounded-full bg-white px-3 py-1 text-xs font-bold text-bio-red-700">Últimas cajas</span>
                        @endif
                        @if ($product->image_path)
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-3/4 w-auto object-contain transition-transform duration-500 group-hover:scale-105">
                        @else
                            {{-- Rollo ilustrado; se reemplaza al subir la foto real desde el panel --}}
                            <svg class="roll-art mt-6 w-3/5" viewBox="0 0 240 110" aria-hidden="true">
                                <rect x="40" y="20" width="180" height="70" rx="6" fill="{{ $isYuca ? '#f5d9cf' : '#dfe9b0' }}" stroke="{{ $isYuca ? '#12663F' : '#1A7F42' }}" stroke-width="3"/>
                                <path d="M62 34h136M62 48h110" stroke="#ffffff" stroke-width="5" stroke-linecap="round" opacity=".75"/>
                                <ellipse cx="40" cy="55" rx="16" ry="35" fill="#ffffff" stroke="{{ $isYuca ? '#12663F' : '#1A7F42' }}" stroke-width="3"/>
                                <ellipse cx="40" cy="55" rx="6" ry="13" fill="{{ $isYuca ? '#CE3B30' : '#AFC53B' }}"/>
                            </svg>
                        @endif
                    </div>
                    <div class="mt-4 flex flex-1 flex-col">
                        <div class="flex items-baseline justify-between gap-3">
                            <h3 class="font-display text-xl font-bold">{{ $product->name }}</h3>
                            <span class="text-xs text-muted-2">{{ $product->sku }}</span>
                        </div>
                        <p class="mt-1 text-[15px] text-muted">
                            {{ $num($product->width_cm) }} cm × {{ $num($product->length_m) }} m{{ $product->gauge_um ? ' · '.$product->gauge_um.' micras' : '' }}
                            @if ($product->rolls_per_box)
                                <br>Caja con {{ $product->rolls_per_box }} rollos
                            @endif
                        </p>
                        <div class="mt-auto flex items-center justify-between gap-3 pt-4">
                            <p><span class="text-2xl font-bold">{{ $money($product->price) }}</span> <span class="text-sm text-muted-2">por caja</span></p>
                            @if ($product->stock > 0)
                                <form method="POST" action="{{ route('cart.add', $product) }}">
                                    @csrf
                                    <button class="btn-primary rounded-full px-5 active:scale-95">Agregar</button>
                                </form>
                            @else
                                <span class="text-sm font-semibold text-muted-2">Agotado</span>
                            @endif
                        </div>
                        <a href="{{ route('inquiries.create', ['tipo' => 'cotizacion', 'producto' => $product->id]) }}" class="mt-2 self-start text-sm font-semibold text-bio-green-600 underline decoration-bio-lime decoration-2 underline-offset-4 hover:text-ink">¿Compras por volumen? Pide tu precio</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Marcas --}}
    <section id="marcas" class="mx-auto max-w-7xl scroll-mt-24 px-5 pt-20 sm:px-8">
        <h2 data-reveal class="mb-8 font-display text-3xl font-extrabold text-bio-green-700 sm:text-4xl">Nuestras marcas</h2>
        <div data-reveal-stagger class="grid gap-6 lg:grid-cols-2">
            <div class="group relative flex min-h-80 items-end overflow-hidden rounded-3xl bg-[#fbeee9]">
                <div class="absolute top-0 left-0 flex h-2.5 w-full" aria-hidden="true"><span class="flex-1 bg-bio-green-700"></span><span class="flex-1 bg-white"></span><span class="flex-1 bg-bio-red"></span></div>
                <div class="relative z-10 flex-1 self-center p-8 pr-2">
                    <img src="{{ asset('images/yuca-film.png') }}" alt="Yuca Film" class="h-10 w-auto">
                    <p class="mt-4 max-w-xs leading-relaxed text-muted">{{ \App\Models\Setting::get('yuca_text') }}</p>
                </div>
                <img src="{{ asset('images/mascota-yuca.webp') }}" alt="" class="hidden h-72 w-auto translate-y-8 transition-transform duration-500 group-hover:translate-y-3 sm:block">
            </div>
            <div class="group relative flex min-h-80 items-end overflow-hidden rounded-3xl bg-[#f1f6dc]">
                <div class="absolute top-0 left-0 h-2.5 w-full bg-bio-lime" aria-hidden="true"></div>
                <div class="relative z-10 flex-1 self-center p-8 pr-2">
                    <img src="{{ asset('images/vita-film.png') }}" alt="Vita Film" class="h-12 w-auto">
                    <p class="mt-4 max-w-xs leading-relaxed text-muted">{{ \App\Models\Setting::get('vita_text') }}</p>
                </div>
                <img src="{{ asset('images/mascota-vita.webp') }}" alt="" class="hidden h-64 w-auto translate-y-8 transition-transform duration-500 group-hover:translate-y-3 sm:block">
            </div>
        </div>
    </section>

    {{-- Nosotros --}}
    <section id="nosotros" class="mx-auto max-w-7xl scroll-mt-24 px-5 pt-20 sm:px-8">
        <div data-reveal class="grid gap-10 rounded-3xl bg-bio-green-700 p-8 text-white sm:p-12 lg:grid-cols-[1.2fr_1fr]">
            <div>
                <h2 class="font-display text-3xl leading-tight font-extrabold sm:text-4xl">{{ \App\Models\Setting::get('about_title', 'Grupo Biofema') }}</h2>
                <p class="mt-5 text-lg leading-relaxed whitespace-pre-line text-[#d5e8db]">{{ \App\Models\Setting::get('about_text') }}</p>
                <a href="{{ route('about') }}" class="btn mt-7 rounded-full bg-bio-lime px-6 text-bio-green-700 hover:bg-white">Conoce nuestra historia</a>
            </div>
            <ul class="grid content-center gap-6 sm:grid-cols-2">
                @foreach ([
                    ['Planta en Mérida', 'Santa Cruz Palomeque, Yucatán.'],
                    ['Grado alimenticio', 'Certificado por SGS y aprobado por la FDA.'],
                    ['Envíos a todo México', 'Por fletera, a domicilio u ocurre.'],
                    ['Facturamos', 'CFDI 4.0 con tus datos fiscales.'],
                ] as [$t, $d])
                    <li class="border-l-4 border-bio-lime pl-4">
                        <p class="font-display text-lg font-bold">{{ $t }}</p>
                        <p class="mt-0.5 text-[15px] text-[#d5e8db]">{{ $d }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
</x-layouts.store>
