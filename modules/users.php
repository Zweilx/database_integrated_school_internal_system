<?php

// Mengaktifkan mode pengetikan ketat untuk modul manajemen akun.
declare(strict_types=1);

// Menetapkan judul halaman modul akun.
$pageTitle = 'Manajemen Akun';
// Menandai menu akun sebagai menu aktif.
$activeMenu = 'users';
// Mengambil aksi yang diminta dari query string, default ke daftar akun.
$action = request_string('action', 'list');
// Mengambil ID user target bila ada aksi yang membutuhkan record tertentu.
$userId = request_int('id');
// Mengambil kata kunci pencarian daftar akun.
$search = request_string('q', '');

// Mengambil daftar role yang boleh dibuat oleh user aktif.
$allowedRoles = allowed_account_roles_to_create();
// Menyusun placeholder tanda tanya untuk query IN secara dinamis.
$allowedRolePlaceholders = implode(',', array_fill(0, count($allowedRoles), '?'));

// Jika user memaksa membuka form create tanpa izin, tampilkan halaman forbidden.
if ($action === 'create' && !can_manage_users()) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

// Jika role aktif tidak punya hak membuat akun apa pun, batalkan aksi create.
if ($action === 'create' && $allowedRoles === []) {
    flash('error', 'Anda tidak memiliki izin membuat akun baru.');
    redirect_to(route_url('users'));
}

// Menyediakan wadah untuk record user yang akan diedit.
$userRecord = null;
// Jika aksi adalah edit dan ID tersedia, ambil data user target dari database.
if (in_array($action, ['edit'], true) && $userId !== null) {
    $userRecord = db_one(
        'SELECT u.*, r.kode AS role_kode, r.nama AS role_nama
         FROM users u
         JOIN roles r ON r.id = u.role_id
         WHERE u.id = ?',
        [$userId]
    );

    // Tolak akses bila record tidak ditemukan atau role target tidak boleh dikelola user aktif.
    if ($userRecord === null || !can_manage_user_role($userRecord['role_kode'])) {
        include BASE_PATH . '/pages/forbidden.php';
        return;
    }
}

