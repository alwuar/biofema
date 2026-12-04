<div class="flex flex-col items-center gap-3 py-4 text-center">
    <img src="{{ asset('images/mascota-vita.webp') }}" alt="" class="h-36 w-auto animate-float">
    <p class="font-display text-2xl font-extrabold text-bio-green-700">¡Mensaje enviado!</p>
    <p class="text-muted">Gracias por escribirnos. Te respondemos lo antes posible{{ \App\Models\Setting::get('hours_weekdays') ? ', '.mb_strtolower(\App\Models\Setting::get('hours_weekdays')) : '' }}.</p>
</div>
