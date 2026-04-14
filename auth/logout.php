<?php

// Mengaktifkan mode pengetikan ketat untuk halaman logout.
declare(strict_types=1);

// Memuat bootstrap aplikasi agar helper logout, flash, dan URL tersedia.
require_once __DIR__ . '/../config/bootstrap.php';

// Menghapus data autentikasi user aktif dan mencatat log logout.
logout_user();
// Memulai session baru agar pesan flash logout dapat disimpan setelah session lama dihancurkan.
session_start([
    // Menjaga cookie session agar tidak dapat diakses JavaScript.
    'cookie_httponly' => true,
    // Membatasi pengiriman cookie pada konteks lintas situs yang aman.
    'cookie_samesite' => 'Lax',
    // Mengaktifkan validasi ketat pada ID session baru.
    'use_strict_mode' => true,
]);
// Menyimpan pesan sukses bahwa proses logout telah selesai.
flash('success', 'Anda telah logout.');
// Mengarahkan pengguna kembali ke halaman login.
redirect_to(app_url('auth/login.php'));
