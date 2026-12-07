<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/includes/layout.php';
$content = '<section class="admin-card"><h2>Kelola Kategori</h2><p>Tambah, ubah, dan hapus kategori produk atau jasa setelah tabel kategori dibuat.</p></section>';
adminLayout('Kelola Kategori', 'kategori', $content);
