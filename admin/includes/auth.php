<?php

require_once __DIR__ . '/../../config/koneksi.php';

function requireAdmin(): void
{
    global $pdo;

    if (!isset($_SESSION['admin_id'])) {
        $role = (string) ($_SESSION['role'] ?? '');
        if ($role === 'pembeli') {
            header('Location: ../pembeli/dashboard.php');
        } elseif ($role === 'penjual') {
            header('Location: ../penjual/dashboard.php');
        } else {
            header('Location: login.php');
        }
        exit;
    }

    if (!($pdo instanceof PDO)) {
        http_response_code(503);
        exit('Akses admin tidak dapat diverifikasi saat ini.');
    }

    try {
        $statement = $pdo->prepare(
            'SELECT role FROM users WHERE id_user = :id_user LIMIT 1'
        );
        $statement->execute(['id_user' => (int) $_SESSION['admin_id']]);
        $role = $statement->fetchColumn();
    } catch (PDOException $exception) {
        error_log('Verifikasi sesi admin gagal: ' . $exception->getMessage());
        http_response_code(503);
        exit('Akses admin tidak dapat diverifikasi saat ini.');
    }

    if ($role !== 'admin') {
        unset($_SESSION['admin_id'], $_SESSION['admin_name']);
        header('Location: login.php');
        exit;
    }
}
