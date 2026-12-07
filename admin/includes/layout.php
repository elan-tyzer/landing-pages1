<?php

function eAdmin($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function adminLayout(string $title, string $activePage, string $content): void
{
    $pageTitle = $title;
    $activeAdminPage = $activePage;
    require __DIR__ . '/header.php';
    require __DIR__ . '/sidebar.php';
    ?>
    <main class="admin-main">
        <div class="admin-page-heading">
            <span class="admin-eyebrow">ADMINISTRASI</span>
            <h1><?= eAdmin($pageTitle) ?></h1>
        </div>
        <?= $content ?>
    </main>
    <?php
    require __DIR__ . '/footer.php';
}
