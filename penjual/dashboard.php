<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/dashboard-layout.php';
requireRole(['penjual']);

$menu = [
    'dashboard' => ['icon' => '⌂', 'label' => 'Ringkasan', 'url' => 'dashboard.php'],
    'profil' => ['icon' => '♙', 'label' => 'Profil Usaha', 'url' => 'profil-usaha.php'],
    'produk' => ['icon' => '◇', 'label' => 'Produk & Jasa', 'url' => 'produk.php'],
    'pesanan' => ['icon' => '☷', 'label' => 'Pesanan Masuk', 'url' => 'pesanan-masuk.php'],
    'pendapatan' => ['icon' => '¤', 'label' => 'Pendapatan', 'url' => 'pendapatan.php'],
];
$content = '<div class="dashboard-grid">
<section class="dashboard-card"><h2>Status Usaha</h2><p>Status verifikasi akan ditampilkan setelah modul pengajuan dan tabel penjual tersedia.</p></section>
<section class="dashboard-card"><h2>Produk & Jasa</h2><p>Kelola penawaran barang, layanan jasa, atau keduanya dari menu produk.</p></section>
<section class="dashboard-card"><h2>Pesanan Masuk</h2><p>Pesanan pelanggan akan muncul setelah modul transaksi diintegrasikan.</p></section>
</div>';
dashboardLayout('Dashboard Penjual', 'Penjual', 'dashboard', $menu, $content);
