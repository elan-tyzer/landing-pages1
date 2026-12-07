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
$content = '<section class="dashboard-card"><h2>Profil Pembeli</h2><p>Halaman dasar untuk memperbarui identitas, kontak, dan alamat pembeli.</p></section>';
dashboardLayout('Profil Pembeli', 'Pembeli', 'profil', $menu, $content);
