
<?php require_once __DIR__ . '/config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Produk Rakyat | Dari Rakyat, Untuk Rakyat</title>

    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>

    <div class="page-loader" id="pageLoader" role="status" aria-live="polite" aria-label="Memuat Produk Rakyat">
        <div class="loader-brand">
            <span class="logo-icon">✿</span>
            <span>Produk<span class="logo-highlight">Rakyat.</span></span>
        </div>
        <p>Menghubungkan Karya, Membuka Peluang</p>
        <span class="loader-indicator" aria-hidden="true"></span>
    </div>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="index.php" class="logo">
            <span class="logo-icon">✿</span>
            <span>Produk<span class="logo-highlight">Rakyat.</span></span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="navMenu">
            ☰
        </button>

        <nav class="nav-menu" id="navMenu">
            <a href="index.php" class="active">Beranda</a>
            <a href="katalog.php">Katalog</a>
            <a href="jasa.php">Jasa</a>
            <a href="tentang.php">Tentang Kami</a>
            <a href="kontak.php">Kontak</a>
        </nav>

        <div class="nav-action">
            <a href="auth/login.php" class="login-btn">Masuk</a>
            <a href="auth/register.php" class="register-btn">Mulai Bergabung</a>
        </div>
    </header>


    <!-- HERO SECTION -->
    <main>

        <section class="hero">

            <div class="hero-overlay"></div>
            <span class="hero-decoration hero-decoration-one" aria-hidden="true"></span>
            <span class="hero-decoration hero-decoration-two" aria-hidden="true"></span>

            <div class="hero-content">

                <span class="hero-label" data-reveal="fade-up">
                    ✦ MENDUKUNG USAHA LOKAL INDONESIA
                </span>

                <h1 data-reveal="fade-up">
                    Dari Tangan Rakyat,
                    <span>Untuk Kehidupan Rakyat.</span>
                </h1>

                <p data-reveal="fade-up">
                    Temukan berbagai kebutuhan, makanan lokal,
                    kerajinan tangan, karya seni, hingga jasa
                    dari masyarakat yang penuh kreativitas.
                </p>

                <div class="hero-buttons" data-reveal="fade-up">
                    <a href="katalog.php" class="btn-primary">
                        Jelajahi Produk <span>→</span>
                    </a>

                    <a href="auth/register.php" class="btn-secondary">
                        Bergabung Sebagai Penjual
                    </a>
                </div>

                <div class="hero-note" data-reveal="fade-up">
                    <span>✓</span>
                    Mendukung produk dan karya masyarakat lokal
                </div>

            </div>

            <div class="hero-bottom">
                <span data-reveal="fade-right">PRODUK RAKYAT — DARI RAKYAT, UNTUK RAKYAT</span>
                <span data-reveal="fade-left">01 / BERDAYA BERSAMA</span>
            </div>

        </section>

    </main>


    <script src="assets/js/index.js" defer></script>

</body>
</html>
