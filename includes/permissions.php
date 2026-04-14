<?php

// Mengaktifkan mode pengetikan ketat untuk helper otorisasi ini.
declare(strict_types=1);

// Mendefinisikan kode role kepala sekolah yang dipakai secara konsisten di seluruh aplikasi.
const ROLE_KEPALA_SEKOLAH = 'kepala_sekolah';
// Mendefinisikan kode role manajemen.
const ROLE_MANAJEMEN = 'manajemen';
// Mendefinisikan kode role guru.
const ROLE_GURU = 'guru';
// Mendefinisikan kode role siswa.
const ROLE_SISWA = 'siswa';

// Mengambil data user yang sedang login dari session.
function current_user(): ?array
{
    return $_SESSION['auth_user'] ?? null;
}

// Mengambil kode role user aktif dari session untuk keperluan otorisasi.
function current_role(): ?string
{
    return current_user()['role_code'] ?? null;
}

// Memeriksa apakah role user aktif termasuk dalam satu atau beberapa role yang diizinkan.
function has_role(string|array $roles): bool
{
    // Memastikan input selalu menjadi array agar logika pemeriksaan seragam.
    $roles = (array) $roles;

    // Membandingkan role aktif terhadap daftar role target secara ketat.
    return in_array((string) current_role(), $roles, true);
}

// Menentukan apakah user aktif boleh mengelola akun pengguna.
function can_manage_users(): bool
{
    return has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]);
}

// Menentukan apakah user aktif boleh melihat log aktivitas.
function can_view_logs(): bool
{
    return has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]);
}

// Menentukan apakah user aktif boleh mengelola master data.
function can_manage_master_data(): bool
{
    return has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]);
}

// Menentukan role apa saja yang boleh dibuat oleh user aktif saat menambah akun baru.
function allowed_account_roles_to_create(): array
{
    return match (current_role()) {
        // Kepala sekolah boleh membuat akun manajemen, guru, dan siswa.
        ROLE_KEPALA_SEKOLAH => [ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA],
        // Manajemen hanya boleh membuat akun guru dan siswa.
        ROLE_MANAJEMEN => [ROLE_GURU, ROLE_SISWA],
        // Role lain tidak memiliki hak membuat akun.
        default => [],
    };
}

// Menentukan apakah user aktif boleh mengelola akun dengan role target tertentu.
function can_manage_user_role(string $targetRole): bool
{
    // Kepala sekolah boleh mengelola seluruh role.
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    // Manajemen hanya boleh mengelola akun guru dan siswa.
    if (has_role(ROLE_MANAJEMEN)) {
        return in_array($targetRole, [ROLE_GURU, ROLE_SISWA], true);
    }

    // Selain dua role di atas dianggap tidak memiliki hak mengelola role target.
    return false;
}

// Menentukan apakah user aktif boleh melihat data siswa tertentu.
function can_view_siswa_id(int $siswaId): bool
{
    // Mengambil informasi user aktif untuk pemeriksaan kepemilikan data.
    $user = current_user();

    // Jika belum login maka akses ke data siswa ditolak.
    if ($user === null) {
        return false;
    }

    // Jika role user adalah siswa, batasi akses hanya pada record siswa miliknya sendiri.
    if ($user['role_code'] === ROLE_SISWA) {
        return (int) $user['siswa_id'] === $siswaId;
    }

    // Role selain siswa boleh melihat data siswa sesuai aturan modul masing-masing.
    return true;
}

// Mengambil semua opsi status pelanggaran langsung dari definisi ENUM database.
function pelanggaran_status_options(): array
{
    return parse_db_enum('pelanggaran', 'status');
}

