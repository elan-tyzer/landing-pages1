
<?php
require_once __DIR__ . '/../config/koneksi.php';

/* DATA PRODUK SEMENTARA */
$produk = [
    1 => [
        "nama" => "Beras Premium 5 Kg",
        "kategori" => "Kebutuhan Rumah Tangga",
        "harga" => 75000,
        "stok" => 25,
        "penjual" => "Toko Berkah",
        "lokasi" => "Pasar Desa",
        "gambar" => "beras.jpg",
        "deskripsi" => "Beras pilihan berkualitas baik untuk kebutuhan sehari-hari keluarga. Diproses dan dikemas dengan baik.",
        "whatsapp" => ""
    ],
    2 => [
        "nama" => "Keripik Singkong Original",
        "kategori" => "Makanan UMKM",
        "harga" => 15000,
        "stok" => 40,
        "penjual" => "Dapur Bu Siti",
        "lokasi" => "Desa Sukamaju",
        "gambar" => "keripik.jpg",
        "deskripsi" => "Keripik singkong rumahan dengan rasa gurih dan renyah. Dibuat menggunakan bahan pilihan dan cocok untuk teman bersantai.",
        "whatsapp" => ""
    ],
    3 => [
        "nama" => "Keranjang Anyaman Bambu",
        "kategori" => "Kerajinan",
        "harga" => 35000,
        "stok" => 12,
        "penjual" => "Karya Desa",
        "lokasi" => "Desa Sukamaju",
        "gambar" => "keranjang.jpg",
        "deskripsi" => "Keranjang hasil kerajinan tangan dengan bahan bambu. Cocok digunakan sebagai tempat penyimpanan maupun hiasan rumah.",
        "whatsapp" => ""
    ],
    4 => [
        "nama" => "Mainan Tradisional Kayu",
        "kategori" => "Mainan",
        "harga" => 25000,
        "stok" => 15,
        "penjual" => "Kreasi Rakyat",
        "lokasi" => "Desa Mekar",
        "gambar" => "mainan.jpg",
        "deskripsi" => "Mainan berbahan kayu hasil karya pengrajin lokal. Mengangkat permainan tradisional dengan sentuhan kreatif.",
        "whatsapp" => ""
    ],
    5 => [
        "nama" => "Kue Tradisional",
        "kategori" => "Makanan UMKM",
        "harga" => 20000,
        "stok" => 20,
        "penjual" => "Dapur Nusantara",
        "lokasi" => "Pasar Desa",
        "gambar" => "kue.jpg",
        "deskripsi" => "Aneka kue tradisional yang dibuat oleh usaha rumahan masyarakat. Cocok untuk camilan dan acara keluarga.",
        "whatsapp" => ""
    ],
    6 => [
        "nama" => "Lukisan Pemandangan",
        "kategori" => "Seni",
        "harga" => 150000,
        "stok" => 3,
        "penjual" => "Galeri Pak Andi",
        "lokasi" => "Desa Mekar",
        "gambar" => "lukisan.jpg",
        "deskripsi" => "Lukisan pemandangan hasil karya seni lokal yang dibuat dengan kreativitas dan ketelitian.",
        "whatsapp" => ""
    ]
];


/* AMBIL ID PRODUK */
$id = isset($_GET['id']) ? (int) $_GET['id'] : 1;

if (!isset($produk[$id])) {
    http_response_code(404);
    exit("Produk tidak ditemukan.");
}

$item = $produk[$id];


/* TOKEN KEAMANAN FORM */
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

$error = "";


/* PROSES TAMBAH KERANJANG */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {

        $error = "Permintaan tidak valid. Silakan muat ulang halaman.";

    } else {

        $jumlah = filter_var(
            $_POST['jumlah'] ?? 1,
            FILTER_VALIDATE_INT
        );

        if ($jumlah === false || $jumlah < 1) {

            $error = "Jumlah produk tidak valid.";

        } elseif ($jumlah > $item['stok']) {

            $error = "Jumlah melebihi stok yang tersedia.";

        } else {

            $_SESSION['keranjang'] ??= [];

            $jumlahLama = $_SESSION['keranjang'][$id] ?? 0;

            if (($jumlahLama + $jumlah) > $item['stok']) {

                $error = "Jumlah di keranjang melebihi stok.";

            } else {

                $_SESSION['keranjang'][$id] =
                    $jumlahLama + $jumlah;

                header("Location: detail-produk.php?id=$id&added=1");
                exit;
            }
        }
    }
}


