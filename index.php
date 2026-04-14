<?php

// Mengaktifkan mode pengetikan ketat agar PHP memvalidasi tipe data dengan lebih disiplin.
declare(strict_types=1);

// Memuat bootstrap aplikasi supaya konstanta, koneksi database, helper, dan autentikasi tersedia.
require_once __DIR__ . '/config/bootstrap.php';

// Memastikan hanya pengguna yang sudah login yang bisa mengakses entry point utama aplikasi.
require_auth();

// Mengambil parameter halaman dari request, lalu memakai dashboard sebagai tujuan bawaan.
$page = request_string('page', 'dashboard');

// Mendefinisikan peta rute sederhana yang menghubungkan nama halaman ke file dan peran yang diizinkan.
$routes = [
    // Menetapkan dashboard sebagai halaman umum untuk semua peran utama sistem.
    'dashboard' => ['file' => BASE_PATH . '/pages/dashboard.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    // Menetapkan modul akun agar hanya dapat dibuka kepala sekolah dan manajemen.
    'users' => ['file' => BASE_PATH . '/modules/users.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
    // Menetapkan modul data guru agar hanya dapat dibuka kepala sekolah dan manajemen.
    'guru' => ['file' => BASE_PATH . '/modules/guru.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
    // Menetapkan modul data siswa untuk peran administratif, guru, dan siswa terkait.
    'siswa' => ['file' => BASE_PATH . '/modules/siswa.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    // Menetapkan modul master data akademik khusus untuk peran administratif.
    'masters' => ['file' => BASE_PATH . '/modules/masters.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
    // Menetapkan modul pelanggaran agar bisa dipakai lintas peran sesuai kebutuhan operasional.
    'pelanggaran' => ['file' => BASE_PATH . '/modules/pelanggaran.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    // Menetapkan modul tindak lanjut agar alur penyelesaian pelanggaran bisa diakses lintas peran terkait.
    'tindak_lanjut' => ['file' => BASE_PATH . '/modules/tindak_lanjut.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    // Menetapkan modul keputusan untuk proses keputusan siswa yang dapat dipantau beberapa peran.
    'keputusan' => ['file' => BASE_PATH . '/modules/keputusan.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    // Menetapkan modul surat agar pembuatan dan pelacakan surat dapat dilakukan oleh peran terkait.
    'surat' => ['file' => BASE_PATH . '/modules/surat.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    // Menetapkan modul log aktivitas hanya untuk peran yang berwenang melakukan monitoring.
    'logs' => ['file' => BASE_PATH . '/modules/logs.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
];

// Jika nama halaman tidak dikenali, tampilkan halaman 404 dan hentikan eksekusi.
if (!isset($routes[$page])) {
    include BASE_PATH . '/pages/not_found.php';
    return;
}

// Mengambil definisi rute aktif berdasarkan parameter halaman yang lolos validasi.
$route = $routes[$page];

// Jika peran pengguna tidak termasuk dalam daftar izin rute, tampilkan halaman 403.
if (!in_array((string) current_role(), $route['roles'], true)) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

// Memuat file tujuan rute setelah nama halaman valid dan hak aksesnya sesuai.
include $route['file'];
