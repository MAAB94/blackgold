<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $heading }}</title></head>
<body style="margin:0;padding:0;background:#f4f2ec;font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f2ec;padding:24px 12px;">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:10px;overflow:hidden;">
<tr><td style="background:#0d0d0f;padding:20px 28px;color:#ffffff;font-size:18px;font-weight:bold;">Black <span style="color:#c9a227;">Gold</span> Consultants</td></tr>
<tr><td style="padding:28px 28px 8px;">
<h1 style="margin:0 0 8px;font-size:22px;color:#0d0d0f;">{{ $heading }}</h1>
<p style="margin:0 0 20px;font-size:14px;line-height:1.5;color:#555;">{{ $intro }}</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
@foreach($rows as $label => $value)
@continue($value === null || $value === '')
<tr>
<td style="padding:10px 12px;border-bottom:1px solid #eee;width:38%;color:#777;vertical-align:top;">{{ $label }}</td>
<td style="padding:10px 12px;border-bottom:1px solid #eee;color:#111;vertical-align:top;white-space:pre-line;">{{ $value }}</td>
</tr>
@endforeach
</table>
</td></tr>
<tr><td style="padding:20px 28px 28px;font-size:12px;color:#999;">Sent automatically by blackgoldconsultants.com on {{ now()->format('d M Y, H:i') }} UTC.</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
