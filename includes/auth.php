<?php

declare(strict_types=1);

function login_user(array $user, bool $regenerate = false): void
{
    if ($regenerate) {
        session_regenerate_id(true);
    }

    $_SESSION['auth_user'] = [
        'id' => (int) $user['id'],
        'username' => $user['username'],
        'display_name' => $user['nama_tampil'],
        'role_code' => $user['role_kode'],
        'role_name' => $user['role_nama'],
        'guru_id' => $user['guru_id'] !== null ? (int) $user['guru_id'] : null,
        'siswa_id' => $user['siswa_id'] !== null ? (int) $user['siswa_id'] : null,
        'is_active' => (int) $user['is_active'],
    ];
}

function attempt_login(string $username, string $password): bool
{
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

    if ($user === null || !(bool) $user['is_active']) {
        return false;
    }

    if (!password_verify($password, $user['password_hash'])) {
        return false;
    }

    login_user($user, true);
    log_activity('login', 'auth', [
        'user_id' => (int) $user['id'],
        'guru_id' => $user['guru_id'] !== null ? (int) $user['guru_id'] : null,
        'referensi_tabel' => 'users',
        'referensi_id' => (int) $user['id'],
        'deskripsi' => sprintf('%s login ke sistem.', $user['nama_tampil']),
    ]);

    return true;
}

function refresh_auth_user(): void
{
    $user = current_user();

    if ($user === null) {
        return;
    }

    $freshUser = db_one(
        'SELECT u.*, r.kode AS role_kode, r.nama AS role_nama, g.id AS guru_id, s.id AS siswa_id
         FROM users u
         JOIN roles r ON r.id = u.role_id
         LEFT JOIN guru g ON g.user_id = u.id
         LEFT JOIN siswa s ON s.user_id = u.id
         WHERE u.id = ?',
        [$user['id']]
    );

    if ($freshUser === null || !(bool) $freshUser['is_active']) {
        logout_user(false);
        return;
    }

    login_user($freshUser);
}

function logout_user(bool $withLog = true): void
{
    $user = current_user();

    if ($withLog && $user !== null) {
        log_activity('logout', 'auth', [
            'referensi_tabel' => 'users',
            'referensi_id' => $user['id'],
            'deskripsi' => sprintf('%s logout dari sistem.', $user['display_name']),
        ]);
    }

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

function require_guest(): void
{
    if (current_user() !== null) {
        redirect_to(route_url('dashboard'));
    }
}

function require_auth(): void
{
    if (current_user() === null) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect_to(app_url('auth/login.php'));
    }

    refresh_auth_user();
}
