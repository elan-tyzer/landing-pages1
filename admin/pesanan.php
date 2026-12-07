<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/includes/layout.php';
$content = '<section class="admin-card"><h2>Transaksi</h2><p>Daftar transaksi tersedia setelah modul pesanan terintegrasi.</p></section>';
adminLayout('Transaksi', 'pesanan', $content);