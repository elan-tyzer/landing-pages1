<?php

require_once __DIR__ . '/../config/koneksi.php';

function isLoggedIn(): bool
{
    return isset($_SESSION['id_user'], $_SESSION['role']);
}

function requireLogin(string $loginUrl = '/produk_rakyat/auth/login.php'): void
{
    if (!isLoggedIn()) {
        header('Location: ' . $loginUrl);
        exit;
    }
}

function requireRole(array $allowedRoles, string $loginUrl = '/produk_rakyat/auth/login.php'): void
{
    global $pdo;

    requireLogin($loginUrl);

    $role = (string) ($_SESSION['role'] ?? '');
    if (!in_array($role, $allowedRoles, true)) {
        http_response_code(403);
        exit('Anda tidak memiliki akses ke halaman ini.');
    }

    if ($role === 'penjual') {
        if (!isset($_SESSION['id_user']) || !($pdo instanceof PDO)) {
            http_response_code(503);
            exit('Status akun penjual tidak dapat diverifikasi saat ini.');
        }

        $statement = $pdo->prepare(
            "SELECT status_penjual FROM users WHERE id_user = :id_user AND role = 'penjual' LIMIT 1"
        );
        $statement->execute(['id_user' => (int) $_SESSION['id_user']]);

        if ($statement->fetchColumn() !== 'disetujui') {
            http_response_code(403);
            exit('Akun penjual belum disetujui.');
        }
    }
}
