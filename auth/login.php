<?php
require_once __DIR__ . '/../config/koneksi.php';

$error = '';
$success = (string) ($_SESSION['flash_success'] ?? '');
unset($_SESSION['flash_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = $_POST['identifier'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!is_string($identifier) || !is_string($password) || trim($identifier) === '' || $password === '') {
        $error = 'Masukkan username atau email dan password.';
    } elseif (!($pdo instanceof PDO)) {
        $error = 'Login belum dapat diproses karena koneksi database tidak tersedia.';
    } else {
        try {
            $statement = $pdo->prepare(
                'SELECT id_user, nama_lengkap, username, email, password, role, status_penjual, jenis_penjual
                 FROM users
                 WHERE username = :username OR email = :email
                 LIMIT 1'
            );
            $statement->execute([
                'username' => trim($identifier),
                'email' => trim($identifier),
            ]);
            $user = $statement->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                $error = 'Username/email atau password salah.';
            } elseif (!in_array($user['role'], ['penjual', 'pembeli'], true)) {
                $error = $user['role'] === 'admin'
                    ? 'Gunakan halaman login khusus admin.'
                    : 'Akun tidak memiliki peran yang valid.';
            } elseif (
                $user['role'] === 'penjual'
                && $user['status_penjual'] !== 'disetujui'
            ) {
                $error = $user['status_penjual'] === 'ditolak'
                    ? 'Pengajuan penjual Anda ditolak. Silakan hubungi admin.'
                    : 'Akun penjual Anda masih menunggu persetujuan admin.';
            } else {
                session_regenerate_id(true);
                unset($_SESSION['user_id'], $_SESSION['nama']);
                $_SESSION['id_user'] = (int) $user['id_user'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['jenis_penjual'] = $user['jenis_penjual'];

                if ($user['role'] === 'penjual') {
                    header('Location: ../penjual/dashboard.php');
                } else {
                    header('Location: ../pembeli/dashboard.php');
                }
                exit;
            }
        } catch (PDOException $exception) {
            error_log('Login gagal: ' . $exception->getMessage());
            $error = 'Login gagal diproses. Silakan coba kembali.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Produk Rakyat</title>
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
                <span class="register-label">AKUN PRODUK RAKYAT</span>
                <h1>Masuk dan<br><span>Kembangkan Usaha.</span></h1>
                <p>Gunakan akun yang telah terdaftar untuk mengakses dashboard sesuai peran.</p>
            </div>
        </section>

        <section class="register-form-section">
            <div class="register-form-card">
                <span class="register-small-label">AUTENTIKASI</span>
                <h2>Masuk Akun</h2>
                <p class="register-subtitle">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>

                <?php if ($success): ?>
                    <div class="register-alert success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="register-alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <form method="post" action="login.php" class="register-form">
                    <div class="register-field">
                        <label for="identifier">Email atau Username</label>
                        <input type="text" id="identifier" name="identifier" autocomplete="username" required>
                    </div>
                    <div class="register-field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" class="register-submit">Masuk <span>→</span></button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
