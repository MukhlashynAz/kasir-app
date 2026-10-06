<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Invitation Akun</title>


</head>

<body style="margin: 0; padding: 0; background-color: #f0fdf4; font-family: Arial, Helvetica, sans-serif; color: #111827;">

<div style="padding: 40px 20px;">

    <div style="
        max-width: 560px;
        margin: 0 auto;
        background-color: #ffffff;
        border: 1px solid #d1fae5;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.08);
    ">

        {{-- HEADER --}}
        <div style="
            background-color: #059669;
            padding: 28px 32px;
            text-align: center;
        ">

            <div style="
                display: inline-block;
                width: 48px;
                height: 48px;
                line-height: 48px;
                background-color: #ffffff;
                color: #059669;
                border-radius: 14px;
                font-size: 24px;
                font-weight: bold;
                margin-bottom: 12px;
            ">
                $
            </div>

            <h1 style="
                margin: 0;
                color: #ffffff;
                font-size: 24px;
                font-weight: 700;
            ">
                KasirApp
            </h1>

            <p style="
                margin: 8px 0 0;
                color: #d1fae5;
                font-size: 14px;
            ">
                Kelola Bisnis. Lebih Mudah.
            </p>

        </div>

        {{-- CONTENT --}}
        <div style="padding: 32px;">

            <h2 style="
                margin: 0 0 20px;
                color: #111827;
                font-size: 22px;
                font-weight: 700;
            ">
                Selamat datang di KasirApp 👋
            </h2>

            <p style="margin: 0 0 16px; line-height: 1.7;">
                Halo <strong>{{ $user->name }}</strong>,
            </p>

            <p style="margin: 0 0 20px; line-height: 1.7; color: #374151;">
                Akun Owner untuk bisnis kamu telah dibuat oleh administrator.
                Silakan buat password untuk menyelesaikan pengaturan akun.
            </p>

            {{-- BUSINESS INFO --}}
            <div style="
                margin: 24px 0;
                padding: 16px;
                background-color: #ecfdf5;
                border: 1px solid #a7f3d0;
                border-radius: 12px;
            ">
                <p style="
                    margin: 0;
                    color: #047857;
                    font-size: 14px;
                    line-height: 1.6;
                ">
                    <strong>Akun Owner</strong><br>
                    Kamu akan mendapatkan akses untuk mengelola bisnis
                    setelah akun diaktifkan oleh administrator.
                </p>
            </div>

            {{-- BUTTON --}}
            <div style="
                margin: 28px 0;
                text-align: center;
            ">
                <a
                    href="{{ route('password.setup', $token) }}"
                    style="
                        display: inline-block;
                        padding: 14px 24px;
                        background-color: #059669;
                        color: #ffffff;
                        text-decoration: none;
                        border-radius: 10px;
                        font-weight: 700;
                        font-size: 15px;
                    "
                >
                    Buat Password
                </a>
            </div>

            {{-- NOTICE --}}
            <div style="
                padding: 16px;
                background-color: #f9fafb;
                border-radius: 12px;
                border: 1px solid #e5e7eb;
            ">

                <p style="
                    margin: 0 0 10px;
                    font-size: 14px;
                    color: #4b5563;
                    line-height: 1.6;
                ">
                    🔐 Link setup password ini berlaku selama
                    <strong>48 jam</strong>.
                </p>

                <p style="
                    margin: 0;
                    font-size: 14px;
                    color: #4b5563;
                    line-height: 1.6;
                ">
                    Setelah password dibuat, akses bisnis akan menunggu
                    aktivasi dari administrator.
                </p>

            </div>

            <p style="
                margin: 24px 0 0;
                font-size: 14px;
                color: #6b7280;
                line-height: 1.6;
            ">
                Jika kamu tidak merasa menerima invitation ini,
                silakan abaikan email ini.
            </p>

            <p style="
                margin: 24px 0 0;
                color: #374151;
                line-height: 1.6;
            ">
                Terima kasih,<br>
                <strong>Tim KasirApp</strong>
            </p>

        </div>

        {{-- FOOTER --}}
        <div style="
            padding: 18px 32px;
            background-color: #f9fafb;
            border-top: 1px solid #e5e7eb;
            text-align: center;
        ">
            <p style="
                margin: 0;
                font-size: 12px;
                color: #9ca3af;
            ">
                Email ini dikirim secara otomatis oleh KasirApp.
            </p>
        </div>

    </div>

</div>
</body>
</html>
