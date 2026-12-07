<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin('../auth/login.php');

$role = (string) ($_SESSION['role'] ?? 'pembeli');

if ($role === 'admin') {
    header('Location: ../admin/dashboard.php');
} elseif (in_array($role, ['penjual', 'penyedia'], true)) {
    header('Location: ../penjual/dashboard.php');
} else {
    header('Location: ../pembeli/dashboard.php');
}
exit;
