<?php
require_once __DIR__ . '/config/koneksi.php';

$jasa = [
    [
        "nama" => "Jasa Jahit Pakaian",
        "kategori" => "Kerajinan",
        "lokasi" => "Desa Sukamaju",
        "penyedia" => "Bu Siti",
        "harga" => "Mulai Rp 25.000",
        "ikon" => "✂",
        "label" => "Populer"
    ],
    [
        "nama" => "Pembersihan Rumah",
        "kategori" => "Rumah Tangga",
        "lokasi" => "Kota",
        "penyedia" => "Tim Rapi",
        "harga" => "Mulai Rp 50.000",
        "ikon" => "⌂",
        "label" => "Terpercaya"
    ],
    [
        "nama" => "Jasa Reparasi Elektronik",
        "kategori" => "Teknisi",
        "lokasi" => "Pasar Desa",
        "penyedia" => "Bengkel Pak Usman",
        "harga" => "Mulai Rp 30.000",
        "ikon" => "⚡",
        "label" => "Cepat"
    ],
    [
        "nama" => "Fotografi Acara",
        "kategori" => "Kreatif",
        "lokasi" => "Desa Mekar",
        "penyedia" => "Studio Rakyat",
        "harga" => "Mulai Rp 150.000",
        "ikon" => "◉",
        "label" => "Profesional"
    ],
    [
        "nama" => "Les Privat",
        "kategori" => "Pendidikan",
        "lokasi" => "Kota",
        "penyedia" => "Kelas Nusantara",
        "harga" => "Mulai Rp 40.000",
        "ikon" => "Aa",
        "label" => "Berpengalaman"
    ],
    [
        "nama" => "Catering Acara",
        "kategori" => "Kuliner",
        "lokasi" => "Desa Sukamaju",
        "penyedia" => "Dapur Bu Siti",
        "harga" => "Mulai Rp 20.000",
        "ikon" => "🍽",
        "label" => "Masakan Lokal"
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jasa Lokal | Produk Rakyat</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/katalog.css">
    <link rel="stylesheet" href="assets/css/jasa.css">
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
            <a href="jasa.php" class="active">Jasa</a>
            <a href="tentang.php">Tentang Kami</a>
            <a href="kontak.php">Kontak</a>
        </nav>

        <div class="nav-action">
            <a href="auth/login.php" class="login-btn">Masuk</a>
            <a href="auth/register.php" class="register-btn">Mulai Bergabung</a>
        </div>
    </header>

    <section class="catalog-hero">
        <span class="catalog-label">LAYANAN MASYARAKAT LOKAL</span>
        <h1>Temukan Jasa <span>yang Anda Butuhkan.</span></h1>
        <p>Dukung tenaga kerja lokal dan temukan penyedia jasa terpercaya di sekitar Anda.</p>
    </section>

    <main class="catalog-container">
        <div class="search-wrapper">
            <span>⌕</span>
            <input type="text" id="searchInput" placeholder="Cari nama atau jenis jasa...">
            <button type="button" id="searchButton">Cari Jasa</button>
        </div>

        <section class="category-section">
            <div class="section-heading">
                <div>
                    <span class="small-label">PILIHAN KATEGORI</span>
                    <h2>Jelajahi Jasa</h2>
                </div>
            </div>
            <div class="category-list">
                <button class="category-btn active" data-category="all">Semua</button>
                <button class="category-btn" data-category="Rumah Tangga">Rumah Tangga</button>
                <button class="category-btn" data-category="Kerajinan">Kerajinan</button>
                <button class="category-btn" data-category="Teknisi">Teknisi</button>
                <button class="category-btn" data-category="Kreatif">Kreatif</button>
                <button class="category-btn" data-category="Pendidikan">Pendidikan</button>
                <button class="category-btn" data-category="Kuliner">Kuliner</button>
            </div>
        </section>

        <section class="products-section">
            <div class="products-heading">
                <div>
                    <span class="small-label">JASA REKOMENDASI</span>
                    <h2>Penyedia Jasa Lokal</h2>
                </div>
                <span id="serviceCount"><?= count($jasa) ?> Jasa ditemukan</span>
            </div>

            <div class="service-grid" id="serviceGrid">
                <?php foreach ($jasa as $item): ?>
                    <article class="service-card"
                        data-name="<?= htmlspecialchars(strtolower($item['nama'] . ' ' . $item['kategori'] . ' ' . $item['penyedia'])) ?>"
                        data-category="<?= htmlspecialchars($item['kategori']) ?>">
                        <div class="service-icon"><?= htmlspecialchars($item['ikon']) ?></div>
                        <div class="service-info">
                            <div class="service-top">
                                <span class="product-category"><?= htmlspecialchars($item['kategori']) ?></span>
                                <span class="product-label"><?= htmlspecialchars($item['label']) ?></span>
                            </div>
                            <h3><?= htmlspecialchars($item['nama']) ?></h3>
                            <p class="seller-name">Penyedia: <?= htmlspecialchars($item['penyedia']) ?></p>
                            <p class="service-location">⌖ <?= htmlspecialchars($item['lokasi']) ?></p>
                            <div class="product-bottom">
                                <strong><?= htmlspecialchars($item['harga']) ?></strong>
                                <a href="kontak.php" class="detail-btn" aria-label="Hubungi penyedia">→</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="empty-message" id="emptyMessage">Jasa yang dicari tidak ditemukan.</p>
        </section>
    </main>

    <section class="seller-banner">
        <div>
            <span class="small-label" style="color:#d7b982">UNTUK PENYEDIA JASA</span>
            <h2>Jadikan Keterampilan Anda Peluang.</h2>
            <p>Daftarkan layanan dan jangkau lebih banyak pelanggan lokal.</p>
        </div>
        <a href="auth/register.php" class="btn-primary">Daftar sebagai Penyedia</a>
    </section>

    <script src="assets/js/index.js"></script>
    <script>
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');
        const categoryButtons = document.querySelectorAll('.category-btn');
        const cards = document.querySelectorAll('.service-card');
        const countLabel = document.getElementById('serviceCount');
        const emptyMessage = document.getElementById('emptyMessage');
        let activeCategory = 'all';

        function filterServices() {
            const query = searchInput.value.trim().toLowerCase();
            let count = 0;

            cards.forEach(card => {
                const matchesSearch = card.dataset.name.includes(query);
                const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
                const visible = matchesSearch && matchesCategory;
                card.style.display = visible ? '' : 'none';
                if (visible) count++;
            });

            countLabel.textContent = count + ' Jasa ditemukan';
            emptyMessage.style.display = count === 0 ? 'block' : 'none';
        }

        searchInput.addEventListener('input', filterServices);
        searchButton.addEventListener('click', filterServices);

        categoryButtons.forEach(button => {
            button.addEventListener('click', () => {
                categoryButtons.forEach(item => item.classList.remove('active'));
                button.classList.add('active');
                activeCategory = button.dataset.category;
                filterServices();
            });
        });
    </script>
</body>
</html>