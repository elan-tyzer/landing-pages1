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
$content = '<section class="dashboard-card"><h2>Pesanan Saya</h2><p>Belum ada data ditampilkan. Halaman ini akan menggunakan tabel pesanan setelah skema database disiapkan.</p></section>';
dashboardLayout('Pesanan Saya', 'Pembeli', 'pesanan', $menu, $content);
