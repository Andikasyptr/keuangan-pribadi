<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Akun KeuanganKu Pro Aktif</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #1e293b;">
    <h2>Halo, {{ $user->name }}!</h2>

    <p>
        Pembayaran Anda telah <strong>lunas</strong> dan akun <strong>KeuanganKu</strong> milik Anda kini sudah berstatus <strong>Pro</strong> selama <strong>{{ $months }} bulan</strong>.
    </p>

    @if ($expiresAtFormatted)
        <p>Masa aktif paket Pro berlaku sampai: <strong>{{ $expiresAtFormatted }}</strong>.</p>
    @endif

    <p>
        Silakan login ke dashboard untuk mulai menggunakan seluruh fitur Pro.
    </p>

    <p>Terima kasih,<br>Tim KeuanganKu</p>
</body>
</html>