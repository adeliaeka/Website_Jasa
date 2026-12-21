<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'JasaKita')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #12102b;
            color: white;
        }

        nav {
            background: #1c1840;
            padding: 18px 30px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            border-bottom: 1px solid #30265c;
        }

        nav .logo {
            color: #c4a5ff;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
            margin-right: auto;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #c4a5ff;
        }

        main {
            min-height: 75vh;
            padding: 20px;
        }

        footer {
            background: #1c1840;
            color: #c5bddb;
            text-align: center;
            padding: 18px;
        }

        @media (max-width: 600px) {
            nav {
                gap: 14px;
                padding: 15px;
            }

            nav .logo {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <nav>
        <a href="/" class="logo">JasaKita</a>

        <a href="/">Beranda</a>
        <a href="/layanan">Layanan</a>
        <a href="/tentang">Tentang</a>
        <a href="/kontak">Kontak</a>
        <a href="/konsultasi">Konsultasi</a>
        <a href="/pesan-jasa">Pesan Jasa</a>
        <a href="/admin/pengelolaan-pesanan">Admin Pesanan</a>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2026 JasaKita. Semua Hak Dilindungi.</p>
    </footer>

</body>
</html>
