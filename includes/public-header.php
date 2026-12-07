<?php
function renderPublicHeader(string $activePage, string $basePath = ''): void
{
    $links = [
        'index' => ['Beranda', $basePath . 'index.php'],
        'katalog' => ['Katalog', $basePath . 'katalog.php'],
        'jasa' => ['Jasa', $basePath . 'jasa.php'],
        'tentang' => ['Tentang Kami', $basePath . 'tentang.php'],
        'kontak' => ['Kontak', $basePath . 'kontak.php'],
    ];
    ?>
    <header class="navbar">
        <a href="<?= htmlspecialchars($basePath . 'index.php', ENT_QUOTES, 'UTF-8') ?>" class="logo">
            <span class="logo-icon">✿</span>
            <span>Produk<span class="logo-highlight">Rakyat.</span></span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>

        <nav class="nav-menu" id="navMenu">
            <?php foreach ($links as $key => $link): ?>
                <a href="<?= htmlspecialchars($link[1], ENT_QUOTES, 'UTF-8') ?>" class="<?= $activePage === $key ? 'active' : '' ?>">
                    <?= htmlspecialchars($link[0], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="nav-action">
            <a href="<?= htmlspecialchars($basePath . 'auth/login.php', ENT_QUOTES, 'UTF-8') ?>" class="login-btn">Masuk</a>
            <a href="<?= htmlspecialchars($basePath . 'auth/register.php', ENT_QUOTES, 'UTF-8') ?>" class="register-btn">Mulai Bergabung</a>
        </div>
    </header>
    <?php
}
