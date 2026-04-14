<?php

// Mengaktifkan mode pengetikan ketat untuk helper autentikasi.
declare(strict_types=1);

// Menyimpan identitas user ke session setelah proses login berhasil.
function login_user(array $user, bool $regenerate = false): void
{
    // Melakukan regenerasi session ID bila diminta untuk mencegah session fixation.
    if ($regenerate) {
        session_regenerate_id(true);
    }

    // Menyimpan data inti user yang diperlukan selama session aktif.
    $_SESSION['auth_user'] = [
        // Menyimpan ID user dalam format integer.
        'id' => (int) $user['id'],
        // Menyimpan username login user.
        'username' => $user['username'],
        // Menyimpan nama tampilan yang akan ditunjukkan di antarmuka.
        'display_name' => $user['nama_tampil'],
        // Menyimpan kode role untuk pemeriksaan izin.
        'role_code' => $user['role_kode'],
        // Menyimpan nama role yang lebih ramah dibaca manusia.
        'role_name' => $user['role_nama'],
        // Menyimpan relasi ID guru jika user terkait entitas guru.
        'guru_id' => $user['guru_id'] !== null ? (int) $user['guru_id'] : null,
        // Menyimpan relasi ID siswa jika user terkait entitas siswa.
        'siswa_id' => $user['siswa_id'] !== null ? (int) $user['siswa_id'] : null,
        // Menyimpan status aktif akun untuk referensi pemeriksaan lanjutan.
        'is_active' => (int) $user['is_active'],
    ];
}

// Mencoba melakukan login berdasarkan username dan password yang diberikan.
function attempt_login(string $username, string $password): bool
{
    // Mengambil data user beserta role dan relasi guru/siswa berdasarkan username.
    $user = db_one(
        'SELECT u.*, r.kode AS role_kode, r.nama AS role_nama, g.id AS guru_id, s.id AS siswa_id
         FROM users u
         JOIN roles r ON r.id = u.role_id
         LEFT JOIN guru g ON g.user_id = u.id
         LEFT JOIN siswa s ON s.user_id = u.id
         WHERE u.username = ?
         LIMIT 1',
        [$username]
    );

    // Menolak login jika user tidak ditemukan atau akun sedang tidak aktif.
    if ($user === null || !(bool) $user['is_active']) {
        return false;
    }

    // Memverifikasi password plaintext terhadap hash yang tersimpan di database.
    if (!password_verify($password, $user['password_hash'])) {
        return false;
    }

    // Menyimpan user ke session dan meregenerasi session ID setelah login sukses.
    login_user($user, true);
    // Menulis aktivitas login ke tabel log untuk kebutuhan audit.
    log_activity('login', 'auth', [
        'user_id' => (int) $user['id'],
        'guru_id' => $user['guru_id'] !== null ? (int) $user['guru_id'] : null,
        'referensi_tabel' => 'users',
        'referensi_id' => (int) $user['id'],
        'deskripsi' => sprintf('%s login ke sistem.', $user['nama_tampil']),
    ]);

    // Mengembalikan nilai true untuk menandai bahwa login berhasil.
    return true;
}

// Menyegarkan data user di session agar perubahan role atau status aktif langsung tercermin.
function refresh_auth_user(): void
{
    // Mengambil user aktif dari session.
    $user = current_user();

    // Jika session belum berisi user, tidak ada yang perlu disegarkan.
    if ($user === null) {
        return;
    }

    // Mengambil ulang data user terbaru dari database berdasarkan ID session saat ini.
    $freshUser = db_one(
        'SELECT u.*, r.kode AS role_kode, r.nama AS role_nama, g.id AS guru_id, s.id AS siswa_id
         FROM users u
         JOIN roles r ON r.id = u.role_id
         LEFT JOIN guru g ON g.user_id = u.id
         LEFT JOIN siswa s ON s.user_id = u.id
         WHERE u.id = ?',
        [$user['id']]
    );

    // Jika user hilang atau dinonaktifkan, paksa logout tanpa mencatat log logout tambahan.
    if ($freshUser === null || !(bool) $freshUser['is_active']) {
        logout_user(false);
        return;
    }

    // Perbarui session memakai data user yang paling baru.
    login_user($freshUser);
}

// Menghapus session autentikasi user dan opsional mencatat aktivitas logout.
function logout_user(bool $withLog = true): void
{
    // Mengambil data user aktif sebelum session dihapus.
    $user = current_user();

    // Jika diminta, tulis aktivitas logout selama data user masih tersedia.
    if ($withLog && $user !== null) {
        log_activity('logout', 'auth', [
            'referensi_tabel' => 'users',
            'referensi_id' => $user['id'],
            'deskripsi' => sprintf('%s logout dari sistem.', $user['display_name']),
        ]);
    }

    // Mengosongkan seluruh isi session saat ini.
    $_SESSION = [];

    // Jika aplikasi menggunakan cookie untuk session, hapus juga cookie tersebut dari browser.
    if (ini_get('session.use_cookies')) {
        // Mengambil parameter cookie session aktif agar penghapusannya memakai konfigurasi yang sama.
        $params = session_get_cookie_params();
        // Menetapkan cookie session kedaluwarsa di masa lalu agar browser menghapusnya.
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    // Menghancurkan session di sisi server.
    session_destroy();
}

// Mengizinkan akses hanya bagi pengunjung yang belum login.
function require_guest(): void
{
    // Jika user sudah login, arahkan ke dashboard agar tidak kembali ke halaman tamu.
    if (current_user() !== null) {
        redirect_to(route_url('dashboard'));
    }
}

// Mengizinkan akses hanya bagi user yang sudah login.
function require_auth(): void
{
    // Jika belum ada user di session, simpan pesan error dan arahkan ke halaman login.
    if (current_user() === null) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect_to(app_url('auth/login.php'));
    }

    // Menyegarkan session user untuk memastikan data izin dan status selalu mutakhir.
    refresh_auth_user();
}
