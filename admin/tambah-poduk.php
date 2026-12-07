<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/includes/layout.php';
$content = '<section class="admin-card"><h2>Tambah produk</h2><p>Form pengelolaan produk belum tersedia.</p></section>';
adminLayout('Tambah Produk', 'produk', $content);