// Menentukan status pelanggaran mana saja yang boleh dipakai user aktif.
function allowed_pelanggaran_statuses_for_current_user(): array
{
    return match (current_role()) {
        // Kepala sekolah boleh memakai semua status yang ada di database.
        ROLE_KEPALA_SEKOLAH => pelanggaran_status_options(),
        // Manajemen juga boleh memakai semua status.
        ROLE_MANAJEMEN => pelanggaran_status_options(),
        // Guru dibatasi pada status draft dan submitted.
        ROLE_GURU => ['draft', 'submitted'],
        // Role lainnya tidak diberi opsi perubahan status.
        default => [],
    };
}

// Menentukan apakah record pelanggaran boleh diedit oleh user aktif.
function can_edit_pelanggaran(array $record): bool
{
    // Menyimpan role aktif agar pembacaan kondisi berikutnya lebih ringkas.
    $role = current_role();

    // Kepala sekolah boleh mengedit semua data pelanggaran.
    if ($role === ROLE_KEPALA_SEKOLAH) {
        return true;
    }

    // Manajemen boleh mengedit selama status belum final atau terkunci.
    if ($role === ROLE_MANAJEMEN) {
        return !in_array($record['status'], ['final', 'locked'], true);
    }

    // Guru hanya boleh mengedit pelanggaran yang ia catat sendiri dan masih dalam status yang dapat diubah.
    if ($role === ROLE_GURU) {
        return (int) $record['dicatat_oleh_guru_id'] === (int) (current_user()['guru_id'] ?? 0)
            && in_array($record['status'], ['draft', 'submitted'], true);
    }

    // Role lain tidak memiliki hak edit pelanggaran.
    return false;
}

// Menentukan apakah record pelanggaran boleh dihapus oleh user aktif.
function can_delete_pelanggaran(array $record): bool
{
    // Menyimpan role aktif agar evaluasi izin lebih mudah dibaca.
    $role = current_role();

    // Kepala sekolah boleh menghapus semua pelanggaran.
    if ($role === ROLE_KEPALA_SEKOLAH) {
        return true;
    }

    // Manajemen boleh menghapus data yang belum final atau belum dikunci.
    if ($role === ROLE_MANAJEMEN) {
        return !in_array($record['status'], ['final', 'locked'], true);
    }

    // Guru hanya boleh menghapus data buatannya sendiri yang masih berstatus awal.
    if ($role === ROLE_GURU) {
        return (int) $record['dicatat_oleh_guru_id'] === (int) (current_user()['guru_id'] ?? 0)
            && in_array($record['status'], ['draft', 'submitted'], true);
    }

    // Role lain tidak diberi hak hapus.
    return false;
}

// Menentukan apakah record tindak lanjut boleh diedit oleh user aktif.
function can_edit_tindak_lanjut(array $record): bool
{
    // Kepala sekolah boleh mengedit seluruh tindak lanjut.
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    // Manajemen boleh mengedit selama tindak lanjut belum selesai.
    if (has_role(ROLE_MANAJEMEN)) {
        return $record['status'] !== 'selesai';
    }

    // Guru hanya boleh mengedit tindak lanjut yang ia buat sendiri dan belum selesai.
    if (has_role(ROLE_GURU)) {
        return (int) $record['dibuat_oleh_guru_id'] === (int) (current_user()['guru_id'] ?? 0)
            && $record['status'] !== 'selesai';
    }

    // Role lain tidak memiliki hak edit tindak lanjut.
    return false;
}

// Menentukan apakah user aktif termasuk peran yang boleh mengelola keputusan siswa.
function can_manage_keputusan(): bool
{
    return has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]);
}

// Menentukan apakah record keputusan boleh diedit oleh user aktif.
function can_edit_keputusan(array $record): bool
{
    // Kepala sekolah boleh mengedit semua keputusan.
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    // Manajemen boleh mengedit keputusan yang belum final atau terkunci.
    if (has_role(ROLE_MANAJEMEN)) {
        return !in_array($record['status'], ['final', 'locked'], true);
    }

    // Selain itu tidak boleh mengedit keputusan.
    return false;
}

