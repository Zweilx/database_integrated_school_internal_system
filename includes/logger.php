<?php

declare(strict_types=1);

function log_activity(string $action, string $module, array $context = []): void
{
    $user = current_user();

    if ($user === null && !isset($context['user_id'])) {
        return;
    }

    try {
        db_execute(
            'INSERT INTO log_aktivitas (user_id, guru_id, aksi, modul, referensi_tabel, referensi_id, deskripsi, ip_address, user_agent)
             VALUES (:user_id, :guru_id, :aksi, :modul, :referensi_tabel, :referensi_id, :deskripsi, :ip_address, :user_agent)',
            [
                'user_id' => $context['user_id'] ?? $user['id'],
                'guru_id' => $context['guru_id'] ?? ($user['guru_id'] ?? null),
                'aksi' => $action,
                'modul' => $module,
                'referensi_tabel' => $context['referensi_tabel'] ?? null,
                'referensi_id' => $context['referensi_id'] ?? null,
                'deskripsi' => $context['deskripsi'] ?? null,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'Native PHP App'), 0, 65535),
            ]
        );
    } catch (Throwable $exception) {
        $line = sprintf("[%s] %s\n", date('Y-m-d H:i:s'), $exception->getMessage());
        ensure_upload_directories();
        file_put_contents(LOG_PATH . '/activity-error.log', $line, FILE_APPEND);
    }
}
