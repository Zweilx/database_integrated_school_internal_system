<?php

// Mengaktifkan mode pengetikan ketat untuk halaman 404.
declare(strict_types=1);

// Mengirim status HTTP 404 agar permintaan dikenali sebagai halaman tidak ditemukan.
http_response_code(404);
// Menetapkan judul halaman 404.
$pageTitle = 'Halaman Tidak Ditemukan';
// Mengosongkan menu aktif karena halaman error tidak terikat ke modul mana pun.
$activeMenu = '';
// Memuat layout aplikasi bagian atas.
include BASE_PATH . '/layouts/app_top.php';
?>
<section class="empty-state">
    <!-- Menampilkan judul utama untuk error 404. -->
    <h2>Halaman tidak ditemukan</h2>
    <!-- Menampilkan deskripsi singkat bahwa resource yang diminta tidak tersedia. -->
    <p>Halaman yang Anda cari tidak tersedia.</p>
    <!-- Menyediakan tombol cepat kembali ke dashboard. -->
    <a class="button button-primary" href="<?= e(route_url('dashboard')) ?>">Kembali ke dashboard</a>
</section>
<?php // Memuat penutup layout aplikasi. ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
