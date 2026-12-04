<x-layouts.store title="Preguntas y cotizaciones · Biofema" :hide-inquiry-widget="true">
    <section class="mx-auto grid max-w-6xl gap-10 px-5 py-14 sm:px-8 lg:grid-cols-[1fr_1.1fr]">
        <div>
            <p class="intro inline-block -rotate-2 rounded-md bg-bio-red px-3 py-1 text-sm font-bold text-white">Escríbenos</p>
            <h1 style="--d:.08s" class="intro mt-5 font-display text-4xl leading-tight font-extrabold text-bio-green-700 sm:text-5xl">¿Tienes una pregunta o quieres cotizar?</h1>
            <p style="--d:.16s" class="intro mt-5 text-lg leading-relaxed text-muted">Pregúntanos por medidas, envíos a tu ciudad o precios por volumen. Una persona del equipo te contesta.</p>
            <img src="{{ asset('images/mascota-yuca.webp') }}" alt="" class="mt-8 hidden h-72 w-auto animate-float lg:block">
        </div>
        <div style="--d:.2s" class="intro card rounded-3xl p-6 sm:p-8">
            @if (session('inquiry_sent'))
                @include('store._inquiry-sent')
                <a href="{{ route('home') }}" class="btn-outline mx-auto mt-2 flex rounded-full">Volver a la tienda</a>
            @else
                @include('store._inquiry-form', ['origin' => 'page'])
            @endif
        </div>
    </section>
</x-layouts.store>
