<?php

// Mengembalikan konfigurasi dasar koneksi database MySQL yang dipakai aplikasi.
return [
    // Menentukan alamat host database yang akan dituju oleh aplikasi.
    'host' => '127.0.0.1',
    // Menentukan nomor port layanan MySQL yang dipakai.
    'port' => 3306,
    // Menentukan nama database utama aplikasi sekolah.
    'database' => 'sistem_pendataan_sekolah',
    // Menentukan username database untuk proses autentikasi koneksi.
    'username' => 'root',
    // Menentukan password database untuk proses autentikasi koneksi.
    'password' => '',
    // Menentukan charset agar data teks tersimpan dengan dukungan Unicode penuh.
    'charset' => 'utf8mb4',
];
