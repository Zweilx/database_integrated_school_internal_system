<?php

declare(strict_types=1);

const ROLE_KEPALA_SEKOLAH = 'kepala_sekolah';
const ROLE_MANAJEMEN = 'manajemen';
const ROLE_GURU = 'guru';
const ROLE_SISWA = 'siswa';

function current_user(): ?array
{
    return $_SESSION['auth_user'] ?? null;
}

function current_role(): ?string
{
    return current_user()['role_code'] ?? null;
}

function has_role(string|array $roles): bool
{
    $roles = (array) $roles;

    return in_array((string) current_role(), $roles, true);
}

function can_manage_users(): bool
{
    return has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]);
}

function can_view_logs(): bool
{
    return has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]);
}

function can_manage_master_data(): bool
{
    return has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]);
}

function allowed_account_roles_to_create(): array
{
    return match (current_role()) {
        ROLE_KEPALA_SEKOLAH => [ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA],
        ROLE_MANAJEMEN => [ROLE_GURU, ROLE_SISWA],
        default => [],
    };
}

function can_manage_user_role(string $targetRole): bool
{
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    if (has_role(ROLE_MANAJEMEN)) {
        return in_array($targetRole, [ROLE_GURU, ROLE_SISWA], true);
    }

    return false;
}

function can_view_siswa_id(int $siswaId): bool
{
    $user = current_user();

    if ($user === null) {
        return false;
    }

    if ($user['role_code'] === ROLE_SISWA) {
        return (int) $user['siswa_id'] === $siswaId;
    }

    return true;
}

function pelanggaran_status_options(): array
{
    return parse_db_enum('pelanggaran', 'status');
}

function allowed_pelanggaran_statuses_for_current_user(): array
{
    return match (current_role()) {
        ROLE_KEPALA_SEKOLAH => pelanggaran_status_options(),
        ROLE_MANAJEMEN => pelanggaran_status_options(),
        ROLE_GURU => ['draft', 'submitted'],
        default => [],
    };
}

function can_edit_pelanggaran(array $record): bool
{
    $role = current_role();

    if ($role === ROLE_KEPALA_SEKOLAH) {
        return true;
    }

    if ($role === ROLE_MANAJEMEN) {
        return !in_array($record['status'], ['final', 'locked'], true);
    }

    if ($role === ROLE_GURU) {
        return (int) $record['dicatat_oleh_guru_id'] === (int) (current_user()['guru_id'] ?? 0)
            && in_array($record['status'], ['draft', 'submitted'], true);
    }

    return false;
}

function can_delete_pelanggaran(array $record): bool
{
    $role = current_role();

    if ($role === ROLE_KEPALA_SEKOLAH) {
        return true;
    }

    if ($role === ROLE_MANAJEMEN) {
        return !in_array($record['status'], ['final', 'locked'], true);
    }

    if ($role === ROLE_GURU) {
        return (int) $record['dicatat_oleh_guru_id'] === (int) (current_user()['guru_id'] ?? 0)
            && in_array($record['status'], ['draft', 'submitted'], true);
    }

    return false;
}

function can_edit_tindak_lanjut(array $record): bool
{
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    if (has_role(ROLE_MANAJEMEN)) {
        return $record['status'] !== 'selesai';
    }

    if (has_role(ROLE_GURU)) {
        return (int) $record['dibuat_oleh_guru_id'] === (int) (current_user()['guru_id'] ?? 0)
            && $record['status'] !== 'selesai';
    }

    return false;
}

function can_manage_keputusan(): bool
{
    return has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]);
}

function can_edit_keputusan(array $record): bool
{
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    if (has_role(ROLE_MANAJEMEN)) {
        return !in_array($record['status'], ['final', 'locked'], true);
    }

    return false;
}

function can_delete_keputusan(array $record): bool
{
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    if (has_role(ROLE_MANAJEMEN)) {
        return !in_array($record['status'], ['final', 'locked'], true);
    }

    return false;
}

function can_manage_surat(): bool
{
    return has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU]);
}

function can_edit_surat(array $record): bool
{
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    if (has_role(ROLE_MANAJEMEN)) {
        return !in_array($record['status_surat'], ['final', 'printed'], true);
    }

    if (has_role(ROLE_GURU)) {
        return (int) $record['dibuat_oleh_guru_id'] === (int) (current_user()['guru_id'] ?? 0)
            && $record['status_surat'] === 'draft';
    }

    return false;
}

function can_delete_surat(array $record): bool
{
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    if (has_role(ROLE_MANAJEMEN)) {
        return in_array($record['status_surat'], ['draft', 'cancelled'], true);
    }

    if (has_role(ROLE_GURU)) {
        return (int) $record['dibuat_oleh_guru_id'] === (int) (current_user()['guru_id'] ?? 0)
            && $record['status_surat'] === 'draft';
    }

    return false;
}

function navigation_sections(): array
{
    return [
        'Utama' => [
            ['page' => 'dashboard', 'label' => 'Dashboard', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
        ],
        'Administrasi' => [
            ['page' => 'users', 'label' => 'Akun', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
            ['page' => 'guru', 'label' => 'Guru', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
            ['page' => 'siswa', 'label' => 'Siswa', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
        ],
        'Master Data' => [
            ['page' => 'masters', 'label' => 'Akademik', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN], 'params' => ['entity' => 'tingkat']],
            ['page' => 'masters', 'label' => 'Pelanggaran Master', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN], 'params' => ['entity' => 'kategori_pelanggaran']],
            ['page' => 'masters', 'label' => 'Profil Sekolah', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN], 'params' => ['entity' => 'profil_sekolah']],
        ],
        'Operasional' => [
            ['page' => 'pelanggaran', 'label' => 'Pelanggaran', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
            ['page' => 'tindak_lanjut', 'label' => 'Tindak Lanjut', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
            ['page' => 'keputusan', 'label' => 'Keputusan Siswa', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
            ['page' => 'surat', 'label' => 'Surat', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
        ],
        'Monitoring' => [
            ['page' => 'logs', 'label' => 'Log Aktivitas', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
        ],
    ];
}
