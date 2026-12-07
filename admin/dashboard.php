<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/includes/layout.php';

if (!($pdo instanceof PDO)) {
    http_response_code(503);
    exit('Data dashboard admin tidak tersedia saat ini.');
}

try {
    $userStats = $pdo->query(
        "SELECT COUNT(*) AS total_users,
                SUM(role = 'pembeli') AS total_buyers,
                SUM(role = 'penjual') AS total_sellers,
                SUM(role = 'penjual' AND status_penjual = 'menunggu') AS pending_sellers
         FROM users"
    )->fetch();
    $productCount = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    $orderCount = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();

    $recentSellers = $pdo->query(
        "SELECT nama_lengkap, username, email, status_penjual, created_at
         FROM users
         WHERE role = 'penjual'
         ORDER BY created_at DESC
         LIMIT 5"
    )->fetchAll();
} catch (PDOException $exception) {
    error_log('Data dashboard admin gagal dimuat: ' . $exception->getMessage());
    http_response_code(503);
    exit('Data dashboard admin gagal dimuat. Silakan periksa koneksi dan struktur database.');
}

$stats = [
    'Total pengguna' => (int) $userStats['total_users'],
    'Total pembeli' => (int) $userStats['total_buyers'],
    'Total penjual' => (int) $userStats['total_sellers'],
    'Menunggu persetujuan' => (int) $userStats['pending_sellers'],
    'Total produk' => $productCount,
    'Total transaksi' => $orderCount,
];

ob_start();
?>
<section class="admin-stats" aria-label="Ringkasan marketplace">
    <?php foreach ($stats as $label => $value): ?>
        <article class="admin-stat-card">
            <span class="admin-stat-label"><?= eAdmin($label) ?></span>
            <strong class="admin-stat-value"><?= number_format($value, 0, ',', '.') ?></strong>
        </article>
    <?php endforeach; ?>
</section>

<section class="admin-card">
    <h2>Pendaftaran penjual terbaru</h2>
    <?php if (!$recentSellers): ?>
        <p>Belum ada pendaftaran penjual.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>Nama</th><th>Akun</th><th>Status</th><th>Terdaftar</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recentSellers as $seller): ?>
                        <tr>
                            <td><?= eAdmin($seller['nama_lengkap']) ?></td>
                            <td><?= eAdmin($seller['username']) ?><br><?= eAdmin($seller['email']) ?></td>
                            <td><span class="admin-status"><?= eAdmin($seller['status_penjual'] ?? '-') ?></span></td>
                            <td><?= eAdmin($seller['created_at'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php
$content = ob_get_clean();
adminLayout('Dashboard', 'dashboard', $content);