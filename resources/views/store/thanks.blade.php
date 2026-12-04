@php
    $money = fn ($v) => '$'.number_format((float) $v, 2);
    $bank = \App\Models\Setting::get('bank_details');
    $wa = \App\Models\Setting::get('whatsapp');
@endphp
<x-layouts.store title="Pedido #{{ $order->number }} · Biofema">
    <section class="mx-auto flex max-w-5xl flex-wrap items-center gap-10 px-5 py-14 sm:px-8">
        <span class="intro-pop mx-auto"><img src="{{ asset('images/mascota-yuca.webp') }}" alt="Mascota de Yuca Film" class="h-72 w-auto animate-float sm:h-80"></span>
        <div class="intro min-w-0 flex-[1_1_380px]" style="--d:.15s">
            <h1 class="font-display text-4xl font-extrabold text-bio-green-700">¡Gracias por tu pedido!</h1>
            <p class="mt-3 text-[17px] leading-relaxed text-muted">
                Pedido <b class="text-ink">#{{ $order->number }}</b> por <b class="text-ink">{{ $money($order->total) }}</b>.
                Te enviamos la confirmación a <b class="text-ink">{{ $order->email }}</b>.
                @if ($order->usesFreight() && $order->shipping === null)
                    En breve te mandamos la cotización del flete y, cuando salga, tu número de guía.
                @elseif ($order->usesFreight())
                    Incluye el flete a {{ $order->destination_state }} ({{ \App\Models\Product::num($order->pallets) }} {{ (float) $order->pallets === 1.0 ? 'tarima' : 'tarimas' }}). Cuando salga te mandamos tu número de guía.
                @else
                    Te avisamos cuando esté listo para recoger en planta.
                @endif
            </p>

            <div class="card mt-6 p-5">
                <h2 class="font-display text-lg font-bold">Cómo pagar · {{ $order->paymentLabel() }}</h2>
                @if ($order->payment_method === 'transferencia' && $bank)
                    <p class="mt-2 text-sm whitespace-pre-line text-muted">{{ $bank }}</p>
                    <p class="mt-2 text-sm text-muted">Usa <b class="font-mono text-ink">#{{ $order->number }}</b> como referencia.</p>
                @else
                    <p class="mt-2 text-sm text-muted">Te enviaremos la liga o ficha de pago junto con la confirmación de tu pedido{{ $order->usesFreight() && $order->shipping === null ? ' y la cotización del flete' : '' }}.</p>
                @endif
            </div>

            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('home') }}" class="btn-primary rounded-full">Volver a la tienda</a>
                @if ($wa)
                    <a href="https://wa.me/52{{ preg_replace('/\D/', '', $wa) }}?text={{ rawurlencode('Hola, acabo de hacer el pedido #'.$order->number) }}" class="btn-outline rounded-full">Escribir por WhatsApp</a>
                @endif
            </div>
        </div>
    </section>
</x-layouts.store>
