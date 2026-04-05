<?php

declare(strict_types=1);

http_response_code(404);
$pageTitle = 'Halaman Tidak Ditemukan';
$activeMenu = '';
include BASE_PATH . '/layouts/app_top.php';
?>
<section class="empty-state">
    <h2>Halaman tidak ditemukan</h2>
    <p>Halaman yang Anda cari tidak tersedia.</p>
    <a class="button button-primary" href="<?= e(route_url('dashboard')) ?>">Kembali ke dashboard</a>
</section>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