/* FORMAT RUPIAH */
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($item['nama']) ?> | Produk Rakyat</title>

    <link rel="stylesheet" href="../assets/css/index.css">
    <link rel="stylesheet" href="../assets/css/detail-produk.css">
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


<!-- BREADCRUMB -->
<div class="breadcrumb">
    <a href="../index.php">Beranda</a>
    <span>/</span>
    <a href="katalog.php">Katalog</a>
    <span>/</span>
    <span><?= e($item['nama']) ?></span>
</div>


<!-- DETAIL PRODUK -->
<main class="detail-container">

    <div class="detail-layout">

        <!-- FOTO PRODUK -->
        <section class="detail-gallery">

            <div class="main-image">
                <img
                    src="../assets/images/products/<?= e($item['gambar']) ?>"
                    alt="<?= e($item['nama']) ?>"
                >
            </div>

            <div class="image-caption">
                Produk pilihan dari masyarakat lokal
            </div>

        </section>


        <!-- INFORMASI PRODUK -->
        <section class="detail-information">

            <span class="detail-category">
                <?= e($item['kategori']) ?>
            </span>

            <h1><?= e($item['nama']) ?></h1>

            <div class="seller-rating">
                <span>★</span>
                Produk masyarakat lokal
            </div>

            <div class="detail-price">
                <?= rupiah($item['harga']) ?>
            </div>

            <div class="product-availability">

                <div>
                    <span>Stok tersedia</span>
                    <strong><?= $item['stok'] ?> unit</strong>
                </div>

                <div>
                    <span>Penjual</span>
                    <strong><?= e($item['penjual']) ?></strong>
                </div>

                <div>
                    <span>Lokasi</span>
                    <strong><?= e($item['lokasi']) ?></strong>
                </div>

            </div>


            <?php if (isset($_GET['added'])): ?>

                <div class="success-message">
                    ✓ Produk berhasil ditambahkan ke keranjang!
                </div>

            <?php endif; ?>


            <?php if ($error): ?>

                <div class="error-message">
                    <?= e($error) ?>
                </div>

            <?php endif; ?>


            <!-- FORM KERANJANG -->
            <form method="POST" class="purchase-form">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token']) ?>"
                >

                <label for="jumlah">Jumlah produk</label>

                <div class="quantity-control">

                    <button type="button" id="minusBtn">−</button>

                    <input
                        type="number"
                        id="jumlah"
                        name="jumlah"
                        value="1"
                        min="1"
                        max="<?= $item['stok'] ?>"
                    >

                    <button type="button" id="plusBtn">+</button>

                </div>

                <div class="purchase-buttons">

                    <button type="submit" class="cart-button">
                        + Masukkan Keranjang
                    </button>

                    <a href="katalog.php" class="back-button">
                        Kembali ke Katalog
                    </a>

                </div>

            </form>

            <div class="product-guarantee">
                <span>✓</span>
                Mendukung produk dan usaha masyarakat lokal
            </div>

        </section>

    </div>


    <!-- DESKRIPSI -->
    <section class="description-section">

        <h2>Deskripsi Produk</h2>

        <p><?= e($item['deskripsi']) ?></p>

    </section>


    <!-- INFORMASI PENJUAL -->
    <section class="seller-section" id="seller-info">

        <div class="seller-icon">
            <span>✿</span>
        </div>

        <div class="seller-information">

            <span>DIJUAL OLEH</span>

            <h3><?= e($item['penjual']) ?></h3>

            <p><?= e($item['lokasi']) ?></p>

        </div>

        <?php if (!empty($item['whatsapp'])): ?>

            <a
                href="https://wa.me/<?= e($item['whatsapp']) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="contact-seller"
            >
                Hubungi Penjual
            </a>

        <?php else: ?>

            <span class="contact-unavailable">
                Kontak belum tersedia
            </span>

        <?php endif; ?>

    </section>

</main>


<!-- FOOTER -->
<footer class="detail-footer">
    <p>© <?= date('Y') ?> Produk Rakyat. Dari Rakyat, Untuk Rakyat.</p>
</footer>


<script src="../assets/js/index.js"></script>
<script src="../assets/js/detail-produk.js"></script>

</body>
</html>
