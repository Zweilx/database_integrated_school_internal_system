<?php

// Mengaktifkan mode pengetikan ketat untuk layout aplikasi utama.
declare(strict_types=1);

// Memastikan hanya user terautentikasi yang dapat memakai layout halaman internal.
require_auth();

// Menggunakan judul halaman yang diberikan modul, atau nama aplikasi jika tidak ada.
$pageTitle = $pageTitle ?? APP_NAME;
// Menentukan menu aktif, atau string kosong jika tidak ada modul yang sedang ditandai.
$activeMenu = $activeMenu ?? '';
// Mengambil data user aktif untuk ditampilkan di topbar.
$currentUser = current_user();
// Mengambil seluruh flash message sekali tampil untuk dirender di layout.
$flashMessages = consume_flashes();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Menentukan encoding dokumen agar karakter Indonesia tampil dengan benar. -->
    <meta charset="UTF-8">
    <!-- Mengatur viewport agar tampilan responsif di perangkat mobile. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Menyusun judul tab browser dari judul halaman dan nama aplikasi. -->
    <title><?= e($pageTitle) ?> - <?= e(APP_NAME) ?></title>
    <!-- Memuat stylesheet utama aplikasi. -->
    <link rel="stylesheet" href="<?= e(app_url('assets/css/site.css')) ?>">
    <!-- Memuat JavaScript utama aplikasi secara deferred agar tidak memblokir render HTML. -->
    <script defer src="<?= e(app_url('assets/js/app.js')) ?>"></script>
</head>
<body>
    <div class="app-shell">
        <!-- Sidebar kiri untuk branding dan navigasi utama aplikasi. -->
        <aside class="sidebar" id="app-sidebar">
            <div class="brand-block">
                <div class="brand-mark">SP</div>
                <div>
                    <div class="brand-title"><?= e(APP_NAME) ?></div>
                    <div class="brand-subtitle">Administrasi sekolah</div>
                </div>
            </div>

            <!-- Menampilkan setiap kelompok menu navigasi sesuai role user aktif. -->
            <?php foreach (navigation_sections() as $sectionName => $items): ?>
                <?php
                // Menyaring item menu yang benar-benar boleh dilihat oleh role aktif.
                $visibleItems = array_values(array_filter(
                    $items,
                    static fn (array $item): bool => in_array(current_role(), $item['roles'], true)
                ));
                ?>
                <?php // Jika tidak ada item yang terlihat pada section ini, lewati section tersebut. ?>
                <?php if ($visibleItems === []): continue; endif; ?>
                <div class="nav-section">
                    <div class="nav-section-title"><?= e($sectionName) ?></div>
                    <nav class="nav-list">
                        <!-- Merender tautan menu yang lolos penyaringan role. -->
                        <?php foreach ($visibleItems as $item): ?>
                            <?php // Mengambil parameter tambahan rute jika item menu memerlukannya. ?>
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
            <!-- Topbar menampilkan tombol menu, judul halaman, dan identitas user aktif. -->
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
                <!-- Menampilkan seluruh flash message yang dibawa dari request sebelumnya. -->
                <?php foreach ($flashMessages as $flash): ?>
                    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
                <?php endforeach; ?>
