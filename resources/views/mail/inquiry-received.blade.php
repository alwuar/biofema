@php($i = $inquiry)
<!DOCTYPE html>
<html lang="es">
<body style="margin:0;background:#f4f7f2;font-family:Arial,Helvetica,sans-serif;color:#10221a">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:24px 0"><tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#fff;border-radius:16px;overflow:hidden">
    <tr><td style="background:#12663f;color:#fff;padding:20px 28px;font-size:18px;font-weight:bold">Nueva {{ mb_strtolower($i->typeLabel()) }} desde la tienda</td></tr>
    <tr><td style="padding:24px 28px;font-size:15px;line-height:1.6">
        <p style="margin:0 0 4px"><b>{{ $i->name }}</b>@if ($i->company) · {{ $i->company }}@endif</p>
        <p style="margin:0 0 16px;color:#4b5e52">{{ $i->email }}@if ($i->phone) · {{ $i->phone }}@endif</p>
        @if ($i->type === 'cotizacion')
            <p style="margin:0 0 16px;background:#f1f6dc;padding:12px 14px;border-radius:10px">
                Producto: {{ $i->product?->name ?? 'Varios / no especificó' }}<br>
                Cajas aprox.: {{ $i->boxes ?? '—' }}<br>
                Destino: {{ $i->destination ?: '—' }}
            </p>
        @endif
        <p style="margin:0;white-space:pre-line">{{ $i->message }}</p>
        <p style="margin:24px 0 0"><a href="{{ route('admin.inquiries.show', $i) }}" style="background:#219a50;color:#fff;padding:12px 20px;border-radius:999px;text-decoration:none;font-weight:bold">Responder desde el panel</a></p>
        <p style="margin:16px 0 0;font-size:13px;color:#5a6b60">También puedes responder este correo directamente: la respuesta le llega al cliente.</p>
    </td></tr>
</table>
</td></tr></table>
</body>
</html>
