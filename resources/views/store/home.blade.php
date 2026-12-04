@php
    $banner = $banners->first();
    $money = fn ($v) => '$'.number_format((float) $v, 2);
@endphp
<x-layouts.store>
    {{-- Banner principal --}}
    <section id="inicio" class="grid-tech animate-grid-pan overflow-hidden bg-night text-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-10 px-5 pt-16 pb-14 sm:px-8 lg:pt-20">
            <div class="min-w-0 flex-[1_1_520px]">
                @if ($banner)
                    @if ($banner->eyebrow)
                        <p class="intro font-mono text-[13px] tracking-[0.08em] text-bio-lime uppercase">// {{ $banner->eyebrow }}<span class="animate-blink">_</span></p>
                    @endif
                    <h1 style="--d:.1s" class="intro mt-4 mb-4 font-display text-4xl leading-[1.06] font-extrabold sm:text-5xl lg:text-[58px]">
                        {{ $banner->title }}
                        @if ($banner->highlight)<span class="text-bio-lime">{{ $banner->highlight }}</span>@endif
                    </h1>
                    @if ($banner->subtitle)
                        <p style="--d:.25s" class="intro mb-8 max-w-xl text-lg leading-relaxed text-mist sm:text-[19px]">{{ $banner->subtitle }}</p>
                    @endif
                    <div style="--d:.4s" class="intro flex flex-wrap gap-3">
                        @if ($banner->cta_text)
                            <a href="{{ $banner->cta_url ?: '#productos' }}" class="btn-lime transition-transform hover:-translate-y-0.5">{{ $banner->cta_text }} →</a>
                        @endif
                        <a href="#promociones" class="btn border border-night-ring bg-night-700 text-white hover:border-bio-lime">Ver promociones</a>
                    </div>
                @else
                    <h1 class="font-display text-5xl font-extrabold">Biofema</h1>
                @endif

                <dl style="--d:.55s" class="intro mt-10 grid max-w-xl grid-cols-3 gap-px overflow-hidden rounded-2xl border border-night-line bg-night-line">
                    <div class="bg-night-700 p-4"><dt class="font-mono text-xs text-[#8fb39c]">CERTIFICACIÓN</dt><dd class="mt-1 text-lg font-bold">SGS ✓</dd></div>
                    <div class="bg-night-700 p-4"><dt class="font-mono text-xs text-[#8fb39c]">CONTACTO ALIMENTOS</dt><dd class="mt-1 text-lg font-bold">FDA ✓</dd></div>
                    <div class="bg-night-700 p-4"><dt class="font-mono text-xs text-[#8fb39c]">ORIGEN</dt><dd class="mt-1 text-lg font-bold">Yucatán, MX</dd></div>
                </dl>

                @if ($banners->count() > 1)
                    <div class="mt-7 flex gap-2" aria-hidden="true">
                        @foreach ($banners as $b)
                            <span class="h-1 rounded-full {{ $loop->first ? 'w-7 bg-bio-lime' : 'w-3 bg-night-ring' }}"></span>
                        @endforeach
                    </div>
                @endif
            </div>

            <div data-parallax-scene class="relative flex h-[440px] min-w-0 flex-[1_1_420px] items-end justify-center gap-2 sm:h-[500px]">
                @if ($banner?->image_path)
                    <img src="{{ $banner->imageUrl() }}" alt="" style="--d:.3s" class="intro relative max-h-full w-auto rounded-2xl object-contain">
                @else
                    <div data-depth="6" class="absolute bottom-0 left-[calc(50%-210px)] size-[420px] rounded-full border border-night-ring" aria-hidden="true"><span class="absolute inset-0 animate-spin-slow"><span class="absolute top-1/2 -left-1 size-2 rounded-full bg-bio-lime"></span></span></div>
                    <div data-depth="10" class="absolute bottom-16 left-[calc(50%-150px)] size-[300px]" aria-hidden="true"><div class="size-full animate-spin-reverse rounded-full border border-dashed border-[#4c7d5b]"></div></div>
                    <div class="absolute bottom-28 left-[calc(50%-150px)] size-[300px] animate-glow rounded-full bg-bio-green blur-[50px]" aria-hidden="true"></div>
                    <span data-depth="18" class="intro-pop relative" style="--d:.35s"><img src="{{ asset('images/mascota-yuca.webp') }}" alt="Mascota de Yuca Film" class="h-[280px] w-auto animate-float sm:h-[400px]"></span>
                    <span data-depth="26" class="intro-pop relative" style="--d:.5s"><img src="{{ asset('images/mascota-vita.webp') }}" alt="Mascota de Vita Film" class="h-[240px] w-auto animate-float-slow sm:h-[340px]"></span>
                    <span data-depth="34" style="--d:.8s" class="intro-pop absolute top-8 left-[4%] rounded-lg border border-night-ring bg-night-700 px-3 py-2 font-mono text-xs"><span class="animate-pulse text-bio-red">●</span> YUCA FILM</span>
                    <span data-depth="30" style="--d:.95s" class="intro-pop absolute top-24 right-[2%] rounded-lg border border-night-ring bg-night-700 px-3 py-2 font-mono text-xs"><span class="animate-pulse text-bio-lime">●</span> VITA FILM</span>
                @endif
            </div>
        </div>
    </section>

    {{-- Cupones --}}
    @if ($coupons->isNotEmpty())
        <section id="promociones" class="mx-auto max-w-7xl scroll-mt-24 px-5 pt-16 sm:px-8">
            <p data-reveal class="eyebrow">// 01 · Promociones</p>
            <h2 data-reveal class="mt-2 mb-6 font-display text-3xl font-bold sm:text-[34px]">Cupones activos</h2>
            <div data-reveal-stagger class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($coupons as $coupon)
                    <article class="card lift flex flex-col gap-2.5 p-5">
                        <div class="flex items-center justify-between font-mono text-xs">
                            <span class="text-muted-2">CUPÓN</span>
                            @if ($coupon->expires_at)
                                <span class="text-bio-red-700">VENCE {{ $coupon->expires_at->format('d/m/Y') }}</span>
                            @endif
                        </div>
                        <h3 class="font-display text-[28px] font-extrabold">{{ $coupon->headline }}</h3>
                        @if ($coupon->description)<p class="text-[15px] text-muted">{{ $coupon->description }}</p>@endif
                        <div class="mt-1.5 flex items-center justify-between gap-3 rounded-xl bg-night py-2 pr-2 pl-4">
                            <span class="font-mono text-base font-bold text-bio-lime-soft">{{ $coupon->code }}</span>
                            <button type="button" data-copy="{{ $coupon->code }}" class="btn min-h-11 bg-bio-lime px-4 py-2 text-sm text-night">Copiar</button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Productos --}}
    <section id="productos" class="mx-auto max-w-7xl scroll-mt-24 px-5 pt-18 sm:px-8">
        <p data-reveal class="eyebrow">// 02 · Catálogo</p>
        <h2 data-reveal class="mt-2 font-display text-3xl font-bold sm:text-[34px]">Nuestros productos</h2>
        <p data-reveal class="mt-2 mb-6 text-muted">Compra por caja. Entre más compras, mejor precio.</p>

        <div data-reveal-stagger class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $product)
                <article class="card lift group flex flex-col overflow-hidden">
                    <div class="grid-tech-sm relative flex h-44 flex-col items-center justify-center gap-3.5 bg-[#f2f7ee]">
                        <span class="absolute top-3 left-3 font-mono text-[11px] text-muted-2">{{ $product->sku }}</span>
                        @if ($product->isLowStock() && $product->stock > 0)
                            <span class="absolute top-3 right-3 rounded-md bg-bio-red px-2 py-0.5 font-mono text-[11px] text-white">ÚLTIMAS CAJAS</span>
                        @endif
                        @if ($product->image_path)
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-28 w-auto object-contain transition-transform duration-500 group-hover:scale-105">
                        @else
                            <svg class="roll-art" width="190" height="76" viewBox="0 0 200 80" fill="none" stroke="#12663F" stroke-width="2.5" aria-hidden="true"><ellipse cx="20" cy="40" rx="14" ry="34" fill="#AFC53B" fill-opacity="0.35"/><ellipse cx="20" cy="40" rx="5" ry="12"/><path d="M20 6h160M20 74h160"/><path d="M180 6c8 0 14 15 14 34s-6 34-14 34"/><path d="M60 6v68M100 6v68M140 6v68" stroke-opacity="0.25"/></svg>
                        @endif
                        <img src="{{ $product->brandLogo() }}" alt="{{ $product->brandName() }}" class="h-6 w-auto">
                    </div>
                    <div class="flex flex-1 flex-col gap-2.5 p-5">
                        <h3 class="font-display text-[19px] font-bold">{{ $product->name }}</h3>
                        <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-lg border border-[#e6eee3] bg-[#e6eee3] text-[13px]">
                            <div class="bg-white px-2.5 py-2"><dt class="font-mono text-[11px] text-muted-2">ANCHO</dt><dd class="font-semibold">{{ \App\Models\Product::num($product->width_cm) }} cm</dd></div>
                            <div class="bg-white px-2.5 py-2"><dt class="font-mono text-[11px] text-muted-2">LARGO</dt><dd class="font-semibold">{{ \App\Models\Product::num($product->length_m) }} m</dd></div>
                            <div class="bg-white px-2.5 py-2"><dt class="font-mono text-[11px] text-muted-2">CALIBRE</dt><dd class="font-semibold">{{ $product->gauge_um ?? '—' }} µm</dd></div>
                            <div class="bg-white px-2.5 py-2"><dt class="font-mono text-[11px] text-muted-2">CAJA</dt><dd class="font-semibold">{{ $product->rolls_per_box ?? '—' }} rollos</dd></div>
                        </dl>
                        <div class="mt-auto flex items-center justify-between gap-3 pt-1.5">
                            <div>
                                <div class="text-[22px] font-bold">{{ $money($product->price) }}</div>
                                <div class="text-[13px] text-muted-2">por caja</div>
                            </div>
                            @if ($product->stock > 0)
                                <form method="POST" action="{{ route('cart.add', $product) }}">
                                    @csrf
                                    <button class="btn-primary transition-transform active:scale-95">Agregar +</button>
                                </form>
                            @else
                                <span class="font-mono text-xs text-muted-2">AGOTADO</span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Marcas --}}
    <section id="marcas" class="mx-auto max-w-7xl scroll-mt-24 px-5 pt-18 sm:px-8">
        <p data-reveal class="eyebrow">// 03 · Marcas</p>
        <h2 data-reveal class="mt-2 mb-6 font-display text-3xl font-bold sm:text-[34px]">Dos marcas, una misma calidad</h2>
        <div data-reveal-stagger class="grid gap-6 lg:grid-cols-2">
            @foreach ([
                ['yuca-film', 'Yuca Film', 'mascota-yuca.webp', \App\Models\Setting::get('yuca_text'), 'h-9', 'h-64'],
                ['vita-film', 'Vita Film', 'mascota-vita.webp', \App\Models\Setting::get('vita_text'), 'h-11', 'h-60'],
            ] as [$slug, $name, $mascot, $text, $logoH, $mascotH])
                <div class="grid-tech group flex min-h-72 items-end gap-6 overflow-hidden rounded-[20px] bg-night px-8 pt-8">
                    <div class="flex flex-1 flex-col gap-3.5 pb-8">
                        <div class="self-start rounded-xl bg-white px-4 py-2.5"><img src="{{ asset('images/'.$slug.'.png') }}" alt="{{ $name }}" class="block {{ $logoH }} w-auto"></div>
                        <p class="text-[15px] leading-relaxed text-mist">{{ $text }}</p>
                    </div>
                    <img src="{{ asset('images/'.$mascot) }}" alt="" class="hidden {{ $mascotH }} w-auto translate-y-3 transition-transform duration-500 group-hover:translate-y-0 group-hover:-rotate-3 sm:block">
                </div>
            @endforeach
        </div>
    </section>

    {{-- Nosotros --}}
    <section id="nosotros" class="mx-auto max-w-7xl scroll-mt-24 px-5 pt-18 sm:px-8">
        <div data-reveal class="card flex flex-wrap gap-12 rounded-3xl p-8 sm:p-12">
            <div class="min-w-0 flex-[1_1_360px]">
                <p class="font-mono text-[13px] tracking-[0.08em] text-bio-red">// 04 · NOSOTROS</p>
                <h2 class="mt-2.5 mb-4 font-display text-3xl leading-tight font-bold sm:text-[34px]">{{ \App\Models\Setting::get('about_title', 'Grupo Biofema') }}</h2>
                <p class="leading-relaxed whitespace-pre-line text-muted">{{ \App\Models\Setting::get('about_text') }}</p>
            </div>
            <div data-reveal-stagger class="grid min-w-0 flex-[1_1_360px] grid-cols-2 gap-3">
                @foreach ([
                    ['PLANTA', 'Hecho en Yucatán', 'Santa Cruz Palomeque, Mérida'],
                    ['CALIDAD', 'Grado alimenticio', 'Avalado por SGS y FDA'],
                    ['LOGÍSTICA', 'Envíos por fletera', 'A domicilio u ocurre'],
                    ['FACTURACIÓN', 'CFDI 4.0', 'Con tus datos fiscales'],
                ] as [$k, $t, $d])
                    <div class="lift rounded-2xl border border-line p-4.5">
                        <div class="font-mono text-[11px] text-bio-green-600">{{ $k }}</div>
                        <div class="mt-1.5 font-display text-[17px] font-bold">{{ $t }}</div>
                        <div class="mt-1 text-sm text-muted">{{ $d }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.store>
