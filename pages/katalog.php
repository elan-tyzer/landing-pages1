
<?php
require_once __DIR__ . '/../config/koneksi.php';
header("Location: ../katalog.php");
exit;
$produk = [
    [
        "id" => 1,
        "nama" => "Beras Premium 5 Kg",
        "kategori" => "Rumah Tangga",
        "harga" => 75000,
        "penjual" => "Toko Berkah",
        "gambar" => "beras.jpg",
        "label" => "Terlaris"
    ],
    [
        "id" => 2,
        "nama" => "Keripik Singkong Original",
        "kategori" => "Makanan UMKM",
        "harga" => 15000,
        "penjual" => "Dapur Bu Siti",
        "gambar" => "keripik.jpg",
        "label" => "Produk Lokal"
    ],
    [
        "id" => 3,
        "nama" => "Keranjang Anyaman Bambu",
        "kategori" => "Kerajinan",
        "harga" => 35000,
        "penjual" => "Karya Desa",
        "gambar" => "keranjang.jpg",
        "label" => "Handmade"
    ],
    [
        "id" => 4,
        "nama" => "Mainan Tradisional Kayu",
        "kategori" => "Mainan",
        "harga" => 25000,
        "penjual" => "Kreasi Rakyat",
        "gambar" => "mainan.jpg",
        "label" => "Produk Lokal"
    ],
    [
        "id" => 5,
        "nama" => "Kue Tradisional",
        "kategori" => "Makanan UMKM",
        "harga" => 20000,
        "penjual" => "Dapur Nusantara",
        "gambar" => "kue.jpg",
        "label" => "Favorit"
    ],
    [
        "id" => 6,
        "nama" => "Lukisan Pemandangan",
        "kategori" => "Seni",
        "harga" => 150000,
        "penjual" => "Galeri Pak Andi",
        "gambar" => "lukisan.jpg",
        "label" => "Karya Seni"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Katalog Produk | Produk Rakyat</title>

    <link rel="stylesheet" href="../assets/css/index.css">
    <link rel="stylesheet" href="../assets/css/katalog.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">

    <a href="../index.php" class="logo">
        <span class="logo-icon">✿</span>
        <span>Produk<span class="logo-highlight">Rakyat.</span></span>
    </a>

    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
        ☰
    </button>

    <nav class="nav-menu" id="navMenu">
        <a href="../index.php">Beranda</a>
        <a href="katalog.php" class="active">Katalog</a>
        <a href="jasa.php">Jasa</a>
        <a href="tentang.php">Tentang Kami</a>
        <a href="kontak.php">Kontak</a>
    </nav>

    <div class="nav-action">
        <a href="../auth/login.php" class="login-btn">Masuk</a>
        <a href="../auth/register.php" class="register-btn">
            Mulai Bergabung
        </a>
    </div>

</header>


<!-- JUDUL KATALOG -->
<section class="catalog-hero">

    <span class="catalog-label">PASAR KARYA MASYARAKAT</span>

    <h1>Temukan Apa yang <span>Anda Butuhkan.</span></h1>

    <p>
        Dari kebutuhan sehari-hari hingga karya kreatif masyarakat.
        Semua ada di satu tempat.
    </p>

</section>


<!-- KONTEN KATALOG -->
<main class="catalog-container">

    <!-- PENCARIAN -->
    <div class="search-wrapper">

        <span>⌕</span>

        <input
            type="text"
            id="searchInput"
            placeholder="Cari produk yang kamu butuhkan..."
        >

        <button type="button" id="searchButton">
            Cari Produk
        </button>

    </div>


    <!-- KATEGORI -->
    <section class="category-section">

        <div class="section-heading">
            <div>
                <span class="small-label">PILIHAN KATEGORI</span>
                <h2>Jelajahi Kategori</h2>
            </div>
        </div>

        <div class="category-list">

            <button class="category-btn active" data-category="all">
                Semua
            </button>

            <button class="category-btn" data-category="Rumah Tangga">
                Rumah Tangga
            </button>

            <button class="category-btn" data-category="Makanan UMKM">
                Makanan UMKM
            </button>

            <button class="category-btn" data-category="Mainan">
                Mainan Tradisional
            </button>

            <button class="category-btn" data-category="Kerajinan">
                Kerajinan
            </button>

            <button class="category-btn" data-category="Seni">
                Seni & Lukisan
            </button>
             <button class="category-btn" data-category="Seni">
                Jasa
            </button>

        </div>

    </section>


    <!-- DAFTAR PRODUK -->
    <section class="products-section">

        <div class="products-heading">

            <div>
                <span class="small-label">PRODUK PILIHAN</span>
                <h2>Produk Masyarakat</h2>
            </div>

            <span id="productCount">
                <?= count($produk) ?> Produk ditemukan
            </span>

        </div>


        <div class="product-grid" id="productGrid">

            <?php foreach ($produk as $item): ?>

                <article
                    class="product-card"
                    data-name="<?= htmlspecialchars(strtolower($item['nama'])) ?>"
                    data-category="<?= htmlspecialchars($item['kategori']) ?>"
                >

                    <a
                        href="detail-produk.php?id=<?= $item['id'] ?>"
                        class="product-image"
                    >

                        <img
                            src="../assets/images/products/<?= htmlspecialchars($item['gambar']) ?>"
                            alt="<?= htmlspecialchars($item['nama']) ?>"
                            loading="lazy"
                        >

                        <span class="product-label">
                            <?= htmlspecialchars($item['label']) ?>
                        </span>

                    </a>


                    <div class="product-info">

                        <span class="product-category">
                            <?= htmlspecialchars($item['kategori']) ?>
                        </span>

                        <h3>
                            <?= htmlspecialchars($item['nama']) ?>
                        </h3>

                        <p class="seller-name">
                            Oleh <?= htmlspecialchars($item['penjual']) ?>
                        </p>

                        <div class="product-bottom">

                            <strong>
                                Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                            </strong>

                            <a href="detail-produk.php?id=<?= $item['id'] ?>"
                               class="detail-btn">
                                →
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <p class="empty-message" id="emptyMessage">
            Produk tidak ditemukan. Coba kata kunci lainnya.
        </p>

    </section>

</main>


<!-- AJAKAN BERGABUNG -->
<section class="seller-banner">

    <div>
        <span class="small-label">BERSAMA MEMBANGUN EKONOMI</span>

        <h2>Punya Produk atau Karya Sendiri?</h2>

        <p>
            Jadikan kreativitas dan usahamu dikenal lebih banyak orang.
            Bergabunglah menjadi bagian dari Produk Rakyat.
        </p>
    </div>

    <a href="../auth/register.php">
        Mulai Menjual →
    </a>

</section>


<!-- FOOTER -->
<footer class="catalog-footer">
    <p>© <?= date('Y') ?> Produk Rakyat. Dari Rakyat, Untuk Rakyat.</p>
</footer>


<script src="../assets/js/index.js"></script>
<script src="../assets/js/katalog.js"></script>

</body>
</html>
