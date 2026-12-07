<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/includes/layout.php';
$content = '<section class="admin-card"><h2>Pembayaran</h2><p>Rekaman pembayaran akan ditampilkan setelah metode pembayaran dan tabel transaksi disepakati.</p></section>';
adminLayout('Pembayaran', 'pembayaran', $content);
