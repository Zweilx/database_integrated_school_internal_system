<?php

// Mengaktifkan mode pengetikan ketat untuk helper flash message ini.
declare(strict_types=1);

// Menyimpan satu pesan flash ke session agar bisa ditampilkan pada request berikutnya.
function flash(string $type, string $message): void
{
    // Menambahkan pesan baru ke daftar flash dalam session.
    $_SESSION['flash_messages'][] = [
        // Menyimpan jenis pesan seperti success, error, atau info.
        'type' => $type,
        // Menyimpan isi pesan yang akan ditampilkan ke pengguna.
        'message' => $message,
    ];
}

// Mengambil seluruh flash message lalu sekaligus menghapusnya dari session.
function consume_flashes(): array
{
    // Mengambil daftar pesan jika tersedia, atau array kosong jika belum ada.
    $messages = $_SESSION['flash_messages'] ?? [];
    // Menghapus pesan dari session agar tidak muncul berulang setelah ditampilkan sekali.
    unset($_SESSION['flash_messages']);

    // Mengembalikan daftar pesan yang siap dirender.
    return $messages;
}
