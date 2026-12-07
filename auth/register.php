<?php
require_once __DIR__ . '/../config/koneksi.php';
$_SESSION['register_token'] ??= bin2hex(random_bytes(32));

$success = '';
$error = '';
$nama = '';
$username = '';
$email = '';
$telepon = '';
$role = '';
$jenisPenjual = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $readPost = static function (string $key): string {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    };

    $token = $readPost('csrf_token');
    $nama = $readPost('nama_lengkap');
    $username = $readPost('username');
    $email = $readPost('email');
    $telepon = $readPost('no_hp');
    $role = $readPost('role');
    $jenisPenjual = $readPost('jenis_penjual');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';
    $sessionToken = $_SESSION['register_token'] ?? '';

    if (!is_string($sessionToken) || !hash_equals($sessionToken, $token)) {
        $error = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } elseif ($nama === '' || $username === '' || $email === '' || $telepon === '' || $role === '' || !is_string($password) || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format alamat email tidak valid.';
    } elseif (strlen($nama) > 100 || strlen($username) > 50 || strlen($email) > 100 || strlen($telepon) > 20) {
        $error = 'Data yang dimasukkan melebihi batas panjang yang diizinkan.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal terdiri dari 8 karakter.';
    } elseif (!is_string($konfirmasi) || $password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sesuai.';
    } elseif (!in_array($role, ['pembeli', 'penjual'], true)) {
        $error = 'Jenis akun tidak valid.';
    } elseif ($role === 'penjual' && !in_array($jenisPenjual, ['barang', 'jasa', 'keduanya'], true)) {
        $error = 'Pilih jenis usaha penjual.';
    } else {
        if (!($pdo instanceof PDO)) {
            $error = 'Pendaftaran belum dapat diproses karena koneksi database belum tersedia.';
        } else {
            try {
                $duplicate = $pdo->prepare(
                    'SELECT id_user FROM users WHERE username = :username OR email = :email LIMIT 1'
                );
                $duplicate->execute([
                    'username' => $username,
                    'email' => $email,
                ]);

                if ($duplicate->fetch()) {
                    $error = 'Username atau email sudah terdaftar.';
                } else {
                    $insert = $pdo->prepare(
                        'INSERT INTO users
                            (nama_lengkap, username, email, password, no_hp, alamat, role, jenis_penjual, status_penjual)
                         VALUES
                            (:nama_lengkap, :username, :email, :password, :no_hp, NULL, :role, :jenis_penjual, :status_penjual)'
                    );
                    $isSeller = $role === 'penjual';
                    $insert->execute([
                        'nama_lengkap' => $nama,
                        'username' => $username,
                        'email' => $email,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'no_hp' => $telepon !== '' ? $telepon : null,
                        'role' => $role,
                        'jenis_penjual' => $isSeller ? $jenisPenjual : null,
                        'status_penjual' => $isSeller ? 'menunggu' : 'belum_mengajukan',
                    ]);

                    $_SESSION['register_token'] = bin2hex(random_bytes(32));
                    $_SESSION['flash_success'] = 'Pendaftaran berhasil. Silakan masuk ke akun Anda.';
                    header('Location: login.php');
                    exit;
                }
            } catch (PDOException $exception) {
                error_log('Pendaftaran gagal: ' . $exception->getMessage());
                $error = (string) $exception->getCode() === '23000'
                    ? 'Username atau email sudah terdaftar.'
                    : 'Pendaftaran gagal diproses. Silakan coba kembali.';
            }
        }
    }
}