// Menangani submit form create atau edit ketika request datang melalui POST.
if (is_post()) {
    // Memastikan seluruh submit form dilindungi token CSRF yang valid.
    require_csrf();

    // Cabang ini menangani pembuatan akun baru.
    if ($action === 'create') {
        // Mengambil nilai role dari form.
        $roleId = request_int('role_id');
        // Mengambil username baru dari form.
        $username = (string) request_string('username', '');
        // Mengambil nama tampil baru dari form.
        $displayName = (string) request_string('nama_tampil', '');
        // Mengambil password baru dari form.
        $password = (string) request_string('password', '');
        // Menerjemahkan checkbox aktif menjadi nilai integer 1 atau 0.
        $isActive = request_bool('is_active') ? 1 : 0;

        // Menjalankan validasi wajib isi untuk field inti pembuatan akun.
        $errors = validate_required(
            ['role_id' => $roleId, 'username' => $username, 'nama_tampil' => $displayName, 'password' => $password],
            ['role_id' => 'Role', 'username' => 'Username', 'nama_tampil' => 'Nama tampil', 'password' => 'Password']
        );

        // Mengambil role yang dipilih lalu memastikan role itu memang boleh dibuat.
        $selectedRole = db_one('SELECT * FROM roles WHERE id = ?', [$roleId]);
        if ($selectedRole === null || !in_array($selectedRole['kode'], $allowedRoles, true)) {
            $errors['role_id'] = 'Role yang dipilih tidak diizinkan.';
        }

        // Cegah duplikasi username agar setiap akun tetap unik.
        if (db_value('SELECT COUNT(*) FROM users WHERE username = ?', [$username]) > 0) {
            $errors['username'] = 'Username sudah digunakan.';
        }

        // Pastikan password minimal delapan karakter.
        if (strlen($password) < 8) {
            $errors['password'] = 'Password minimal 8 karakter.';
        }

        // Jika semua validasi lolos, simpan akun baru ke database.
        if ($errors === []) {
            db_execute(
                'INSERT INTO users (role_id, username, password_hash, nama_tampil, is_active, dibuat_oleh_user_id)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [
                    $roleId,
                    $username,
                    password_hash($password, PASSWORD_DEFAULT),
                    $displayName,
                    $isActive,
                    current_user()['id'],
                ]
            );

            // Mengambil ID akun baru yang barusan dibuat.
            $newId = (int) db()->lastInsertId();

            // Mencatat aktivitas pembuatan akun ke log.
            log_activity('create_account', 'users', [
                'referensi_tabel' => 'users',
                'referensi_id' => $newId,
                'deskripsi' => sprintf('%s membuat akun %s.', current_user()['display_name'], $username),
            ]);

            // Menampilkan notifikasi sukses lalu kembali ke daftar akun.
            flash('success', 'Akun baru berhasil dibuat.');
            redirect_to(route_url('users'));
        }
    }

    // Cabang ini menangani perubahan akun yang sudah ada.
    if ($action === 'edit' && $userRecord !== null) {
        // Mengambil subaksi form edit, baik save maupun reset_password.
        $subAction = request_string('subaction', 'save');

        // Menyimpan perubahan data umum akun.
        if ($subAction === 'save') {
            $username = (string) request_string('username', '');
            $displayName = (string) request_string('nama_tampil', '');
            $isActive = request_bool('is_active') ? 1 : 0;

            // Validasi field wajib untuk pembaruan akun.
            $errors = validate_required(
                ['username' => $username, 'nama_tampil' => $displayName],
                ['username' => 'Username', 'nama_tampil' => 'Nama tampil']
            );

            // Pastikan username baru tidak dipakai user lain.
            if ((int) db_value('SELECT COUNT(*) FROM users WHERE username = ? AND id != ?', [$username, $userRecord['id']]) > 0) {
                $errors['username'] = 'Username sudah digunakan.';
            }

            // Jika validasi lolos, simpan pembaruan akun.
            if ($errors === []) {
                db_execute(
                    'UPDATE users SET username = ?, nama_tampil = ?, is_active = ? WHERE id = ?',
                    [$username, $displayName, $isActive, $userRecord['id']]
                );

                // Catat perubahan akun ke log aktivitas.
                log_activity('update_account', 'users', [
                    'referensi_tabel' => 'users',
                    'referensi_id' => (int) $userRecord['id'],
                    'deskripsi' => sprintf('%s memperbarui akun %s.', current_user()['display_name'], $username),
                ]);

                // Jika user mengedit akunnya sendiri, segarkan session agar nama/username baru langsung aktif.
                if ((int) $userRecord['id'] === (int) current_user()['id']) {
                    refresh_auth_user();
                }

                // Tampilkan notifikasi sukses lalu tetap di halaman edit akun tersebut.
                flash('success', 'Akun berhasil diperbarui.');
                redirect_to(route_url('users', ['action' => 'edit', 'id' => (int) $userRecord['id']]));
            }
        }

        // Menangani reset password akun dari halaman edit.
        if ($subAction === 'reset_password') {
            $newPassword = (string) request_string('new_password', '');
            $confirmPassword = (string) request_string('confirm_password', '');
            // Mulai dengan daftar error kosong khusus reset password.
            $errors = [];

            // Pastikan password baru memenuhi panjang minimum.
            if (strlen($newPassword) < 8) {
                $errors['new_password'] = 'Password baru minimal 8 karakter.';
            }

            // Pastikan konfirmasi password sama persis dengan password baru.
            if ($newPassword !== $confirmPassword) {
                $errors['confirm_password'] = 'Konfirmasi password tidak sama.';
            }

            // Jika validasi sukses, simpan hash password baru ke database.
            if ($errors === []) {
                db_execute(
                    'UPDATE users SET password_hash = ? WHERE id = ?',
                    [password_hash($newPassword, PASSWORD_DEFAULT), $userRecord['id']]
                );

                // Catat aktivitas reset password ke log.
                log_activity('update_account', 'users', [
                    'referensi_tabel' => 'users',
                    'referensi_id' => (int) $userRecord['id'],
                    'deskripsi' => sprintf('%s mereset password akun %s.', current_user()['display_name'], $userRecord['username']),
                ]);

                // Tampilkan notifikasi sukses lalu tetap di halaman edit akun.
                flash('success', 'Password akun berhasil direset.');
                redirect_to(route_url('users', ['action' => 'edit', 'id' => (int) $userRecord['id']]));
            }
        }
    }
}

