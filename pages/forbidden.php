<?php

declare(strict_types=1);

http_response_code(403);
$pageTitle = 'Akses Ditolak';
$activeMenu = '';
include BASE_PATH . '/layouts/app_top.php';
?>
<section class="empty-state">
    <h2>Akses ditolak</h2>
    <p>Anda tidak memiliki izin untuk membuka halaman ini.</p>
    <a class="button button-primary" href="<?= e(route_url('dashboard')) ?>">Kembali ke dashboard</a>
</section>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
