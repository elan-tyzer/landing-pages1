<?php
require_once __DIR__ . '/../includes/auth.php'; require_once __DIR__ . '/../includes/dashboard-layout.php'; requireRole(['penjual']);
$menu=['dashboard'=>['icon'=>'⌂','label'=>'Ringkasan','url'=>'dashboard.php'],'profil'=>['icon'=>'♙','label'=>'Profil Usaha','url'=>'profil-usaha.php'],'produk'=>['icon'=>'◇','label'=>'Produk & Jasa','url'=>'produk.php'],'pesanan'=>['icon'=>'☷','label'=>'Pesanan Masuk','url'=>'pesanan-masuk.php'],'pendapatan'=>['icon'=>'¤','label'=>'Pendapatan','url'=>'pendapatan.php']];
$content='<section class="dashboard-card"><h2>Tambah Produk atau Jasa</h2><p>Formulir penawaran akan ditambahkan setelah struktur kategori dan data usaha disepakati.</p></section>';
dashboardLayout('Tambah Produk atau Jasa','Penjual','produk',$menu,$content);
