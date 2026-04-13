<?php

declare(strict_types=1);

require_auth();

$pageTitle = $pageTitle ?? APP_NAME;
$activeMenu = $activeMenu ?? '';
$currentUser = current_user();
$flashMessages = consume_flashes();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/site.css')) ?>">
    <script defer src="<?= e(app_url('assets/js/app.js')) ?>"></script>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" id="app-sidebar">
            <div class="brand-block">
                <div class="brand-mark">SP</div>
                <div>
                    <div class="brand-title"><?= e(APP_NAME) ?></div>
                    <div class="brand-subtitle">Administrasi sekolah</div>
                </div>
            </div>

            <?php foreach (navigation_sections() as $sectionName => $items): ?>
                <?php
                $visibleItems = array_values(array_filter(
                    $items,
                    static fn (array $item): bool => in_array(current_role(), $item['roles'], true)
                ));
                ?>
                <?php if ($visibleItems === []): continue; endif; ?>
                <div class="nav-section">
                    <div class="nav-section-title"><?= e($sectionName) ?></div>
                    <nav class="nav-list">
                        <?php foreach ($visibleItems as $item): ?>
                            <?php $params = $item['params'] ?? []; ?>
                            <a class="nav-link <?= active_menu($item['page'], $activeMenu) ?>" href="<?= e(route_url($item['page'], $params)) ?>">
                                <span><?= e($item['label']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                </div>
            <?php endforeach; ?>
        </aside>

        <div class="app-main">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="sidebar-toggle" type="button" data-sidebar-toggle>Menu</button>
                    <div>
                        <h1 class="page-title"><?= e($pageTitle) ?></h1>
                        <p class="page-subtitle">Selamat datang, <?= e($currentUser['display_name']) ?></p>
                    </div>
                </div>
                <div class="topbar-right">
                    <div class="user-badge">
                        <span class="user-badge-label"><?= e(format_role_name($currentUser['role_code'])) ?></span>
                        <span class="user-badge-value">@<?= e($currentUser['username']) ?></span>
                    </div>
                    <a class="button button-secondary" href="<?= e(app_url('auth/logout.php')) ?>">Logout</a>
                </div>
            </header>

            <main class="content">
                <?php foreach ($flashMessages as $flash): ?>
                    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
                <?php endforeach; ?>
