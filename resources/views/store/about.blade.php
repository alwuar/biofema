@php
    use App\Models\Setting;
    use App\Support\AboutPage;

    $t = fn (string $key) => AboutPage::text($key);
    $paragraphs = fn (?string $text) => array_filter(preg_split('/\n\s*\n/', trim((string) $text)));
    $whatsapp = Setting::get('whatsapp');
    $address = Setting::get('address');
@endphp
<x-layouts.store title="Nosotros · Biofema">
    {{-- Portada --}}
    <section class="overflow-hidden bg-cream">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-14 sm:px-8 lg:grid-cols-2 lg:py-20">
            <div>
                <p class="intro inline-block -rotate-2 rounded-md bg-bio-red px-3 py-1 text-sm font-bold text-white">Nosotros</p>
                <h1 style="--d:.08s" class="intro mt-5 font-display text-4xl leading-[1.05] font-extrabold tracking-tight text-bio-green-700 sm:text-6xl">{{ $t('about_title') }}</h1>
                <p style="--d:.18s" class="intro mt-6 max-w-xl text-lg leading-relaxed text-muted">{{ $t('about_text') }}</p>
            </div>
            <div style="--d:.25s" class="intro relative">
                @if ($img = AboutPage::image('about_hero_image'))
                    <img src="{{ $img }}" alt="" class="aspect-[4/3] w-full rounded-[32px] object-cover">
                @else
                    <div class="relative flex aspect-[4/3] items-end justify-center overflow-hidden rounded-[32px] bg-bio-green">
                        <svg class="absolute -top-8 -right-8 h-56 w-56 text-bio-green-600" viewBox="0 0 100 100" aria-hidden="true"><path fill="currentColor" d="M50 8c24 0 42 18 42 42-28 0-42-14-42-42zM50 8C26 8 8 26 8 50c28 0 42-14 42-42z"/></svg>
                        <img src="{{ asset('images/mascota-yuca.webp') }}" alt="" class="relative -mr-4 h-[85%] w-auto translate-y-4">
                        <img src="{{ asset('images/mascota-vita.webp') }}" alt="" class="relative h-[72%] w-auto translate-y-4">
                    </div>
                @endif
                <span class="absolute -bottom-5 -left-3 grid size-28 -rotate-12 place-items-center rounded-full bg-bio-lime text-center font-display text-sm leading-tight font-extrabold text-bio-green-700 shadow-md sm:size-32 sm:text-base">Hecho en<br>Yucatán</span>
            </div>
        </div>
    </section>

    {{-- Cifras --}}
    @if ($stats && AboutPage::visible('cifras'))
        <section class="bg-bio-green-700 text-white">
            <dl data-reveal-stagger class="mx-auto grid max-w-7xl grid-cols-2 gap-8 px-5 py-12 sm:px-8 lg:grid-cols-4">
                @foreach ($stats as $stat)
                    <div>
                        <dt class="sr-only">{{ $stat['label'] ?? '' }}</dt>
                        <dd class="font-display text-4xl font-extrabold text-bio-lime sm:text-5xl">{{ $stat['value'] ?? '' }}</dd>
                        <dd class="mt-1 text-[15px] text-[#d5e8db]">{{ $stat['label'] ?? '' }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    @endif

    {{-- Historia --}}
    @if (AboutPage::visible('historia'))
    <section class="mx-auto grid max-w-7xl items-center gap-12 px-5 pt-20 sm:px-8 lg:grid-cols-2">
        <div data-reveal class="order-2 lg:order-1">
            @if ($img = AboutPage::image('about_history_image'))
                <img src="{{ $img }}" alt="" class="aspect-[4/3] w-full rounded-[32px] object-cover">
            @else
                <div class="relative grid aspect-[4/3] place-items-center overflow-hidden rounded-[32px] bg-[#fbeee9]">
                    <div class="absolute top-0 left-0 flex h-3 w-full" aria-hidden="true"><span class="flex-1 bg-bio-green-700"></span><span class="flex-1 bg-white"></span><span class="flex-1 bg-bio-red"></span></div>
                    <img src="{{ asset('images/biofema.png') }}" alt="" class="w-2/3">
                </div>
            @endif
        </div>
        <div data-reveal class="order-1 lg:order-2">
            <h2 class="font-display text-3xl leading-tight font-extrabold text-bio-green-700 sm:text-4xl">{{ $t('about_history_title') }}</h2>
            <div class="mt-6 flex flex-col gap-4 text-lg leading-relaxed text-muted">
                @foreach ($paragraphs($t('about_history_text')) as $p)
                    <p>{{ $p }}</p>
                @endforeach
            </div>
        </div>
    </section>

    @endif

    {{-- Misión y visión --}}
    @if (AboutPage::visible('mision-vision'))
    <section data-reveal-stagger class="mx-auto grid max-w-7xl gap-6 px-5 pt-20 sm:px-8 md:grid-cols-2">
        <div class="rounded-3xl bg-[#fbeee9] p-8 sm:p-10">
            <h2 class="font-display text-2xl font-extrabold text-bio-red-700">Misión</h2>
            <p class="mt-3 text-lg leading-relaxed text-ink">{{ $t('about_mission') }}</p>
        </div>
        <div class="rounded-3xl bg-[#f1f6dc] p-8 sm:p-10">
            <h2 class="font-display text-2xl font-extrabold text-bio-green-700">Visión</h2>
            <p class="mt-3 text-lg leading-relaxed text-ink">{{ $t('about_vision') }}</p>
        </div>
    </section>

    @endif

    {{-- Valores --}}
    @if ($values && AboutPage::visible('valores'))
        <section class="mx-auto max-w-7xl px-5 pt-20 sm:px-8">
            <h2 data-reveal class="mb-8 font-display text-3xl font-extrabold text-bio-green-700 sm:text-4xl">Lo que nos mueve</h2>
            <div data-reveal-stagger class="grid gap-x-8 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($values as $value)
                    @php($color = ['bg-bio-green text-white', 'bg-bio-lime text-bio-green-700', 'bg-bio-red text-white'][$loop->index % 3])
                    <div class="flex gap-4">
                        <span class="grid size-11 shrink-0 place-items-center rounded-full font-display text-lg font-extrabold {{ $color }}">{{ $loop->iteration }}</span>
                        <div>
                            <h3 class="font-display text-lg font-bold">{{ $value['title'] ?? '' }}</h3>
                            <p class="mt-1 text-muted">{{ $value['text'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Línea del tiempo --}}
    @if ($milestones && AboutPage::visible('linea-del-tiempo'))
        <section class="mx-auto max-w-7xl px-5 pt-20 sm:px-8">
            <h2 data-reveal class="mb-10 font-display text-3xl font-extrabold text-bio-green-700 sm:text-4xl">Nuestra historia en fechas</h2>
            <ol data-reveal-stagger class="grid gap-y-10 md:grid-cols-3">
                @foreach ($milestones as $m)
                    <li class="relative border-l-4 border-bio-lime pl-7 md:border-t-4 md:border-l-0 md:pt-7 md:pr-6 md:pl-0">
                        <span class="absolute top-1 -left-3 size-5 rounded-full border-4 border-cream bg-bio-green md:-top-3 md:left-0" aria-hidden="true"></span>
                        <p class="font-display text-3xl font-extrabold text-bio-red">{{ $m['year'] ?? '' }}</p>
                        <h3 class="mt-1 font-display text-lg font-bold">{{ $m['title'] ?? '' }}</h3>
                        <p class="mt-1 text-muted">{{ $m['text'] ?? '' }}</p>
                    </li>
                @endforeach
            </ol>
        </section>
    @endif

    {{-- Planta --}}
    @if (AboutPage::visible('planta'))
    <section class="mx-auto max-w-7xl px-5 pt-20 sm:px-8">
        <div data-reveal class="grid overflow-hidden rounded-[32px] bg-white lg:grid-cols-2">
            @if ($img = AboutPage::image('about_plant_image'))
                <img src="{{ $img }}" alt="" class="h-full min-h-72 w-full object-cover">
            @else
                <div class="relative grid min-h-72 place-items-center bg-[#f1f6dc]">
                    <img src="{{ asset('images/mascota-vita.webp') }}" alt="" class="h-64 w-auto">
                </div>
            @endif
            <div class="p-8 sm:p-12">
                <h2 class="font-display text-3xl font-extrabold text-bio-green-700">{{ $t('about_plant_title') }}</h2>
                <div class="mt-5 flex flex-col gap-4 leading-relaxed text-muted">
                    @foreach ($paragraphs($t('about_plant_text')) as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>
                <dl class="mt-6 grid gap-4 text-[15px] sm:grid-cols-2">
                    <div><dt class="font-bold">Dirección</dt><dd class="text-muted">{{ $address }}</dd></div>
                    <div><dt class="font-bold">Horario</dt><dd class="text-muted">{{ Setting::get('hours_weekdays') }}<br>{{ Setting::get('hours_saturday') }}</dd></div>
                </dl>
                @if ($address)
                    <a href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($address) }}" target="_blank" rel="noopener" class="btn mt-6 rounded-full border-2 border-bio-green px-6 text-bio-green-700 hover:bg-bio-green hover:text-white">Cómo llegar</a>
                @endif
            </div>
        </div>
    </section>

    @endif

    {{-- Invitación --}}
    @if (AboutPage::visible('invitacion'))
    <section class="mx-auto max-w-7xl px-5 pt-20 sm:px-8">
        <div data-reveal class="flex flex-wrap items-center justify-between gap-8 rounded-[32px] bg-bio-green px-8 py-10 text-white sm:px-12">
            <div class="max-w-xl">
                <h2 class="font-display text-3xl font-extrabold">{{ $t('about_cta_title') }}</h2>
                <p class="mt-2 text-lg text-[#e3f4e9]">{{ $t('about_cta_text') }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('home') }}#productos" class="btn rounded-full bg-white px-6 text-bio-green-700 hover:bg-cream">Ver productos</a>
                <a href="{{ route('inquiries.create') }}" class="btn rounded-full border-2 border-white px-6 text-white hover:bg-white hover:text-bio-green-700">Escríbenos</a>
                @if ($whatsapp)
                    <a href="https://wa.me/52{{ preg_replace('/\D/', '', $whatsapp) }}" class="btn rounded-full bg-bio-lime px-6 text-bio-green-700 hover:bg-white">Escríbenos por WhatsApp</a>
                @endif
            </div>
        </div>
    </section>
    @endif
</x-layouts.store>
