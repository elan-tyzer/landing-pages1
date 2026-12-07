<?php
require_once __DIR__ . '/config/koneksi.php';
$_SESSION['kontak_token'] ??= bin2hex(random_bytes(32));

$success = '';
$error = '';
$nama = '';
$email = '';
$subjek = '';
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subjek = trim($_POST['subjek'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if (!hash_equals($_SESSION['kontak_token'], $token)) {
        $error = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } elseif ($nama === '' || $email === '' || $subjek === '' || $pesan === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format alamat email tidak valid.';
    } elseif (strlen($pesan) < 10) {
        $error = 'Pesan minimal harus berisi 10 karakter.';
    } else {
        $success = 'Pesan Anda berhasil dikirim. Tim Produk Rakyat akan segera menghubungi Anda.';
        $_SESSION['kontak_token'] = bin2hex(random_bytes(32));
        $nama = '';
        $email = '';
        $subjek = '';
        $pesan = '';
    }
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak | Produk Rakyat</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/katalog.css">
    <link rel="stylesheet" href="assets/css/kontak.css">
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
            <a href="tentang.php">Tentang Kami</a>
            <a href="kontak.php" class="active">Kontak</a>
        </nav>

        <div class="nav-action">
            <a href="auth/login.php" class="login-btn">Masuk</a>
            <a href="auth/register.php" class="register-btn">Mulai Bergabung</a>
        </div>
    </header>

    <main>
        <section class="contact-hero">
            <span class="catalog-label">HUBUNGI PRODUK RAKYAT</span>
            <h1>Ada Pertanyaan?<br><span>Kami Siap Membantu.</span></h1>
            <p>
                Sampaikan pertanyaan, saran, atau kebutuhan Anda kepada tim kami.
                Kami akan dengan senang hati membantu.
            </p>
        </section>

        <section class="contact-container">
            <div class="contact-layout">
                <aside class="contact-info">
                    <span class="small-label">INFORMASI KONTAK</span>
                    <h2>Terhubung dengan Kami</h2>
                    <p class="contact-intro">
                        Hubungi kami melalui informasi berikut atau kirim pesan langsung
                        melalui formulir yang tersedia.
                    </p>

                    <div class="contact-list">
                        <article class="contact-item">
                            <span class="contact-icon">⌖</span>
                            <div>
                                <strong>Alamat</strong>
                                <p>Jl. Raya Desa, Indonesia</p>
                            </div>
                        </article>
                        <article class="contact-item">
                            <span class="contact-icon">@</span>
                            <div>
                                <strong>Email</strong>
                                <p>halo@produkrakyat.id</p>
                            </div>
                        </article>
                        <article class="contact-item">
                            <span class="contact-icon">☎</span>
                            <div>
                                <strong>WhatsApp</strong>
                                <p>+62 812 3456 7890</p>
                            </div>
                        </article>
                        <article class="contact-item">
                            <span class="contact-icon">◷</span>
                            <div>
                                <strong>Jam Layanan</strong>
                                <p>Senin - Sabtu, 08.00 - 17.00 WIB</p>
                            </div>
                        </article>
                    </div>
                </aside>

                <section class="contact-form-card">
                    <span class="small-label">KIRIM PESAN</span>
                    <h2>Formulir Kontak</h2>

                    <?php if ($success): ?>
                        <div class="form-alert success"><?= e($success) ?></div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="form-alert error"><?= e($error) ?></div>
                    <?php endif; ?>

                    <form method="post" action="kontak.php" class="contact-form">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['kontak_token']) ?>">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Alamat Email</label>
                                <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="nama@email.com" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="subjek">Subjek</label>
                            <select id="subjek" name="subjek" required>
                                <option value="">Pilih subjek pesan</option>
                                <option value="Informasi Produk" <?= $subjek === 'Informasi Produk' ? 'selected' : '' ?>>Informasi Produk</option>
                                <option value="Informasi Jasa" <?= $subjek === 'Informasi Jasa' ? 'selected' : '' ?>>Informasi Jasa</option>
                                <option value="Pendaftaran Penjual" <?= $subjek === 'Pendaftaran Penjual' ? 'selected' : '' ?>>Pendaftaran Penjual</option>
                                <option value="Kerja Sama" <?= $subjek === 'Kerja Sama' ? 'selected' : '' ?>>Kerja Sama</option>
                                <option value="Lainnya" <?= $subjek === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="pesan">Pesan</label>
                            <textarea id="pesan" name="pesan" rows="6" placeholder="Tuliskan pesan atau pertanyaan Anda..." required><?= e($pesan) ?></textarea>
                        </div>

                        <button type="submit" class="contact-submit">Kirim Pesan <span>→</span></button>
                    </form>
                </section>
            </div>
        </section>
    </main>

    <footer class="catalog-footer">
        <p>© <?= date('Y') ?> Produk Rakyat. Dari Rakyat, Untuk Rakyat.</p>
    </footer>

    <script src="assets/js/index.js"></script>
</body>
</html>