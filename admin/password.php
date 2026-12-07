<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/includes/layout.php';

$_SESSION['admin_password_token'] ??= bin2hex(random_bytes(32));
$error = '';
$success = (string) ($_SESSION['admin_password_success'] ?? '');
unset($_SESSION['admin_password_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (
        !is_string($token)
        || !hash_equals($_SESSION['admin_password_token'], $token)
        || !is_string($currentPassword)
        || !is_string($newPassword)
        || !is_string($confirmPassword)
    ) {
        $error = 'Permintaan tidak valid. Muat ulang halaman dan coba kembali.';
    } elseif ($newPassword === '' || strlen($newPassword) < 8) {
        $error = 'Password baru harus terdiri dari minimal 8 karakter.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Konfirmasi password baru tidak cocok.';
    } elseif (!($pdo instanceof PDO)) {
        http_response_code(503);
        $error = 'Password tidak dapat diperbarui karena koneksi database tidak tersedia.';
    } else {
        try {
            $find = $pdo->prepare('SELECT password FROM users WHERE id_user = :id_user AND role = :role LIMIT 1');
            $find->execute([
                'id_user' => (int) $_SESSION['admin_id'],
                'role' => 'admin',
            ]);
            $storedPassword = $find->fetchColumn();

            if (!is_string($storedPassword) || !password_verify($currentPassword, $storedPassword)) {
                $error = 'Password saat ini tidak benar.';
            } else {
                $update = $pdo->prepare(
                    'UPDATE users SET password = :password WHERE id_user = :id_user AND role = :role'
                );
                $update->execute([
                    'password' => password_hash($newPassword, PASSWORD_DEFAULT),
                    'id_user' => (int) $_SESSION['admin_id'],
                    'role' => 'admin',
                ]);
                session_regenerate_id(true);
                $_SESSION['admin_password_success'] = 'Password admin berhasil diperbarui.';
                $_SESSION['admin_password_token'] = bin2hex(random_bytes(32));
                header('Location: password.php');
                exit;
            }
        } catch (PDOException $exception) {
            error_log('Perubahan password admin gagal: ' . $exception->getMessage());
            http_response_code(503);
            $error = 'Password gagal diperbarui. Silakan coba kembali.';
        }
    }
}

ob_start();
?>
<section class="admin-card">
    <h2>Ganti password admin</h2>
    <p>Gunakan password minimal 8 karakter. Password baru disimpan dalam bentuk hash.</p>
    <?php if ($success !== ''): ?>
        <div class="admin-alert" role="status"><?= eAdmin($success) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="admin-alert error" role="alert"><?= eAdmin($error) ?></div>
    <?php endif; ?>
    <form class="admin-form" method="post" action="password.php">
        <input type="hidden" name="csrf_token" value="<?= eAdmin($_SESSION['admin_password_token']) ?>">
        <label for="current_password">Password saat ini
            <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
        </label>
        <label for="new_password">Password baru
            <input type="password" id="new_password" name="new_password" autocomplete="new-password" minlength="8" required>
        </label>
        <label for="confirm_password">Konfirmasi password baru
            <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" minlength="8" required>
        </label>
        <button type="submit">Simpan password</button>
    </form>
</section>
<?php
adminLayout('Ganti Password', 'password', ob_get_clean());
