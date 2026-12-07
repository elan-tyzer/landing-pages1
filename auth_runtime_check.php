<?php
require_once __DIR__ . '/config/koneksi.php';

if (!($pdo instanceof PDO)) {
    throw new RuntimeException('PDO connection is unavailable.');
}

$columns = $pdo->query('SHOW COLUMNS FROM `users`')->fetchAll(PDO::FETCH_COLUMN);
foreach (['id_user', 'nama_lengkap', 'username', 'email', 'password', 'role', 'status_penjual', 'jenis_penjual'] as $requiredColumn) {
    if (!in_array($requiredColumn, $columns, true)) {
        throw new RuntimeException('Missing users column: ' . $requiredColumn);
    }
}

$adminCountQuery = $pdo->prepare('SELECT COUNT(*) FROM users WHERE role = :role');
$adminCountQuery->execute(['role' => 'admin']);
echo 'DB connection and auth schema OK; admin accounts: ' . $adminCountQuery->fetchColumn() . PHP_EOL;