// Menentukan apakah record keputusan boleh dihapus oleh user aktif.
function can_delete_keputusan(array $record): bool
{
    // Kepala sekolah boleh menghapus semua keputusan.
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    // Manajemen boleh menghapus keputusan yang belum final atau terkunci.
    if (has_role(ROLE_MANAJEMEN)) {
        return !in_array($record['status'], ['final', 'locked'], true);
    }

    // Role lain tidak boleh menghapus keputusan.
    return false;
}

// Menentukan apakah user aktif termasuk peran yang boleh mengelola surat.
function can_manage_surat(): bool
{
    return has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU]);
}

// Menentukan apakah surat tertentu boleh diedit oleh user aktif.
function can_edit_surat(array $record): bool
{
    // Kepala sekolah boleh mengedit semua surat.
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    // Manajemen boleh mengedit surat yang belum final dan belum dicetak.
    if (has_role(ROLE_MANAJEMEN)) {
        return !in_array($record['status_surat'], ['final', 'printed'], true);
    }

    // Guru hanya boleh mengedit surat draft yang ia buat sendiri.
    if (has_role(ROLE_GURU)) {
        return (int) $record['dibuat_oleh_guru_id'] === (int) (current_user()['guru_id'] ?? 0)
            && $record['status_surat'] === 'draft';
    }

    // Role lain tidak boleh mengedit surat.
    return false;
}

// Menentukan apakah surat tertentu boleh dihapus oleh user aktif.
function can_delete_surat(array $record): bool
{
    // Kepala sekolah boleh menghapus semua surat.
    if (has_role(ROLE_KEPALA_SEKOLAH)) {
        return true;
    }

    // Manajemen hanya boleh menghapus surat draft atau surat yang dibatalkan.
    if (has_role(ROLE_MANAJEMEN)) {
        return in_array($record['status_surat'], ['draft', 'cancelled'], true);
    }

    // Guru hanya boleh menghapus surat draft yang ia buat sendiri.
    if (has_role(ROLE_GURU)) {
        return (int) $record['dibuat_oleh_guru_id'] === (int) (current_user()['guru_id'] ?? 0)
            && $record['status_surat'] === 'draft';
    }

    // Role lain tidak diberi hak hapus surat.
    return false;
}

// Menyusun struktur menu navigasi berdasarkan kelompok halaman dan role yang boleh melihatnya.
function navigation_sections(): array
{
    return [
        // Bagian menu utama yang selalu menampilkan dashboard.
        'Utama' => [
            ['page' => 'dashboard', 'label' => 'Dashboard', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
        ],
        // Bagian administrasi untuk pengelolaan akun, guru, dan siswa.
        'Administrasi' => [
            ['page' => 'users', 'label' => 'Akun', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
            ['page' => 'guru', 'label' => 'Guru', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
            ['page' => 'siswa', 'label' => 'Siswa', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
        ],
        // Bagian master data untuk konfigurasi dasar akademik dan profil sekolah.
        'Master Data' => [
            ['page' => 'masters', 'label' => 'Akademik', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN], 'params' => ['entity' => 'tingkat']],
            ['page' => 'masters', 'label' => 'Pelanggaran Master', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN], 'params' => ['entity' => 'kategori_pelanggaran']],
            ['page' => 'masters', 'label' => 'Profil Sekolah', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN], 'params' => ['entity' => 'profil_sekolah']],
        ],
        // Bagian operasional untuk proses inti penanganan pelanggaran hingga surat.
        'Operasional' => [
            ['page' => 'pelanggaran', 'label' => 'Pelanggaran', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
            ['page' => 'tindak_lanjut', 'label' => 'Tindak Lanjut', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
            ['page' => 'keputusan', 'label' => 'Keputusan Siswa', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
            ['page' => 'surat', 'label' => 'Surat', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
        ],
        // Bagian monitoring untuk akses audit aktivitas pengguna.
        'Monitoring' => [
            ['page' => 'logs', 'label' => 'Log Aktivitas', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
        ],
    ];
}
