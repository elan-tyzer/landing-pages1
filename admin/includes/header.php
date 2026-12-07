<?php
$adminName = eAdmin($_SESSION['admin_name'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= eAdmin($pageTitle) ?> | Admin Produk Rakyat</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-page">
    <div class="admin-shell">
        <div class="admin-workspace">
            <header class="admin-topbar">
                <button class="admin-menu-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false">☰</button>
                <a class="admin-brand-mobile" href="dashboard.php">Produk Rakyat <span>Admin</span></a>
                <div class="admin-topbar-account">
                    <span class="admin-avatar"><?= eAdmin(strtoupper(substr($adminName, 0, 1))) ?></span>
                    <span class="admin-account-name"><?= $adminName ?></span>
                    <a href="password.php">Ganti password</a>
                    <a class="admin-logout-link" href="logout.php">Keluar</a>
                </div>
            </header>