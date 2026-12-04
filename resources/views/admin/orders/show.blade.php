@php
    $money = fn ($v) => '$'.number_format((float) $v, 2);
    $next = $order->status->nextAction($order->delivery_method);
@endphp
<x-layouts.admin title="Pedido #{{ $order->number }}">
    <a href="{{ route('admin.orders.index') }}" class="text-sm text-muted-2 hover:text-ink">← Pedidos</a>
    <div class="mt-2 mb-6 flex flex-wrap items-center gap-3">
        <h1 class="font-display text-3xl font-bold">#{{ $order->number }}</h1>
        <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $order->status->badge() }}">{{ $order->status->label() }}</span>
        <span class="text-sm text-muted-2">{{ $order->created_at->format('d/m/Y H:i') }}</span>
        @if ($wa = $order->whatsappUrl('Hola '.$order->requester_name.', te escribimos de Biofema sobre tu pedido #'.$order->number))
            <a href="{{ $wa }}" target="_blank" class="btn-outline ml-auto">Escribir por WhatsApp</a>
        @endif
    </div>

    <div class="flex flex-wrap items-start gap-6">
        <div class="flex min-w-0 flex-[999_1_520px] flex-col gap-6">
            <section class="card p-6">
                <h2 class="mb-3 font-display text-xl font-bold">Productos</h2>
                <table class="w-full text-sm">
                    @foreach ($order->items as $item)
                        <tr class="border-t border-[#eef3ec] first:border-t-0">
                            <td class="py-2.5 pr-2"><b>{{ $item->quantity }}</b> × {{ $item->name }} <span class="font-mono text-xs text-muted-2">{{ $item->sku }}</span></td>
                            <td class="py-2.5 text-right text-muted-2">{{ $money($item->unit_price) }}</td>
                            <td class="py-2.5 text-right font-semibold">{{ $money($item->line_total) }}</td>
                        </tr>
                    @endforeach
                </table>
                <dl class="mt-4 ml-auto flex max-w-xs flex-col gap-1.5 border-t border-line pt-3 text-sm">
                    <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ $money($order->subtotal) }}</dd></div>
                    <div class="flex justify-between"><dt>Descuento {{ $order->coupon_code }}</dt><dd>− {{ $money($order->discount) }}</dd></div>
                    <div class="flex justify-between"><dt>Flete</dt><dd>{{ $order->shipping === null ? 'Por cotizar' : $money($order->shipping) }}</dd></div>
                    <div class="flex justify-between text-lg font-bold"><dt>Total</dt><dd>{{ $money($order->total) }}</dd></div>
                </dl>
            </section>

            <div class="grid gap-6 md:grid-cols-2">
                <section class="card p-6 text-sm leading-relaxed">
                    <h2 class="mb-2 font-display text-lg font-bold">Cliente</h2>
                    <p><b>{{ $order->business_name }}</b><br>{{ $order->requester_name }}<br>
                        <a href="tel:{{ $order->phone }}" class="text-bio-green-600">{{ $order->phone }}</a><br>
                        <a href="mailto:{{ $order->email }}" class="text-bio-green-600">{{ $order->email }}</a></p>
                    <h3 class="mt-4 mb-1 font-semibold">Entrega · {{ $order->deliveryLabel() }}</h3>
                    @if ($order->usesFreight())
                        <p>{{ $order->destination_city }}, {{ $order->destination_state }}, C.P. {{ $order->destination_zip }}@if ($order->address)<br>{{ $order->address }}@endif</p>
                        <div class="mt-3 rounded-xl bg-paper p-3">
                            <p class="font-semibold">Datos para cotizar con la fletera</p>
                            <ul class="mt-1 text-muted">
                                <li>{{ $order->boxes() }} {{ $order->boxes() === 1 ? 'caja' : 'cajas' }} · {{ $order->pallets ? \App\Models\Product::num($order->pallets).' '.((float) $order->pallets === 1.0 ? 'tarima' : 'tarimas') : 'tarimas sin calcular' }}</li>
                                <li>Peso total: {{ $order->total_weight_kg ? \App\Models\Product::num($order->total_weight_kg).' kg' : 'falta el peso de alguna caja' }}</li>
                                <li>Valor de la mercancía: {{ $money($order->subtotal - $order->discount) }}</li>
                                @foreach ($order->items as $item)
                                    @if ($item->product?->box_length_cm)
                                        <li>{{ $item->sku }}: caja de {{ \App\Models\Product::num($item->product->box_length_cm) }} × {{ \App\Models\Product::num($item->product->box_width_cm) }} × {{ \App\Models\Product::num($item->product->box_height_cm) }} cm</li>
                                    @endif
                                @endforeach
                                <li>Servicio: {{ $order->delivery_method === 'fletera_ocurre' ? 'ocurre' : 'entrega a domicilio' }}</li>
                            </ul>
                        </div>
                    @endif
                    @if ($order->notes)
                        <h3 class="mt-4 mb-1 font-semibold">Notas del cliente</h3><p class="whitespace-pre-line">{{ $order->notes }}</p>
                    @endif
                </section>
                <section class="card p-6 text-sm leading-relaxed">
                    <h2 class="mb-2 font-display text-lg font-bold">Factura</h2>
                    @if ($order->requires_invoice)
                        <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-1">
                            <dt class="text-muted-2">RFC</dt><dd class="font-mono">{{ $order->rfc }}</dd>
                            <dt class="text-muted-2">Razón social</dt><dd>{{ $order->tax_name }}</dd>
                            <dt class="text-muted-2">C.P. fiscal</dt><dd>{{ $order->tax_zip }}</dd>
                            <dt class="text-muted-2">Régimen</dt><dd>{{ \App\Models\Order::TAX_REGIMES[$order->tax_regime] ?? $order->tax_regime }}</dd>
                            <dt class="text-muted-2">Uso CFDI</dt><dd>{{ \App\Models\Order::CFDI_USES[$order->cfdi_use] ?? $order->cfdi_use }}</dd>
                            <dt class="text-muted-2">Correo</dt><dd>{{ $order->invoice_email }}</dd>
                        </dl>
                    @else
                        <p class="text-muted-2">No requiere factura.</p>
                    @endif
                    <h3 class="mt-4 mb-1 font-semibold">Pago</h3>
                    <p>{{ $order->paymentLabel() }} · {{ \App\Models\Order::PAYMENT_STATUSES[$order->payment_status] }}</p>
                </section>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="card flex min-w-0 flex-[1_1_300px] flex-col gap-4 p-6">
            @csrf @method('PUT')
            <h2 class="font-display text-lg font-bold">Actualizar pedido</h2>
            @if ($order->status === \App\Enums\OrderStatus::CotizarFlete)
                <p class="rounded-lg bg-[#fbe9e6] px-3 py-2 text-sm text-bio-red-700">Cotiza el flete con la fletera y escríbelo aquí. Al guardarlo, el pedido pasa a «Nuevo» y el total se actualiza.</p>
            @endif
            <label class="field">Estado
                <select class="input" name="status">
                    @foreach ($statuses as $s)<option value="{{ $s->value }}" @selected($order->status === $s)>{{ $s->label() }}</option>@endforeach
                </select>
                @if ($next)<span class="text-xs font-normal text-muted-2">Siguiente paso sugerido: {{ $next->label() }}</span>@endif
            </label>
            <label class="field">Estado del pago
                <select class="input" name="payment_status">
                    @foreach (\App\Models\Order::PAYMENT_STATUSES as $value => $label)<option value="{{ $value }}" @selected($order->payment_status === $value)>{{ $label }}</option>@endforeach
                </select>
            </label>
            @if ($order->usesFreight())
                <label class="field">Costo del flete (MXN)<input class="input" type="number" step="0.01" min="0" name="shipping" value="{{ old('shipping', $order->shipping) }}">@error('shipping')<span class="error">{{ $message }}</span>@enderror</label>
                <label class="field">Fletera<input class="input" name="carrier" value="{{ old('carrier', $order->carrier) }}"></label>
                <label class="field">Número de guía<input class="input" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}"></label>
            @else
                <input type="hidden" name="shipping" value="0">
            @endif
            <label class="field">Motivo de cancelación (si aplica)<input class="input" name="cancel_reason" value="{{ old('cancel_reason', $order->cancel_reason) }}">@error('cancel_reason')<span class="error">{{ $message }}</span>@enderror</label>
            <label class="field">Notas internas<textarea class="input" name="admin_notes" rows="3">{{ old('admin_notes', $order->admin_notes) }}</textarea></label>
            <button class="btn-primary">Guardar cambios</button>
            <p class="text-xs text-muted-2">Al cancelar, el stock de los productos se regresa al inventario.</p>
        </form>
    </div>
</x-layouts.admin>
