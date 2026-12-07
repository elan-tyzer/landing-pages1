<?php
require_once __DIR__ . '/config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami | Produk Rakyat</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/katalog.css">
    <link rel="stylesheet" href="assets/css/tentang.css">
</head>
<body>
    <header class="navbar">
        <a href="index.php" class="logo">
            <span class="logo-icon">✿</span>
            <span>Produk<span class="logo-highlight">Rakyat.</span></span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>

        <nav class="nav-menu" id="navMenu">
            <a href="index.php">Beranda</a>
            <a href="katalog.php">Katalog</a>
            <a href="jasa.php">Jasa</a>
            <a href="tentang.php" class="active">Tentang Kami</a>
            <a href="kontak.php">Kontak</a>
        </nav>

        <div class="nav-action">
            <a href="auth/login.php" class="login-btn">Masuk</a>
            <a href="auth/register.php" class="register-btn">Mulai Bergabung</a>
        </div>
    </header>

    <main>
        <section class="about-hero">
            <div class="about-hero-content">
                <span class="catalog-label">TENTANG PRODUK RAKYAT</span>
                <h1>Dari Tangan Rakyat,<br><span>Untuk Kehidupan Rakyat.</span></h1>
                <p>
                    Produk Rakyat adalah wadah digital yang hadir untuk mempertemukan
                    pelaku UMKM, pengrajin, penyedia jasa, dan masyarakat yang membutuhkan
                    produk serta layanan lokal.
                </p>
            </div>
            <div class="about-hero-mark" aria-hidden="true">✿</div>
        </section>

        <section class="about-section">
            <div class="about-layout">
                <div class="about-heading">
                    <span class="small-label">TUJUAN KAMI</span>
                    <h2>Mendorong Ekonomi Lokal Menjadi Lebih Kuat</h2>
                </div>
                <div class="about-copy">
                    <p>
                        Kami percaya bahwa setiap usaha kecil memiliki potensi besar.
                        Melalui teknologi yang mudah digunakan, kami membantu pelaku usaha
                        memperluas jangkauan pelanggan tanpa meninggalkan nilai kebersamaan
                        dan kearifan lokal.
                    </p>
                    <p>
                        Produk Rakyat dibangun untuk menjadi tempat yang aman, sederhana,
                        dan terpercaya bagi masyarakat dalam menemukan kebutuhan sehari-hari,
                        karya kreatif, serta jasa dari penyedia di sekitar mereka.
                    </p>
                </div>
            </div>

            <div class="value-grid">
                <article class="value-card">
                    <span class="value-number">01</span>
                    <h3>Memperkuat UMKM</h3>
                    <p>Membuka kesempatan usaha lokal untuk dikenal dan tumbuh dengan lebih luas.</p>
                </article>
                <article class="value-card">
                    <span class="value-number">02</span>
                    <h3>Memudahkan Akses</h3>
                    <p>Menghubungkan pembeli dan penyedia produk atau jasa dalam satu platform.</p>
                </article>
                <article class="value-card">
                    <span class="value-number">03</span>
                    <h3>Lestarikan Kreativitas</h3>
                    <p>Mendukung hasil karya tradisional dan inovasi masyarakat agar terus berkembang.</p>
                </article>
            </div>
        </section>

        <section class="how-section">
            <div class="section-heading">
                <div>
                    <span class="small-label">CARA BERGABUNG</span>
                    <h2>Berkarya Bersama, Bertumbuh Bersama</h2>
                </div>
            </div>

            <div class="steps-grid">
                <article class="step-card">
                    <span class="step-icon">1</span>
                    <h3>Daftar Akun</h3>
                    <p>Buat akun sebagai pembeli atau penyedia produk dan jasa.</p>
                </article>
                <article class="step-card">
                    <span class="step-icon">2</span>
                    <h3>Tampilkan Karya</h3>
                    <p>Unggah produk atau layanan beserta deskripsi, harga, dan lokasi.</p>
                </article>
                <article class="step-card">
                    <span class="step-icon">3</span>
                    <h3>Temukan Peluang</h3>
                    <p>Jangkau pelanggan baru dan kembangkan usaha secara berkelanjutan.</p>
                </article>
            </div>
        </section>
    </main>

    <section class="seller-banner">
        <div>
            <span class="small-label">BERDAYA BERSAMA</span>
            <h2>Mari Memajukan Usaha Rakyat</h2>
            <p>Bergabunglah dan jadikan karya serta layanan Anda bermanfaat bagi lebih banyak masyarakat.</p>
        </div>
        <a href="auth/register.php">Mulai Bergabung →</a>
    </section>

    <footer class="catalog-footer">
        <p>© <?= date('Y') ?> Produk Rakyat. Dari Rakyat, Untuk Rakyat.</p>
    </footer>

    <script src="assets/js/index.js"></script>
</body>
</html>