<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/dashboard-layout.php';
requireRole(['pembeli']);

$menu = [
    'dashboard' => ['icon' => '⌂', 'label' => 'Ringkasan', 'url' => 'dashboard.php'],
    'profil' => ['icon' => '♙', 'label' => 'Profil', 'url' => 'profil.php'],
    'pesanan' => ['icon' => '☷', 'label' => 'Pesanan Saya', 'url' => 'pesanan.php'],
    'ulasan' => ['icon' => '☆', 'label' => 'Ulasan', 'url' => 'ulasan.php'],
];

$content = '
<div class="dashboard-grid">
    <section class="dashboard-card"><h2>Pesanan Aktif</h2><p>Daftar pesanan aktif akan muncul setelah modul pesanan terhubung ke database.</p></section>
    <section class="dashboard-card"><h2>Profil Pembeli</h2><p>Atur informasi akun dan alamat pengiriman pada halaman profil.</p></section>
    <section class="dashboard-card"><h2>Mulai Belanja</h2><p>Temukan produk dan jasa lokal melalui katalog Produk Rakyat.</p></section>
</div>';

dashboardLayout('Dashboard Pembeli', 'Pembeli', 'dashboard', $menu, $content);
