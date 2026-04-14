<?php

// Mengaktifkan mode pengetikan ketat untuk halaman 403.
declare(strict_types=1);

// Mengirim status HTTP 403 agar browser dan server tahu akses ditolak.
http_response_code(403);
// Menetapkan judul halaman yang akan muncul pada layout.
$pageTitle = 'Akses Ditolak';
// Mengosongkan penanda menu aktif karena halaman error tidak termasuk modul normal.
$activeMenu = '';
// Memuat layout aplikasi bagian atas.
include BASE_PATH . '/layouts/app_top.php';
?>
<section class="empty-state">
    <!-- Judul utama yang menjelaskan kondisi error. -->
    <h2>Akses ditolak</h2>
    <!-- Pesan penjelasan singkat mengapa halaman tidak bisa dibuka. -->
    <p>Anda tidak memiliki izin untuk membuka halaman ini.</p>
    <!-- Tombol untuk kembali ke dashboard utama. -->
    <a class="button button-primary" href="<?= e(route_url('dashboard')) ?>">Kembali ke dashboard</a>
</section>
<?php // Memuat penutup layout aplikasi setelah isi halaman error selesai. ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
