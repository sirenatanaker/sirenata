<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi Admin - SIRENATA</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; background-color: #f1f5f9; color: #0f172a; padding: 24px 12px; }
        .container { max-width: 580px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; }
        .header { background-color: #13416B; padding: 24px 28px; }
        .header-title { color: #ffffff; font-size: 20px; font-weight: bold; margin: 0; }
        .header-subtitle { color: #cbd5e1; font-size: 12px; margin-top: 4px; }
        .body { padding: 28px; }
        .body p { font-size: 14px; line-height: 1.65; color: #334155; margin-bottom: 14px; }
        .btn-wrap { text-align: center; margin: 24px 0; }
        .btn { display: inline-block; padding: 12px 28px; background-color: #0B5CFF; color: #ffffff !important; text-decoration: none; border-radius: 8px; font-size: 14px; font-weight: bold; }
        .note-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; font-size: 13px; color: #475569; margin: 18px 0; }
        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 22px 0; }
        .url-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 14px; word-break: break-all; font-size: 12px; color: #475569; font-family: monospace; }
        .footer { background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 16px 28px; text-align: center; font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="header-title">SIRENATA</h1>
            <p class="header-subtitle">Sistem Informasi Perencanaan Tenaga Kerja Nasional, Kementerian Ketenagakerjaan RI</p>
        </div>

        <div class="body">
            <p>Halo, <strong>{{ $user->name }}</strong>,</p>
            <p>Kami menerima permintaan untuk mengatur ulang kata sandi akun Admin SIRENATA Anda. Klik tombol di bawah ini untuk membuat kata sandi baru:</p>

            <div class="btn-wrap">
                <a href="{{ $url }}" class="btn">Atur Ulang Kata Sandi</a>
            </div>

            <div class="note-box">
                Tautan ini hanya berlaku satu kali dan akan kedaluwarsa dalam <strong>{{ $expireMinutes ?? 60 }} menit</strong>. Setelah kata sandi diperbarui, seluruh sesi SSO aktif pada aplikasi terhubung akan otomatis keluar demi keamanan akun Anda.
            </div>

            <p>Jika Anda tidak pernah mengajukan permintaan ini, abaikan email ini. Kata sandi akun Anda tidak akan berubah.</p>

            <hr class="divider">
            <p style="font-size: 12.5px; color: #64748b; margin-bottom: 8px;">Jika tombol di atas tidak berfungsi, salin dan buka tautan berikut di browser Anda:</p>
            <div class="url-box">{{ $url }}</div>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Kementerian Ketenagakerjaan RI. Email ini dikirim otomatis, mohon tidak membalas.</p>
        </div>
    </div>
</body>
</html>
