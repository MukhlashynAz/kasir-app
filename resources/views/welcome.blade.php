<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kasir App</title>
</head>

<body>

    <div style="max-width: 800px; margin: 100px auto; text-align: center;">

        <h1>Kasir App</h1>

        <p>
            Sistem kasir untuk membantu UMKM mengelola bisnis
            dan transaksi dengan lebih mudah.
        </p>

        <a
            href="{{ route('login') }}"
            style="
                display: inline-block;
                margin-top: 20px;
                padding: 12px 24px;
                background: #111827;
                color: white;
                text-decoration: none;
                border-radius: 6px;
            "
        >
            Login
        </a>

    </div>

</body>
</html>