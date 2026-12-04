@php($money = fn ($v) => '$'.number_format((float) $v, 2))
<!DOCTYPE html>
<html lang="es">
<body style="margin:0;background:#f4f7f2;font-family:Arial,Helvetica,sans-serif;color:#10221a">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7f2;padding:24px 0">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden">
    <tr><td style="background:#0b2417;padding:24px 28px">
        <img src="{{ asset('images/biofema.png') }}" alt="Biofema" height="32" style="background:#fff;padding:8px 12px;border-radius:8px">
    </td></tr>
    <tr><td style="padding:28px">
        @if ($forCustomer)
            <h1 style="margin:0 0 8px;font-size:24px">¡Gracias, {{ $order->requester_name }}!</h1>
            <p style="margin:0 0 20px;color:#4b5e52">Recibimos tu pedido <b>#{{ $order->number }}</b>. {{ $order->usesFreight() ? ($order->shipping === null ? 'Te enviaremos la cotización del flete en breve.' : 'Te avisamos cuando salga con su número de guía.') : 'Te avisamos cuando esté listo para recoger en planta.' }}</p>
        @else
            <h1 style="margin:0 0 8px;font-size:24px">Nuevo pedido #{{ $order->number }}</h1>
            <p style="margin:0 0 20px;color:#4b5e52">{{ $order->business_name }} · {{ $order->requester_name }} · {{ $order->phone }} · {{ $order->email }}</p>
        @endif

        <table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:14px">
            @foreach ($order->items as $item)
                <tr style="border-top:1px solid #e6eee3">
                    <td>{{ $item->quantity }} × {{ $item->name }} <span style="color:#5a6b60">({{ $item->sku }})</span></td>
                    <td align="right">{{ $money($item->line_total) }}</td>
                </tr>
            @endforeach
            <tr style="border-top:1px solid #e6eee3"><td>Subtotal</td><td align="right">{{ $money($order->subtotal) }}</td></tr>
            @if ((float) $order->discount > 0)
                <tr><td>Descuento {{ $order->coupon_code }}</td><td align="right">− {{ $money($order->discount) }}</td></tr>
            @endif
            <tr><td>Entrega · {{ $order->deliveryLabel() }}</td><td align="right">{{ $order->shipping === null ? 'Por cotizar' : $money($order->shipping) }}</td></tr>
            <tr style="border-top:2px solid #10221a;font-weight:bold"><td>Total</td><td align="right">{{ $money($order->total) }}</td></tr>
        </table>

        <p style="margin:20px 0 0;font-size:14px;color:#4b5e52">
            Pago: {{ $order->paymentLabel() }} ·
            Factura: {{ $order->requires_invoice ? 'Sí ('.$order->rfc.')' : 'No' }}
            @if ($order->usesFreight())<br>Destino: {{ $order->destination_city }}, {{ $order->destination_state }}, C.P. {{ $order->destination_zip }} {{ $order->address }}@endif
        </p>
        @unless ($forCustomer)
            <p style="margin:24px 0 0"><a href="{{ route('admin.orders.show', $order) }}" style="background:#219a50;color:#fff;padding:12px 20px;border-radius:10px;text-decoration:none;font-weight:bold">Abrir en el panel</a></p>
        @endunless
    </td></tr>
    <tr><td style="background:#f4f7f2;padding:18px 28px;font-size:12px;color:#5a6b60">{{ \App\Models\Setting::get('company_name', 'Grupo Biofema') }} · {{ \App\Models\Setting::get('address') }}</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
