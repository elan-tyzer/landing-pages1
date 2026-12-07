<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/includes/layout.php';

if (!($pdo instanceof PDO)) {
    http_response_code(503);
    exit('Data verifikasi tidak tersedia saat ini.');
}

$_SESSION['seller_review_token'] ??= bin2hex(random_bytes(32));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $idUser = filter_var($_POST['id_user'] ?? null, FILTER_VALIDATE_INT);
    $decision = $_POST['decision'] ?? '';

    if (
        !is_string($token)
        || !hash_equals($_SESSION['seller_review_token'], $token)
        || !$idUser
        || !in_array($decision, ['disetujui', 'ditolak'], true)
    ) {
        $_SESSION['seller_review_flash'] = ['error', 'Permintaan verifikasi tidak valid.'];
    } else {
        try {
            $update = $pdo->prepare(
                "UPDATE users SET status_penjual = :status WHERE id_user = :id_user AND role = 'penjual'"
            );
            $update->execute([
                'status' => $decision,
                'id_user' => $idUser,
            ]);
            $_SESSION['seller_review_flash'] = [
                'success',
                $update->rowCount() > 0
                    ? 'Status pengajuan berhasil diperbarui.'
                    : 'Pengajuan tidak ditemukan atau statusnya sudah sama.',
            ];
        } catch (PDOException $exception) {
            error_log('Pembaruan verifikasi penjual gagal: ' . $exception->getMessage());
            $_SESSION['seller_review_flash'] = ['error', 'Status pengajuan gagal diperbarui.'];
        }
    }

    $_SESSION['seller_review_token'] = bin2hex(random_bytes(32));
    header('Location: verifikasi-penjual.php');
    exit;
}

$flash = $_SESSION['seller_review_flash'] ?? null;
unset($_SESSION['seller_review_flash']);

$sellerQuery = $pdo->prepare(
    'SELECT id_user, nama_lengkap, username, email, no_hp, jenis_penjual, status_penjual, created_at
     FROM users WHERE role = :role ORDER BY created_at DESC'
);
$sellerQuery->execute(['role' => 'penjual']);
$sellers = $sellerQuery->fetchAll();

ob_start();
?>
<section class="admin-card">
    <h2>Pengajuan Penjual</h2>
    <p>Setujui pengajuan untuk memberikan akses ke dashboard penjual, atau tolak pengajuan yang tidak memenuhi persyaratan.</p>

    <?php if ($flash): ?>
        <p role="status"><?= eAdmin($flash[1]) ?></p>
    <?php endif; ?>

    <?php if (!$sellers): ?>
        <p>Belum ada akun penjual.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username / Email</th>
                        <th>Kontak</th>
                        <th>Jenis Usaha</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sellers as $seller): ?>
                        <tr>
                            <td><?= eAdmin($seller['nama_lengkap']) ?></td>
                            <td>
                                <?= eAdmin($seller['username']) ?><br>
                                <?= eAdmin($seller['email']) ?>
                            </td>
                            <td><?= eAdmin($seller['no_hp'] ?? '-') ?></td>
                            <td><?= eAdmin($seller['jenis_penjual'] ?? '-') ?></td>
                            <td><?= eAdmin($seller['status_penjual']) ?></td>
                            <td><?= eAdmin($seller['created_at'] ?? '-') ?></td>
                            <td>
                                <form method="post" action="verifikasi-penjual.php">
                                    <input type="hidden" name="csrf_token" value="<?= eAdmin($_SESSION['seller_review_token']) ?>">
                                    <input type="hidden" name="id_user" value="<?= eAdmin($seller['id_user']) ?>">
                                    <button type="submit" name="decision" value="disetujui">Setujui</button>
                                    <button type="submit" name="decision" value="ditolak">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php
$content = ob_get_clean();

adminLayout('Verifikasi Penjual', 'verifikasi', $content);