function e_register($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Produk Rakyat</title>
    <link rel="stylesheet" href="../assets/css/index.css">
    <link rel="stylesheet" href="../assets/css/register.css">
</head>
<body class="register-page">
    <header class="navbar register-navbar">
        <a href="../index.php" class="logo">
            <span class="logo-icon">✿</span>
            <span>Produk<span class="logo-highlight">Rakyat.</span></span>
        </a>
        <a href="../index.php" class="register-back">← Kembali ke Beranda</a>
    </header>

    <main class="register-container">
        <section class="register-brand">
            <div class="register-brand-content">
                <span class="register-label">BERGABUNG DENGAN KAMI</span>
                <h1>Tumbuh Bersama<br><span>Ekonomi Rakyat.</span></h1>
                <p>
                    Buat akun untuk menemukan produk dan jasa lokal,
                    atau memasarkan hasil karya Anda kepada lebih banyak masyarakat.
                </p>

                <div class="register-benefits">
                    <div>
                        <span>✓</span>
                        <p><strong>Mudah digunakan</strong><br>Daftar hanya dalam beberapa langkah.</p>
                    </div>
                    <div>
                        <span>✓</span>
                        <p><strong>Dukung usaha lokal</strong><br>Berkarya bersama komunitas rakyat.</p>
                    </div>
                    <div>
                        <span>✓</span>
                        <p><strong>Jangkau lebih luas</strong><br>Promosikan produk atau jasa Anda.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="register-form-section">
            <div class="register-form-card">
                <span class="register-small-label">PENDAFTARAN AKUN</span>
                <h2>Buat Akun Baru</h2>
                <p class="register-subtitle">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>

                <?php if ($success): ?>
                    <div class="register-alert success"><?= e_register($success) ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="register-alert error"><?= e_register($error) ?></div>
                <?php endif; ?>

                <form method="post" action="register.php" class="register-form">
                    <input type="hidden" name="csrf_token" value="<?= e_register($_SESSION['register_token']) ?>">

                    <div class="register-field">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama_lengkap" value="<?= e_register($nama) ?>" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="register-field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="<?= e_register($username) ?>" placeholder="Buat username" maxlength="50" autocomplete="username" required>
                    </div>

                    <div class="register-field-row">
                        <div class="register-field">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" value="<?= e_register($email) ?>" placeholder="nama@email.com" required>
                        </div>
                        <div class="register-field">
                            <label for="telepon">Nomor WhatsApp</label>
                            <input type="tel" id="telepon" name="no_hp" value="<?= e_register($telepon) ?>" placeholder="Contoh: 081234567890" maxlength="20" required>
                        </div>
                    </div>

                    <div class="register-field">
                        <label for="role">Daftar Sebagai</label>
                        <select id="role" name="role" required>
                            <option value="">Pilih jenis akun</option>
                            <option value="pembeli" <?= $role === 'pembeli' ? 'selected' : '' ?>>Pembeli</option>
                            <option value="penjual" <?= $role === 'penjual' ? 'selected' : '' ?>>Penjual / Penyedia Jasa</option>
                        </select>
                    </div>

                    <div class="register-field">
                        <label for="jenis_penjual">Jenis Usaha (untuk penjual)</label>
                        <select id="jenis_penjual" name="jenis_penjual">
                            <option value="">Pilih jenis usaha</option>
                            <option value="barang" <?= $jenisPenjual === 'barang' ? 'selected' : '' ?>>Produk barang</option>
                            <option value="jasa" <?= $jenisPenjual === 'jasa' ? 'selected' : '' ?>>Jasa</option>
                            <option value="keduanya" <?= $jenisPenjual === 'keduanya' ? 'selected' : '' ?>>Barang dan jasa</option>
                        </select>
                    </div>

                    <div class="register-field-row">
                        <div class="register-field">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" minlength="8" required>
                        </div>
                        <div class="register-field">
                            <label for="konfirmasi_password">Konfirmasi Password</label>
                            <input type="password" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi password" minlength="8" required>
                        </div>
                    </div>

                    <label class="register-agreement">
                        <input type="checkbox" required>
                        <span>Saya menyetujui <a href="#">syarat dan ketentuan</a> serta <a href="#">kebijakan privasi</a>.</span>
                    </label>

                    <button type="submit" class="register-submit">Daftar Sekarang <span>→</span></button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
