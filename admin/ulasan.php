<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/includes/layout.php';
$content = '<section class="admin-card"><h2>Ulasan</h2><p>Moderasi ulasan akan tersedia setelah modul ulasan terintegrasi dengan pesanan.</p></section>';
adminLayout('Ulasan', 'ulasan', $content);
