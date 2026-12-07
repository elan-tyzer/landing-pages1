<?php
require_once __DIR__ . '/includes/auth.php';

if (isset($_SESSION['admin_id'])) {
    requireAdmin();
    header('Location: dashboard.php');
    exit;
}

$role = (string) ($_SESSION['role'] ?? '');
if ($role === 'pembeli') {
    header('Location: ../pembeli/dashboard.php');
    exit;
}
if ($role === 'penjual') {
    header('Location: ../penjual/dashboard.php');
    exit;
}

$_SESSION['admin_login_token'] ??= bin2hex(random_bytes(32));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = $_POST['identifier'] ?? '';
    $password = $_POST['password'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($identifier)
        || !is_string($password)
        || !is_string($token)
        || !hash_equals($_SESSION['admin_login_token'], $token)
    ) {
        $error = 'Permintaan login tidak valid. Muat ulang halaman dan coba kembali.';
    } elseif (trim($identifier) === '' || $password === '') {
        $error = 'Masukkan username atau email dan password.';
    } elseif (!($pdo instanceof PDO)) {
        http_response_code(503);
        $error = 'Login admin belum dapat diproses karena koneksi database tidak tersedia.';
    } else {
        try {
            $statement = $pdo->prepare(
                "SELECT id_user, nama_lengkap, password
                 FROM users
                 WHERE role = 'admin' AND (username = :username OR email = :email)
                 LIMIT 1"
            );
            $identifier = trim($identifier);
            $statement->execute([
                'username' => $identifier,
                'email' => $identifier,
            ]);
            $admin = $statement->fetch();

            if (!$admin || !password_verify($password, $admin['password'])) {
                $error = 'Username/email atau password admin salah.';
            } else {
                session_regenerate_id(true);
                unset(
                    $_SESSION['id_user'],
                    $_SESSION['nama_lengkap'],
                    $_SESSION['username'],
                    $_SESSION['email'],
                    $_SESSION['role'],
                    $_SESSION['jenis_penjual'],
                    $_SESSION['user_id'],
                    $_SESSION['nama']
                );
                $_SESSION['admin_id'] = (int) $admin['id_user'];
                $_SESSION['admin_name'] = $admin['nama_lengkap'];
                unset($_SESSION['admin_login_token']);
                header('Location: dashboard.php');
                exit;
            }
        } catch (PDOException $exception) {
            error_log('Login admin gagal: ' . $exception->getMessage());
            http_response_code(503);
            $error = 'Login admin gagal diproses. Silakan coba kembali.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Produk Rakyat</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-login-page">
    <main class="admin-login-card">
        <a class="admin-login-brand" href="../index.php">Produk Rakyat · Admin</a>
        <h1>Masuk Admin</h1>
        <p>Gunakan akun admin yang terdaftar untuk melanjutkan.</p>
        <?php if ($error !== ''): ?>
            <div class="admin-alert error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form class="admin-form" method="post" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['admin_login_token'], ENT_QUOTES, 'UTF-8') ?>">
            <label for="identifier">Username atau email
                <input type="text" id="identifier" name="identifier" autocomplete="username" required>
            </label>
            <label for="password">Password
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </label>
            <button type="submit">Masuk ke dashboard</button>
        </form>
    </main>
</body>
</html>