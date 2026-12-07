<aside class="admin-sidebar">
    <a class="admin-brand" href="dashboard.php">
        <span class="admin-brand-mark">PR</span>
        <span>Produk Rakyat<small>ADMIN PANEL</small></span>
    </a>
    <nav class="admin-navigation" aria-label="Navigasi admin">
        <a href="dashboard.php" class="<?= $activeAdminPage === 'dashboard' ? 'active' : '' ?>">▦ <span>Dashboard</span></a>
        <a href="pengguna.php" class="<?= $activeAdminPage === 'pengguna' ? 'active' : '' ?>">♙ <span>Pengguna</span></a>
        <a href="verifikasi-penjual.php" class="<?= $activeAdminPage === 'verifikasi' ? 'active' : '' ?>">✓ <span>Verifikasi Penjual</span></a>
        <a href="kategori.php" class="<?= $activeAdminPage === 'kategori' ? 'active' : '' ?>">▤ <span>Kategori</span></a>
        <a href="produk.php" class="<?= $activeAdminPage === 'produk' ? 'active' : '' ?>">◇ <span>Produk</span></a>
        <a href="pesanan.php" class="<?= $activeAdminPage === 'pesanan' ? 'active' : '' ?>">☷ <span>Transaksi</span></a>
        <a href="pembayaran.php" class="<?= $activeAdminPage === 'pembayaran' ? 'active' : '' ?>">¤ <span>Pembayaran</span></a>
        <a href="ulasan.php" class="<?= $activeAdminPage === 'ulasan' ? 'active' : '' ?>">☆ <span>Ulasan</span></a>
    </nav>
    <a class="admin-sidebar-logout" href="logout.php">Keluar dari Admin</a>
</aside>