// Mengambil daftar role yang boleh tampil pada form create.
$roleRows = $allowedRoles !== []
    ? db_all("SELECT id, kode, nama FROM roles WHERE kode IN ($allowedRolePlaceholders) ORDER BY id", $allowedRoles)
    : [];

// Mengambil daftar akun untuk tampilan tabel, sekaligus mendukung pencarian username atau nama tampil.
$users = db_all(
    'SELECT u.*, r.kode AS role_kode, r.nama AS role_nama, creator.nama_tampil AS creator_name
     FROM users u
     JOIN roles r ON r.id = u.role_id
     LEFT JOIN users creator ON creator.id = u.dibuat_oleh_user_id
     WHERE (? = "" OR u.username LIKE CONCAT("%", ?, "%") OR u.nama_tampil LIKE CONCAT("%", ?, "%"))
     ORDER BY u.created_at DESC',
    [$search, $search, $search]
);

// Memuat layout aplikasi sebelum isi modul dirender.
include BASE_PATH . '/layouts/app_top.php';
?>
<?php // Jika aksi create atau edit aktif, tampilkan form pengelolaan akun. ?>
<?php if ($action === 'create' || ($action === 'edit' && $userRecord !== null)): ?>
    <section class="panel">
        <div class="panel-header">
            <h3><?= $action === 'create' ? 'Buat akun baru' : 'Edit akun' ?></h3>
            <a class="button button-secondary small" href="<?= e(route_url('users')) ?>">Kembali</a>
        </div>

        <!-- Form utama untuk membuat akun baru atau mengubah data akun yang ada. -->
        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <!-- Pada mode edit, role hanya ditampilkan sebagai informasi dan tidak dapat diubah. -->
            <?php if ($action === 'edit'): ?>
                <div class="form-group">
                    <label>Role</label>
                    <input type="text" value="<?= e($userRecord['role_nama']) ?>" disabled>
                </div>
            <?php else: ?>
                <!-- Pada mode create, pilih role yang diizinkan untuk dibuat oleh user aktif. -->
                <div class="form-group">
                    <label for="role_id">Role</label>
                    <select id="role_id" name="role_id">
                        <option value="">Pilih role</option>
                        <?php foreach ($roleRows as $roleRow): ?>
                            <option value="<?= e((string) $roleRow['id']) ?>"><?= e($roleRow['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['role_id'])): ?><small class="form-error"><?= e($errors['role_id']) ?></small><?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Field username akun. -->
            <div class="form-group">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="<?= e($userRecord['username'] ?? '') ?>">
                <?php if (isset($errors['username'])): ?><small class="form-error"><?= e($errors['username']) ?></small><?php endif; ?>
            </div>

            <!-- Field nama tampil akun. -->
            <div class="form-group">
                <label for="nama_tampil">Nama Tampil</label>
                <input id="nama_tampil" name="nama_tampil" type="text" value="<?= e($userRecord['nama_tampil'] ?? '') ?>">
                <?php if (isset($errors['nama_tampil'])): ?><small class="form-error"><?= e($errors['nama_tampil']) ?></small><?php endif; ?>
            </div>

            <!-- Field password hanya muncul saat membuat akun baru. -->
            <?php if ($action === 'create'): ?>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password">
                    <?php if (isset($errors['password'])): ?><small class="form-error"><?= e($errors['password']) ?></small><?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Checkbox untuk menandai apakah akun aktif. -->
            <div class="form-group checkbox-group">
                <label><input type="checkbox" name="is_active" value="1" <?= ($action === 'edit' ? ((int) $userRecord['is_active'] === 1) : true) ? 'checked' : '' ?>> Akun aktif</label>
            </div>

            <!-- Tombol submit untuk menyimpan data akun. -->
            <div class="form-actions">
                <button class="button button-primary" type="submit"><?= $action === 'create' ? 'Simpan akun' : 'Simpan perubahan' ?></button>
            </div>
        </form>
    </section>

    <?php // Jika sedang edit akun, tampilkan form tambahan untuk reset password. ?>
    <?php if ($action === 'edit'): ?>
        <section class="panel">
            <div class="panel-header">
                <h3>Reset password</h3>
            </div>
            <!-- Form terpisah untuk mengganti password akun target. -->
            <form method="post" class="form-grid">
                <?= csrf_field() ?>
                <input type="hidden" name="subaction" value="reset_password">
                <div class="form-group">
                    <label for="new_password">Password baru</label>
                    <input id="new_password" name="new_password" type="password">
                    <?php if (isset($errors['new_password'])): ?><small class="form-error"><?= e($errors['new_password']) ?></small><?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi password</label>
                    <input id="confirm_password" name="confirm_password" type="password">
                    <?php if (isset($errors['confirm_password'])): ?><small class="form-error"><?= e($errors['confirm_password']) ?></small><?php endif; ?>
                </div>
                <div class="form-actions">
                    <button class="button button-secondary" type="submit">Reset password</button>
                </div>
            </form>
        </section>
    <?php endif; ?>
<?php // Jika tidak sedang create atau edit, tampilkan tabel daftar akun. ?>
<?php else: ?>
    <section class="panel">
        <div class="panel-header">
            <h3>Daftar akun</h3>
            <div class="panel-actions">
                <!-- Form pencarian sederhana berdasarkan username atau nama tampil. -->
                <form method="get" class="inline-form">
                    <input type="hidden" name="page" value="users">
                    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari username atau nama">
                    <button class="button button-secondary small" type="submit">Cari</button>
                </form>
                <!-- Tombol menuju form pembuatan akun baru. -->
                <a class="button button-primary small" href="<?= e(route_url('users', ['action' => 'create'])) ?>">Buat akun</a>
            </div>
        </div>

        <!-- Tabel utama daftar akun yang dapat difilter oleh kata kunci pencarian. -->
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Nama</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Dibuat oleh</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Menampilkan setiap akun hasil query. -->
                    <?php foreach ($users as $item): ?>
                        <tr>
                            <td><?= e($item['username']) ?></td>
                            <td><?= e($item['nama_tampil']) ?></td>
                            <td><?= e($item['role_nama']) ?></td>
                            <td><span class="<?= e(badge_class((int) $item['is_active'] === 1 ? 'active' : 'cancelled')) ?>"><?= (int) $item['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?></span></td>
                            <td><?= e($item['creator_name'] ?? '-') ?></td>
                            <td><?= e(format_datetime($item['created_at'])) ?></td>
                            <td>
                                <?php if (can_manage_user_role($item['role_kode'])): ?>
                                    <a class="text-link" href="<?= e(route_url('users', ['action' => 'edit', 'id' => (int) $item['id']])) ?>">Edit</a>
                                <?php else: ?>
                                    <span class="muted">Terkunci</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>
<?php // Memuat penutup layout aplikasi setelah seluruh modul akun selesai dirender. ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
