<?php

function eDashboard($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function dashboardLayout(
    string $title,
    string $role,
    string $activePage,
    array $menu,
    string $content
): void {
    $name = eDashboard($_SESSION['nama_lengkap'] ?? 'Pengguna');
    $roleLabel = eDashboard($role);
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= eDashboard($title) ?> | Produk Rakyat</title>
    <link rel="stylesheet" href="../assets/css/index.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body class="dashboard-page">
    <aside class="dashboard-sidebar">
        <a href="../index.php" class="dashboard-logo">
            <span class="logo-icon">✿</span>
            <span>Produk<span>Rakyat.</span></span>
        </a>

        <nav class="dashboard-menu">
            <?php foreach ($menu as $page => $item): ?>
                <a href="<?= eDashboard($item['url']) ?>" class="<?= $activePage === $page ? 'active' : '' ?>">
                    <span><?= eDashboard($item['icon']) ?></span>
                    <?= eDashboard($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <a href="../auth/logout.php" class="dashboard-logout">Keluar</a>
    </aside>

    <div class="dashboard-main">
        <header class="dashboard-header">
            <div>
                <span class="dashboard-eyebrow"><?= $roleLabel ?> AREA</span>
                <h1><?= eDashboard($title) ?></h1>
            </div>
            <div class="dashboard-user">
                <span class="dashboard-avatar"><?= strtoupper(substr($name, 0, 1)) ?></span>
                <div>
                    <strong><?= $name ?></strong>
                    <small><?= $roleLabel ?></small>
                </div>
            </div>
        </header>

        <main class="dashboard-content">
            <?= $content ?>
        </main>
    </div>
</body>
</html>
<?php
}
