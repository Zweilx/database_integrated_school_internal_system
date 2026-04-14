<?php

// Mengaktifkan mode pengetikan ketat untuk helper pencatatan aktivitas.
declare(strict_types=1);

// Menyimpan catatan aktivitas pengguna ke tabel log_aktivitas.
function log_activity(string $action, string $module, array $context = []): void
{
    // Mengambil pengguna yang sedang login sebagai sumber default informasi log.
    $user = current_user();

    // Jika tidak ada user login dan context juga tidak membawa user_id, proses logging dibatalkan.
    if ($user === null && !isset($context['user_id'])) {
        return;
    }

    // Membungkus proses logging dengan try-catch agar kegagalan log tidak merusak alur utama aplikasi.
    try {
        // Menulis data log ke database dengan parameter bernama agar lebih jelas dan aman.
        db_execute(
            'INSERT INTO log_aktivitas (user_id, guru_id, aksi, modul, referensi_tabel, referensi_id, deskripsi, ip_address, user_agent)
             VALUES (:user_id, :guru_id, :aksi, :modul, :referensi_tabel, :referensi_id, :deskripsi, :ip_address, :user_agent)',
            [
                // Menggunakan user_id dari context jika diberikan, atau fallback ke user login saat ini.
                'user_id' => $context['user_id'] ?? $user['id'],
                // Menggunakan guru_id dari context jika ada, atau fallback ke relasi guru milik user login.
                'guru_id' => $context['guru_id'] ?? ($user['guru_id'] ?? null),
                // Menyimpan kode aksi seperti create, update, login, dan sejenisnya.
                'aksi' => $action,
                // Menyimpan nama modul tempat aktivitas terjadi.
                'modul' => $module,
                // Menyimpan nama tabel referensi bila aktivitas berkaitan dengan data tertentu.
                'referensi_tabel' => $context['referensi_tabel'] ?? null,
                // Menyimpan ID data referensi bila aktivitas berkaitan dengan satu record tertentu.
                'referensi_id' => $context['referensi_id'] ?? null,
                // Menyimpan deskripsi manusiawi agar isi log lebih mudah dibaca.
                'deskripsi' => $context['deskripsi'] ?? null,
                // Menyimpan alamat IP peminta, atau localhost sebagai fallback aman.
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                // Menyimpan user agent browser dengan pembatasan panjang sesuai kolom database.
                'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'Native PHP App'), 0, 65535),
            ]
        );
    // Jika logging ke database gagal, aplikasi tetap berjalan dan error ditulis ke file lokal.
    } catch (Throwable $exception) {
        // Menyusun satu baris log teks yang berisi timestamp dan pesan error.
        $line = sprintf("[%s] %s\n", date('Y-m-d H:i:s'), $exception->getMessage());
        // Memastikan folder log sudah tersedia sebelum mencoba menulis file.
        ensure_upload_directories();
        // Menambahkan pesan error logger ke file log lokal tanpa menimpa isi sebelumnya.
        file_put_contents(LOG_PATH . '/activity-error.log', $line, FILE_APPEND);
    }
}
