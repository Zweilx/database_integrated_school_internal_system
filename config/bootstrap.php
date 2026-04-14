<?php

// Mengaktifkan mode pengetikan ketat agar kesalahan tipe data lebih cepat terdeteksi.
declare(strict_types=1);

// Menetapkan zona waktu default aplikasi ke wilayah Jakarta untuk seluruh fungsi tanggal.
date_default_timezone_set('Asia/Jakarta');

// Membuka session sekali per request jika session belum aktif.
if (session_status() !== PHP_SESSION_ACTIVE) {
    // Memulai session dengan opsi cookie yang lebih aman.
    session_start([
        // Mencegah cookie session diakses melalui JavaScript pada browser.
        'cookie_httponly' => true,
        // Membatasi pengiriman cookie lintas situs agar lebih aman dari CSRF pasif.
        'cookie_samesite' => 'Lax',
        // Memaksa PHP hanya menerima ID session yang valid dan dibuat oleh server.
        'use_strict_mode' => true,
    ]);
}

// Mendefinisikan path dasar proyek agar pemanggilan file absolut lebih konsisten.
define('BASE_PATH', dirname(__DIR__));
// Mendefinisikan nama aplikasi yang dipakai di tampilan dan judul halaman.
define('APP_NAME', 'Sistem Pendataan Sekolah');
// Mendefinisikan folder utama penyimpanan file upload.
define('UPLOAD_PATH', BASE_PATH . '/uploads');
// Mendefinisikan folder khusus upload dokumen tindak lanjut.
define('TINDAK_LANJUT_UPLOAD_PATH', UPLOAD_PATH . '/tindak_lanjut');
// Mendefinisikan folder untuk penyimpanan file log aplikasi.
define('LOG_PATH', BASE_PATH . '/logs');

// Mengambil nama script aktif lalu menormalkan separator agar konsisten di semua sistem operasi.
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
// Menghapus segmen auth, pages, atau modules dari URL aktif untuk mendapatkan base URL aplikasi.
$baseUrl = preg_replace('#/(auth|pages|modules)/[^/]+$#', '', $scriptName);
// Menghapus suffix index.php jika entry point utama dipanggil langsung melalui URL.
$baseUrl = preg_replace('#/index\.php$#', '', $baseUrl ?? '');
// Menghapus slash penutup agar pembentukan URL berikutnya tidak menghasilkan slash ganda.
$baseUrl = rtrim((string) $baseUrl, '/');
// Menyimpan base URL final sebagai konstanta global aplikasi.
define('APP_BASE_URL', $baseUrl);

// Memuat koneksi database lebih dulu karena banyak helper di bawah bergantung padanya.
require_once __DIR__ . '/connection.php';
// Memuat helper umum untuk URL, request, query database, dan utilitas format.
require_once BASE_PATH . '/includes/helpers.php';
// Memuat helper flash message untuk notifikasi antar request.
require_once BASE_PATH . '/includes/flash.php';
// Memuat helper proteksi CSRF untuk form POST.
require_once BASE_PATH . '/includes/csrf.php';
// Memuat logger aktivitas agar aksi penting dapat dicatat.
require_once BASE_PATH . '/includes/logger.php';
// Memuat helper otorisasi dan definisi role sistem.
require_once BASE_PATH . '/includes/permissions.php';
// Memuat helper autentikasi login, logout, dan penjagaan akses.
require_once BASE_PATH . '/includes/auth.php';
// Memuat konfigurasi entitas master data yang dipakai modul akademik.
require_once BASE_PATH . '/includes/master_config.php';
