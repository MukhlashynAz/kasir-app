<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invitation Akun</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f9fafb; font-family: Arial, sans-serif; color: #111827;">

    <div style="padding: 40px 20px;">

        <div style="
            max-width: 560px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 32px;
        ">

            <h2 style="margin-top: 0; margin-bottom: 16px;">
                Selamat datang di Kasir App
            </h2>

            <p>
                Halo <strong>{{ $user->name }}</strong>,
            </p>

            <p>
                Akun Owner untuk bisnis kamu telah dibuat oleh administrator.
                Silakan buat password untuk menyelesaikan pengaturan akun.
            </p>

            <p style="margin: 28px 0;">
                <a
                    href="{{ route('password.setup', $token) }}"
                    style="
                        display: inline-block;
                        padding: 12px 20px;
                        background-color: #111827;
                        color: #ffffff;
                        text-decoration: none;
                        border-radius: 8px;
                        font-weight: 600;
                    "
                >
                    Buat Password
                </a>
            </p>

            <p style="font-size: 14px; color: #6b7280;">
                Link setup password ini berlaku selama
                <strong>48 jam</strong>.
            </p>

            <p style="font-size: 14px; color: #6b7280;">
                Setelah password dibuat, akses bisnis akan menunggu
                aktivasi dari administrator.
            </p>

            <p style="font-size: 14px; color: #6b7280;">
                Jika kamu tidak merasa menerima invitation ini,
                silakan abaikan email ini.
            </p>

            <p style="margin-bottom: 0;">
                Terima kasih.
            </p>

        </div>

    </div>

</body>
</html>