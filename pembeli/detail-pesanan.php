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
$content = '<section class="dashboard-card"><h2>Detail Pesanan</h2><p>Rincian pesanan dapat ditambahkan setelah parameter ID dan tabel pesanan tersedia.</p></section>';
dashboardLayout('Detail Pesanan', 'Pembeli', 'pesanan', $menu, $content);
