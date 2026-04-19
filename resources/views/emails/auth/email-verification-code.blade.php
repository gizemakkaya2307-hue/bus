<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8">
        <title>Otobus360 Doğrulama Kodu</title>
    </head>
    <body style="margin:0;padding:32px;background:#f3f7fb;font-family:Arial,sans-serif;color:#0f172a;">
        <div style="max-width:640px;margin:0 auto;background:#ffffff;border-radius:24px;padding:32px;border:1px solid #dbe7f0;">
            <p style="margin:0 0 8px;font-size:12px;letter-spacing:0.18em;text-transform:uppercase;color:#0891b2;font-weight:700;">Otobus360</p>
            <h1 style="margin:0 0 16px;font-size:28px;line-height:1.2;">Doğrulama Kodunuz</h1>
            <p style="margin:0 0 24px;font-size:15px;line-height:1.7;">
                Merhaba {{ $userName }}, hesabınızı aktifleştirmek için aşağıdaki 6 haneli kodu kullanın.
            </p>

            <div style="margin:0 0 24px;padding:20px;border-radius:20px;background:#0f172a;color:#ffffff;text-align:center;font-size:32px;font-weight:700;letter-spacing:0.35em;">
                {{ $code }}
            </div>

            <p style="margin:0 0 12px;font-size:14px;line-height:1.7;">
                Bu kod <strong>{{ \Illuminate\Support\Carbon::parse($expiresAt)->format('d.m.Y H:i') }}</strong> tarihine kadar geçerlidir.
            </p>
            <p style="margin:0;font-size:14px;line-height:1.7;color:#475569;">
                Eğer bu işlemi siz yapmadıysanız bu e-postayı dikkate almayabilirsiniz.
            </p>
        </div>
    </body>
</html>
