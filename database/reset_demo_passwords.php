<?php

// Mengaktifkan mode pengetikan ketat untuk script utilitas CLI.
declare(strict_types=1);

// Pastikan script hanya dapat dijalankan dari command line.
if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Script ini hanya boleh dijalankan melalui CLI.\n");
    exit(1);
}

// Membuat koneksi PDO mandiri ke database aplikasi.
$pdo = new PDO(
    'mysql:host=127.0.0.1;port=3306;dbname=sistem_pendataan_sekolah;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

// Menentukan password demo baru yang akan diterapkan.
$password = 'Sekolah123!';
// Mengubah password plaintext menjadi hash aman.
$hash = password_hash($password, PASSWORD_DEFAULT);
// Menentukan daftar username demo yang akan direset.
$usernames = ['kepsek', 'manajemen', 'guru1', '24001'];

// Menyiapkan statement update yang akan dipakai berulang.
$statement = $pdo->prepare('UPDATE users SET password_hash = ? WHERE username = ?');

// Mereset password untuk setiap username target.
foreach ($usernames as $username) {
    $statement->execute([$hash, $username]);
    // Tampilkan hasil reset per akun ke terminal.
    echo "Password reset: {$username} => {$password}" . PHP_EOL;
}

// Tampilkan ringkasan akhir setelah semua akun selesai diproses.
echo PHP_EOL . "Semua akun demo sekarang memakai password: {$password}" . PHP_EOL;
