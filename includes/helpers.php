<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function app_url(string $path = '', array $params = []): string
{
    $base = APP_BASE_URL;
    $path = ltrim($path, '/');

    if ($path === '') {
        $url = $base !== '' ? $base : '/';
    } else {
        $url = ($base !== '' ? $base : '') . '/' . $path;
    }

    if ($params !== []) {
        $url .= '?' . http_build_query($params);
    }

    return $url;
}

function route_url(string $page, array $params = []): string
{
    return app_url('index.php', array_merge(['page' => $page], $params));
}

function redirect_to(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function back_url(string $fallback = 'dashboard'): string
{
    $referrer = $_SERVER['HTTP_REFERER'] ?? '';

    if ($referrer !== '') {
        return $referrer;
    }

    if ($fallback === 'login') {
        return app_url('auth/login.php');
    }

    return route_url($fallback);
}

function db_all(string $sql, array $params = []): array
{
    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function db_one(string $sql, array $params = []): ?array
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    return $result === false ? null : $result;
}

function db_value(string $sql, array $params = [])
{
    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchColumn();
}

function db_execute(string $sql, array $params = []): bool
{
    $statement = db()->prepare($sql);

    return $statement->execute($params);
}

function db_transaction(callable $callback)
{
    $pdo = db();
    $pdo->beginTransaction();

    try {
        $result = $callback($pdo);
        $pdo->commit();

        return $result;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

function request_string(string $key, ?string $default = null): ?string
{
    $value = $_POST[$key] ?? $_GET[$key] ?? $default;

    if ($value === null) {
        return null;
    }

    return trim((string) $value);
}

function request_int(string $key, ?int $default = null): ?int
{
    $value = $_POST[$key] ?? $_GET[$key] ?? $default;

    if ($value === null || $value === '') {
        return null;
    }

    return (int) $value;
}

function request_bool(string $key): bool
{
    return isset($_POST[$key]) && ($_POST[$key] === '1' || $_POST[$key] === 'on');
}

function current_guru_id(): ?int
{
    $id = current_user()['guru_id'] ?? null;

    return $id !== null ? (int) $id : null;
}

function current_siswa_id(): ?int
{
    $id = current_user()['siswa_id'] ?? null;

    return $id !== null ? (int) $id : null;
}

function fetch_options(string $sql, array $params = []): array
{
    return db_all($sql, $params);
}

function find_role_id(string $roleCode): ?int
{
    $roleId = db_value('SELECT id FROM roles WHERE kode = ?', [$roleCode]);

    return $roleId !== false && $roleId !== null ? (int) $roleId : null;
}

function sync_user_display_name(?int $userId, string $name): void
{
    if ($userId === null) {
        return;
    }

    db_execute('UPDATE users SET nama_tampil = ? WHERE id = ?', [$name, $userId]);
}

function badge_class(string $status): string
{
    return match ($status) {
        'active', 'aktif', 'approved', 'selesai', 'printed' => 'badge badge-success',
        'draft' => 'badge badge-neutral',
        'submitted', 'proses' => 'badge badge-info',
        'final' => 'badge badge-primary',
        'locked' => 'badge badge-warning',
        'cancelled', 'dibatalkan', 'tidak_aktif', 'pindah' => 'badge badge-danger',
        'lulus' => 'badge badge-success',
        default => 'badge badge-neutral',
    };
}

function format_date(?string $value): string
{
    if ($value === null || $value === '') {
        return '-';
    }

    return date('d M Y', strtotime($value));
}

function format_datetime(?string $value): string
{
    if ($value === null || $value === '') {
        return '-';
    }

    return date('d M Y H:i', strtotime($value));
}

function format_role_name(string $roleCode): string
{
    return match ($roleCode) {
        'kepala_sekolah' => 'Kepala Sekolah',
        'manajemen' => 'Manajemen',
        'guru' => 'Guru',
        'siswa' => 'Siswa',
        default => ucwords(str_replace('_', ' ', $roleCode)),
    };
}

function parse_db_enum(string $table, string $column): array
{
    static $cache = [];
    $key = $table . '.' . $column;

    if (isset($cache[$key])) {
        return $cache[$key];
    }

    $row = db_one(
        "SELECT COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?",
        [$table, $column]
    );

    if ($row === null) {
        return [];
    }

    preg_match_all("/'([^']+)'/", (string) $row['COLUMN_TYPE'], $matches);
    $cache[$key] = $matches[1] ?? [];

    return $cache[$key];
}

function validate_required(array $data, array $fields): array
{
    $errors = [];

    foreach ($fields as $field => $label) {
        $value = $data[$field] ?? null;
        if ($value === null || $value === '') {
            $errors[$field] = $label . ' wajib diisi.';
        }
    }

    return $errors;
}

function ensure_upload_directories(): void
{
    foreach ([UPLOAD_PATH, TINDAK_LANJUT_UPLOAD_PATH, LOG_PATH] as $path) {
        if (!is_dir($path)) {
            mkdir($path, 0775, true);
        }
    }
}

function upload_tindak_lanjut_file(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload dokumen gagal diproses.');
    }

    $allowedMime = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset($allowedMime[$mime])) {
        throw new RuntimeException('Jenis file tidak didukung. Gunakan PDF, JPG, atau PNG.');
    }

    ensure_upload_directories();

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedMime[$mime];
    $destination = TINDAK_LANJUT_UPLOAD_PATH . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('File gagal disimpan.');
    }

    return $filename;
}

function delete_uploaded_file(?string $filename): void
{
    if ($filename === null || $filename === '') {
        return;
    }

    $path = TINDAK_LANJUT_UPLOAD_PATH . '/' . basename($filename);

    if (is_file($path)) {
        unlink($path);
    }
}

function active_menu(string $key, string $active): string
{
    return $key === $active ? 'is-active' : '';
}
