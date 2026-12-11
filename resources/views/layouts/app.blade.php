<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Luminix Motion — jasa dokumentasi, fotografi, videografi, dan produksi film pendek.">
    <title>@yield('title', 'Luminix Motion — Cerita yang Layak Diingat')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="Luminix Motion beranda">
            <span class="brand-mark">L.</span>
            <span>Luminix <span class="brand-light">STUDIO</span></span>
        </a>
        <button class="menu-toggle" aria-label="Buka menu" aria-expanded="false">☰</button>
        <nav class="nav-links">
            <a href="#layanan">Layanan</a>
            <a href="#portofolio">Portofolio</a>
            <a href="#tentang">Tentang</a>
            <a class="nav-cta" href="#kontak">Diskusikan Proyek <span>↗</span></a>
        </nav>
    </header>

    <main>@yield('content')</main>

    <footer class="footer">
        <div class="footer-top">
            <a class="brand footer-brand" href="{{ route('home') }}"><span class="brand-mark">K.</span><span>Luminix <span class="brand-light">STUDIO</span></span></a>
            <p>Mengabadikan momen, merangkai cerita.</p>
            <a class="back-top" href="#top">Kembali ke atas ↑</a>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} Luminix Motion. Seluruh hak cipta dilindungi.</span>
            <span>Foto. Film. Cerita.</span>
        </div>
    </footer>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
