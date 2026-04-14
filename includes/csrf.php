<?php

// Mengaktifkan mode pengetikan ketat untuk helper keamanan CSRF.
declare(strict_types=1);

// Menghasilkan token CSRF milik session aktif, atau membuatnya jika belum ada.
function csrf_token(): string
{
    // Jika token belum pernah dibuat, buat token acak yang aman secara kriptografis.
    if (!isset($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    // Mengembalikan token yang akan dipakai pada form dan verifikasi request.
    return $_SESSION['_csrf_token'];
}

// Menyusun elemen input hidden yang berisi token CSRF untuk form HTML.
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

// Memverifikasi bahwa token CSRF dari request POST cocok dengan token di session.
function verify_csrf(): bool
{
    // Mengambil token dari data POST, atau string kosong jika field tidak ada.
    $token = $_POST['_csrf'] ?? '';

    // Memastikan token berupa string dan membandingkannya dengan aman terhadap timing attack.
    return is_string($token) && hash_equals(csrf_token(), $token);
}

// Menghentikan proses jika verifikasi CSRF gagal lalu mengirim pengguna kembali ke halaman sebelumnya.
function require_csrf(): void
{
    // Jika token tidak valid, kirim notifikasi error dan hentikan alur aksi.
    if (!verify_csrf()) {
        flash('error', 'Token keamanan tidak valid. Silakan ulangi tindakan Anda.');
        redirect_to(back_url());
    }
}
