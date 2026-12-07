<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/includes/layout.php';
$content = '<section class="admin-card"><h2>Kelola Produk</h2><p>Data produk belum ditampilkan sampai tabel produk dan kategori tersedia.</p></section>';
adminLayout('Kelola Produk', 'produk', $content);