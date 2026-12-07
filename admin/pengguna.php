<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/includes/layout.php';
$content = '<section class="admin-card"><h2>Pengguna</h2><p>Daftar dan pengelolaan pengguna belum terhubung ke database.</p></section>';
adminLayout('Pengguna', 'pengguna', $content);
