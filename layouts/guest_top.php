<?php

// Mengaktifkan mode pengetikan ketat untuk layout tamu.
declare(strict_types=1);

// Menggunakan judul halaman yang diberikan, atau nama aplikasi sebagai default.
$pageTitle = $pageTitle ?? APP_NAME;
// Mengambil seluruh flash message yang perlu ditampilkan pada layout tamu.
$flashMessages = consume_flashes();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Menentukan encoding dokumen HTML. -->
    <meta charset="UTF-8">
    <!-- Mengatur viewport responsif untuk perangkat kecil. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Menyusun judul halaman browser. -->
    <title><?= e($pageTitle) ?> - <?= e(APP_NAME) ?></title>
    <!-- Memuat stylesheet utama yang juga dipakai halaman tamu. -->
    <link rel="stylesheet" href="<?= e(app_url('assets/css/site.css')) ?>">
</head>
<body class="guest-body">
    <!-- Membuka pembungkus utama halaman tamu seperti login. -->
    <main class="guest-shell">
        <!-- Merender flash message yang tersedia pada layout tamu. -->
        <?php foreach ($flashMessages as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>
