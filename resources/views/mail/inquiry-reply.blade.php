@php($i = $inquiry)
<!DOCTYPE html>
<html lang="es">
<body style="margin:0;background:#f4f7f2;font-family:Arial,Helvetica,sans-serif;color:#10221a">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:24px 0"><tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#fff;border-radius:16px;overflow:hidden">
    <tr><td style="background:#0b2417;padding:20px 28px"><img src="{{ asset('images/biofema.png') }}" alt="Biofema" height="30" style="background:#fff;padding:8px 12px;border-radius:8px"></td></tr>
    <tr><td style="padding:24px 28px;font-size:15px;line-height:1.6">
        <p style="margin:0 0 16px">Hola {{ $i->name }},</p>
        <p style="margin:0 0 20px;white-space:pre-line">{{ $i->reply }}</p>
        <p style="margin:0;color:#4b5e52">Saludos,<br>{{ \App\Models\Setting::get('company_name', 'Grupo Biofema') }}</p>
        <div style="margin-top:24px;border-top:1px solid #e6eee3;padding-top:14px;font-size:13px;color:#5a6b60">
            <p style="margin:0 0 4px">Tu mensaje del {{ $i->created_at->format('d/m/Y') }}:</p>
            <p style="margin:0;white-space:pre-line">{{ $i->message }}</p>
        </div>
    </td></tr>
</table>
</td></tr></table>
</body>
</html>
