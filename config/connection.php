<?php

// Mendefinisikan helper global untuk mendapatkan koneksi PDO yang bisa dipakai ulang.
function db(): PDO
{
    // Menyimpan objek PDO secara statis agar koneksi tidak dibuat berulang kali dalam satu request.
    static $pdo = null;

    // Jika koneksi sudah pernah dibuat, langsung kembalikan koneksi yang sama.
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    // Memuat konfigurasi database dari file terpisah agar kredensial mudah dikelola.
    $config = require __DIR__ . '/database.php';

    // Menyusun DSN MySQL dari konfigurasi host, port, nama database, dan charset.
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $config['host'],
        $config['port'],
        $config['database'],
        $config['charset']
    );

    // Membuat koneksi PDO baru dengan error mode exception dan mode fetch asosiatif.
    $pdo = new PDO(
        $dsn,
        $config['username'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    // Mengembalikan objek PDO yang siap dipakai query.
    return $pdo;
}
