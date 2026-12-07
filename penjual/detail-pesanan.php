<?php
require_once __DIR__ . '/../includes/auth.php'; require_once __DIR__ . '/../includes/dashboard-layout.php'; requireRole(['penjual']);
$menu=['dashboard'=>['icon'=>'⌂','label'=>'Ringkasan','url'=>'dashboard.php'],'profil'=>['icon'=>'♙','label'=>'Profil Usaha','url'=>'profil-usaha.php'],'produk'=>['icon'=>'◇','label'=>'Produk & Jasa','url'=>'produk.php'],'pesanan'=>['icon'=>'☷','label'=>'Pesanan Masuk','url'=>'pesanan-masuk.php'],'pendapatan'=>['icon'=>'¤','label'=>'Pendapatan','url'=>'pendapatan.php']];
$content='<section class="dashboard-card"><h2>Detail Pesanan</h2><p>Rincian pesanan dan perubahan status akan ditambahkan pada tahap transaksi.</p></section>';
dashboardLayout('Detail Pesanan','Penjual','pesanan',$menu,$content);
