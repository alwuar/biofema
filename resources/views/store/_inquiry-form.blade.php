{{-- Formulario de preguntas y cotizaciones. $origin: 'widget' (ventana flotante) o 'page'. --}}
@php
    $products ??= \App\Models\Product::query()->active()->get();
    $fromHere = old('origin') === $origin;
    $selectedType = $fromHere ? old('type', 'pregunta') : ($type ?? 'pregunta');
    $selectedProduct = $fromHere ? old('product_id') : ($productId ?? null);
    $err = fn ($field) => $fromHere ? $errors->first($field) : null;
@endphp
<form method="POST" action="{{ route('inquiries.store') }}" class="flex flex-col gap-4" novalidate>
    @csrf
    <input type="hidden" name="origin" value="{{ $origin }}">
    {{-- Campo trampa para robots --}}
    <div class="hidden" aria-hidden="true"><label>No llenar<input name="website" tabindex="-1" autocomplete="off"></label></div>

    <div class="grid grid-cols-2 gap-2" role="radiogroup" aria-label="¿Qué necesitas?">
        @foreach (\App\Models\Inquiry::TYPES as $value => $label)
            <label class="flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-full border border-[#cfdccb] px-3 text-sm font-semibold has-checked:border-2 has-checked:border-bio-green has-checked:bg-[#eef6ec]">
                <input type="radio" name="type" value="{{ $value }}" class="accent-bio-green" @checked($selectedType === $value)>
                {{ $value === 'pregunta' ? 'Tengo una pregunta' : 'Quiero cotizar' }}
            </label>
        @endforeach
    </div>

    <div class="grid gap-3 sm:grid-cols-2">
        <label class="field">Nombre<input class="input" name="name" value="{{ $fromHere ? old('name') : '' }}" autocomplete="name" required>@if ($e = $err('name'))<span class="error">{{ $e }}</span>@endif</label>
        <label class="field">Correo<input class="input" type="email" name="email" value="{{ $fromHere ? old('email') : '' }}" autocomplete="email" required>@if ($e = $err('email'))<span class="error">{{ $e }}</span>@endif</label>
        <label class="field"><span>WhatsApp <span class="font-normal text-muted-2">(opcional)</span></span><input class="input" type="tel" name="phone" value="{{ $fromHere ? old('phone') : '' }}" autocomplete="tel"></label>
        <label class="field"><span>Negocio <span class="font-normal text-muted-2">(opcional)</span></span><input class="input" name="company" value="{{ $fromHere ? old('company') : '' }}" autocomplete="organization"></label>
    </div>

    <div data-show-when="type=cotizacion" class="grid gap-3 rounded-2xl bg-[#f1f6dc] p-3 sm:grid-cols-3">
        <label class="field sm:col-span-3">Producto
            <select class="input" name="product_id">
                <option value="">Varios / no sé</option>
                @foreach ($products as $p)<option value="{{ $p->id }}" @selected((string) $selectedProduct === (string) $p->id)>{{ $p->name }}</option>@endforeach
            </select>
        </label>
        <label class="field">Cajas aprox.<input class="input" type="number" min="1" name="boxes" value="{{ $fromHere ? old('boxes') : '' }}">@if ($e = $err('boxes'))<span class="error">{{ $e }}</span>@endif</label>
        <label class="field sm:col-span-2">¿A dónde se envía?<input class="input" name="destination" value="{{ $fromHere ? old('destination') : '' }}" placeholder="Ciudad y estado"></label>
    </div>

    <label class="field">Mensaje
        <textarea class="input" name="message" rows="4" required placeholder="Hola, quiero saber si me pueden enviar… y si hay mejor precio por volumen.">{{ $fromHere ? old('message') : '' }}</textarea>
        @if ($e = $err('message'))<span class="error">{{ $e }}</span>@endif
    </label>

    <button class="btn-primary rounded-full">Enviar mensaje</button>
    <p class="text-center text-xs text-muted-2">Te respondemos por correo{{ \App\Models\Setting::get('whatsapp') ? ' o WhatsApp' : '' }} en horario de oficina.</p>
</form>
