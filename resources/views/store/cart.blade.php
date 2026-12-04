@php
    $money = fn ($v) => '$'.number_format((float) $v, 2);
    $coupon = $cart->coupon();
    $delivery = old('delivery_method', 'planta');
    $invoice = old('requires_invoice', '1');
@endphp
<x-layouts.store title="Carrito · Biofema">
    <div class="mx-auto max-w-7xl px-5 pt-10 pb-4 sm:px-8">
        <h1 class="font-display text-3xl font-extrabold text-bio-green-700 sm:text-4xl">Tu pedido</h1>
    </div>

    @if (session('status'))
        <div class="mx-auto max-w-7xl px-5 sm:px-8"><p class="intro rounded-xl bg-[#e6f4ea] px-4 py-3 text-sm text-[#1a6b37]">✓ {{ session('status') }}</p></div>
    @endif

    @if ($lines->isEmpty())
        <div class="mx-auto max-w-7xl px-5 py-10 sm:px-8">
            <div class="card flex flex-col items-center gap-4 p-12 text-center">
                <img src="{{ asset('images/mascota-yuca.webp') }}" alt="" class="h-48 w-auto animate-float">
                <p class="text-lg">Tu carrito está vacío.</p>
                <a href="{{ route('home') }}#productos" class="btn-primary rounded-full">Ver productos</a>
            </div>
        </div>
    @else
        <div class="mx-auto flex max-w-7xl flex-wrap items-start gap-8 px-5 pt-4 pb-10 sm:px-8">
            <div class="flex min-w-0 flex-[999_1_560px] flex-col gap-6">
                {{-- Productos --}}
                <section class="card intro p-6 sm:p-7">
                    <h2 class="mb-2 font-display text-xl font-bold">Productos</h2>
                    @foreach ($lines as $line)
                        <div class="flex flex-wrap items-center gap-4 border-t border-[#eef3ec] py-4 first-of-type:border-t-0">
                            <div class="flex h-18 w-24 items-center justify-center rounded-2xl bg-[#f1f6dc] p-2">
                                <img src="{{ $line->product->brandLogo() }}" alt="{{ $line->product->brandName() }}" class="max-h-10 max-w-full">
                            </div>
                            <div class="min-w-0 flex-[1_1_180px]">
                                <div class="text-[17px] font-semibold">{{ $line->product->name }}</div>
                                <div class="mt-1 text-sm text-muted-2">{{ $line->product->sku }} · {{ $money($line->product->price) }} por caja</div>
                            </div>
                            <form method="POST" action="{{ route('cart.update', $line->product) }}" class="flex items-center rounded-xl border border-[#cfdccb]">
                                @csrf @method('PATCH')
                                <button name="quantity" value="{{ $line->quantity - 1 }}" class="size-11 text-xl" aria-label="Quitar una caja">−</button>
                                <span class="min-w-20 text-center font-semibold">{{ $line->quantity }} {{ $line->quantity === 1 ? 'caja' : 'cajas' }}</span>
                                <button name="quantity" value="{{ $line->quantity + 1 }}" class="size-11 text-xl" aria-label="Agregar una caja">+</button>
                            </form>
                            <div class="w-28 text-right text-[17px] font-bold">{{ $money($line->total) }}</div>
                            <form method="POST" action="{{ route('cart.remove', $line->product) }}">
                                @csrf @method('DELETE')
                                <button class="text-sm text-muted-2 underline hover:text-bio-red-700">Quitar</button>
                            </form>
                        </div>
                    @endforeach
                </section>

                {{-- Datos del pedido --}}
                <form id="checkout" method="POST" action="{{ route('checkout.store') }}" style="--d:.12s" class="card intro flex flex-col gap-7 p-6 sm:p-7" novalidate>
                    @csrf
                    @if ($errors->any() && ! $errors->has('code'))
                        <p class="rounded-xl bg-[#fbe9e6] px-4 py-3 text-sm text-bio-red-700">Revisa los campos marcados.</p>
                    @endif

                    <fieldset>
                        <legend class="mb-4 font-display text-xl font-bold">Tus datos</legend>
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach (['business_name' => 'Nombre o razón social', 'requester_name' => 'Nombre de quien solicita', 'phone' => 'Teléfono / WhatsApp', 'email' => 'Correo electrónico'] as $name => $label)
                                <label class="field">{{ $label }}
                                    <input class="input" name="{{ $name }}" value="{{ old($name) }}" type="{{ $name === 'email' ? 'email' : ($name === 'phone' ? 'tel' : 'text') }}" required>
                                    @error($name)<span class="error">{{ $message }}</span>@enderror
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend class="mb-3 font-display text-xl font-bold">¿Cómo recibes tu pedido?</legend>
                        <div class="grid gap-3 sm:grid-cols-3">
                            @foreach ($deliveryMethods as $value => $label)
                                <label class="flex cursor-pointer flex-col gap-1 rounded-xl border border-[#cfdccb] p-4 has-checked:border-2 has-checked:border-bio-green has-checked:bg-[#eef6ec]">
                                    <span class="flex items-center gap-2 font-bold"><input type="radio" name="delivery_method" value="{{ $value }}" class="accent-bio-green" @checked($delivery === $value)> {{ $label }}</span>
                                    <span class="text-[13px] text-muted">{{ $value === 'planta' ? 'Sin costo · Mérida' : 'Precio por tarima según tu estado' }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div data-show-when="delivery_method=planta" class="intro mt-3.5 rounded-xl bg-[#f3f7e4] px-4 py-3 text-sm leading-relaxed">
                            Planta {{ \App\Models\Setting::get('company_name', 'Grupo Biofema') }} · {{ \App\Models\Setting::get('address') }}<br>
                            {{ \App\Models\Setting::get('hours_weekdays') }} · {{ \App\Models\Setting::get('hours_saturday') }}
                        </div>
                        <div data-show-when="delivery_method=fletera_domicilio,fletera_ocurre" class="intro mt-3.5">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="field">Estado
                                    <select class="input" name="destination_state" data-shipping-state>
                                        <option value="">Selecciona…</option>
                                        @foreach ($states as $state)<option value="{{ $state }}" @selected(old('destination_state') === $state)>{{ $state }}</option>@endforeach
                                    </select>
                                    @error('destination_state')<span class="error">{{ $message }}</span>@enderror
                                </label>
                                <label class="field">Ciudad destino<input class="input" name="destination_city" value="{{ old('destination_city') }}">@error('destination_city')<span class="error">{{ $message }}</span>@enderror</label>
                                <label class="field">Código postal<input class="input" name="destination_zip" inputmode="numeric" maxlength="5" value="{{ old('destination_zip') }}">@error('destination_zip')<span class="error">{{ $message }}</span>@enderror</label>
                                <div data-show-when="delivery_method=fletera_domicilio" class="sm:col-span-2">
                                    <label class="field">Dirección de entrega<input class="input" name="address" value="{{ old('address') }}">@error('address')<span class="error">{{ $message }}</span>@enderror</label>
                                </div>
                            </div>
                            <p class="mt-3 rounded-xl bg-[#f1f6dc] px-4 py-3 text-sm">
                                @if ($palletQuote->pallets)
                                    Tu pedido ocupa <b>{{ $palletQuote->pallets }} {{ $palletQuote->pallets === 1 ? 'tarima' : 'tarimas' }}</b>
                                    ({{ $palletQuote->boxes }} {{ $palletQuote->boxes === 1 ? 'caja' : 'cajas' }}@if ($palletQuote->weight), {{ \App\Models\Product::num($palletQuote->weight) }} kg @endif).
                                    El flete se cobra por tarima según el estado.
                                @else
                                    Calculamos peso, cajas y medidas por ti y te enviamos la cotización del flete antes de cobrarlo.
                                @endif
                                <span data-shipping-note class="mt-1 block text-muted-2"></span>
                            </p>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <legend class="font-display text-xl font-bold">¿Requieres factura?</legend>
                            <div class="flex gap-2">
                                @foreach (['1' => 'Sí', '0' => 'No'] as $value => $label)
                                    <label class="flex min-h-11 min-w-18 cursor-pointer items-center justify-center gap-2 rounded-full border border-[#cfdccb] px-4 font-semibold has-checked:border-2 has-checked:border-bio-green has-checked:bg-[#eef6ec]">
                                        <input type="radio" name="requires_invoice" value="{{ $value }}" class="accent-bio-green" @checked((string) $invoice === (string) $value)> {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div data-show-when="requires_invoice=1" class="intro mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            <label class="field">RFC<input class="input uppercase" name="rfc" maxlength="13" value="{{ old('rfc') }}">@error('rfc')<span class="error">{{ $message }}</span>@enderror</label>
                            <label class="field">Razón social<input class="input" name="tax_name" value="{{ old('tax_name') }}">@error('tax_name')<span class="error">{{ $message }}</span>@enderror</label>
                            <label class="field">C.P. fiscal (SAT)<input class="input" name="tax_zip" inputmode="numeric" maxlength="5" value="{{ old('tax_zip') }}">@error('tax_zip')<span class="error">{{ $message }}</span>@enderror</label>
                            <label class="field">Régimen fiscal
                                <select class="input" name="tax_regime">
                                    <option value="">Selecciona…</option>
                                    @foreach ($taxRegimes as $code => $label)<option value="{{ $code }}" @selected(old('tax_regime') == $code)>{{ $label }}</option>@endforeach
                                </select>@error('tax_regime')<span class="error">{{ $message }}</span>@enderror
                            </label>
                            <label class="field">Uso del CFDI
                                <select class="input" name="cfdi_use">
                                    @foreach ($cfdiUses as $code => $label)<option value="{{ $code }}" @selected(old('cfdi_use', 'G03') == $code)>{{ $label }}</option>@endforeach
                                </select>@error('cfdi_use')<span class="error">{{ $message }}</span>@enderror
                            </label>
                            <label class="field">Correo para la factura<input class="input" type="email" name="invoice_email" value="{{ old('invoice_email') }}">@error('invoice_email')<span class="error">{{ $message }}</span>@enderror</label>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend class="mb-3 font-display text-xl font-bold">Forma de pago</legend>
                        <div class="grid gap-3 sm:grid-cols-3">
                            @foreach ($paymentMethods as $value => $label)
                                <label class="flex min-h-13 cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#cfdccb] font-semibold has-checked:border-2 has-checked:border-bio-green has-checked:bg-[#eef6ec]">
                                    <input type="radio" name="payment_method" value="{{ $value }}" class="accent-bio-green" @checked(old('payment_method', 'transferencia') === $value)> {{ $label }}
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method')<span class="error">{{ $message }}</span>@enderror
                    </fieldset>

                    <label class="field">Notas del pedido (opcional)
                        <textarea class="input" name="notes" rows="3">{{ old('notes') }}</textarea>
                    </label>
                </form>
            </div>

            {{-- Resumen --}}
            <aside style="--d:.2s" class="card intro sticky top-24 flex min-w-0 flex-[1_1_340px] flex-col gap-4 p-6 sm:p-7">
                <h2 class="font-display text-xl font-bold">Resumen</h2>

                @if ($coupon)
                    <div class="flex items-center justify-between rounded-xl bg-[#e6f4ea] px-3 py-2.5 text-sm text-[#1a6b37]">
                        <span>Cupón <b class="font-mono">{{ $coupon->code }}</b> aplicado</span>
                        <form method="POST" action="{{ route('cart.coupon.remove') }}">@csrf @method('DELETE')<button class="underline">Quitar</button></form>
                    </div>
                @else
                    <form method="POST" action="{{ route('cart.coupon') }}" class="field">
                        @csrf
                        Cupón de descuento
                        <div class="flex gap-2">
                            <input class="input font-mono uppercase" name="code" value="{{ old('code') }}" placeholder="Ej. BIENVENIDO10">
                            <button class="btn rounded-xl bg-bio-green-700 text-white hover:bg-ink">Aplicar</button>
                        </div>
                        @error('code')<span class="rounded-lg bg-[#fbe9e6] px-3 py-2 text-sm text-bio-red-700">{{ $message }}</span>@enderror
                    </form>
                @endif

                <dl class="flex flex-col gap-2.5 text-[15px]">
                    <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ $money($cart->subtotal()) }}</dd></div>
                    <div class="flex justify-between text-[#1a6b37]"><dt>Descuento</dt><dd>− {{ $money($cart->discount()) }}</dd></div>
                    <div class="flex justify-between"><dt>Entrega</dt><dd><span data-show-when="delivery_method=planta">Gratis (en planta)</span><span data-show-when="delivery_method=fletera_domicilio,fletera_ocurre" data-shipping-price>Flete por cotizar</span></dd></div>
                    <div class="flex justify-between border-t border-line pt-3.5 text-xl font-bold"><dt>Total</dt><dd data-shipping-total data-base="{{ $cart->total() }}">{{ $money($cart->total()) }}</dd></div>
                </dl>

                <button form="checkout" class="btn-primary min-h-13 rounded-full text-[17px]">Enviar pedido</button>
                <p class="text-center text-[13px] text-muted-2">Te confirmamos tu pedido por WhatsApp y correo. Si eliges fletera y aún no tenemos tarifa para tu estado, te enviamos la cotización.</p>
                <script type="application/json" id="shipping-data">@json($shippingData)</script>
            </aside>
        </div>
    @endif
</x-layouts.store>
