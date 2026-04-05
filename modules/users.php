<?php

declare(strict_types=1);

$pageTitle = 'Manajemen Akun';
$activeMenu = 'users';
$action = request_string('action', 'list');
$userId = request_int('id');
$search = request_string('q', '');

$allowedRoles = allowed_account_roles_to_create();
$allowedRolePlaceholders = implode(',', array_fill(0, count($allowedRoles), '?'));

if ($action === 'create' && !can_manage_users()) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

if ($action === 'create' && $allowedRoles === []) {
    flash('error', 'Anda tidak memiliki izin membuat akun baru.');
    redirect_to(route_url('users'));
}

$userRecord = null;
if (in_array($action, ['edit'], true) && $userId !== null) {
    $userRecord = db_one(
        'SELECT u.*, r.kode AS role_kode, r.nama AS role_nama
         FROM users u
         JOIN roles r ON r.id = u.role_id
         WHERE u.id = ?',
        [$userId]
    );

    if ($userRecord === null || !can_manage_user_role($userRecord['role_kode'])) {
        include BASE_PATH . '/pages/forbidden.php';
        return;
    }
}

if (is_post()) {
    require_csrf();

    if ($action === 'create') {
        $roleId = request_int('role_id');
        $username = (string) request_string('username', '');
        $displayName = (string) request_string('nama_tampil', '');
        $password = (string) request_string('password', '');
        $isActive = request_bool('is_active') ? 1 : 0;

        $errors = validate_required(
            ['role_id' => $roleId, 'username' => $username, 'nama_tampil' => $displayName, 'password' => $password],
            ['role_id' => 'Role', 'username' => 'Username', 'nama_tampil' => 'Nama tampil', 'password' => 'Password']
        );

        $selectedRole = db_one('SELECT * FROM roles WHERE id = ?', [$roleId]);
        if ($selectedRole === null || !in_array($selectedRole['kode'], $allowedRoles, true)) {
            $errors['role_id'] = 'Role yang dipilih tidak diizinkan.';
        }

        if (db_value('SELECT COUNT(*) FROM users WHERE username = ?', [$username]) > 0) {
            $errors['username'] = 'Username sudah digunakan.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Password minimal 8 karakter.';
        }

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

            $newId = (int) db()->lastInsertId();

            log_activity('create_account', 'users', [
                'referensi_tabel' => 'users',
                'referensi_id' => $newId,
                'deskripsi' => sprintf('%s membuat akun %s.', current_user()['display_name'], $username),
            ]);

            flash('success', 'Akun baru berhasil dibuat.');
            redirect_to(route_url('users'));
        }
    }

    if ($action === 'edit' && $userRecord !== null) {
        $subAction = request_string('subaction', 'save');

        if ($subAction === 'save') {
            $username = (string) request_string('username', '');
            $displayName = (string) request_string('nama_tampil', '');
            $isActive = request_bool('is_active') ? 1 : 0;

            $errors = validate_required(
                ['username' => $username, 'nama_tampil' => $displayName],
                ['username' => 'Username', 'nama_tampil' => 'Nama tampil']
            );

            if ((int) db_value('SELECT COUNT(*) FROM users WHERE username = ? AND id != ?', [$username, $userRecord['id']]) > 0) {
                $errors['username'] = 'Username sudah digunakan.';
            }

            if ($errors === []) {
                db_execute(
                    'UPDATE users SET username = ?, nama_tampil = ?, is_active = ? WHERE id = ?',
                    [$username, $displayName, $isActive, $userRecord['id']]
                );

                log_activity('update_account', 'users', [
                    'referensi_tabel' => 'users',
                    'referensi_id' => (int) $userRecord['id'],
                    'deskripsi' => sprintf('%s memperbarui akun %s.', current_user()['display_name'], $username),
                ]);

                if ((int) $userRecord['id'] === (int) current_user()['id']) {
                    refresh_auth_user();
                }

                flash('success', 'Akun berhasil diperbarui.');
                redirect_to(route_url('users', ['action' => 'edit', 'id' => (int) $userRecord['id']]));
            }
        }

        if ($subAction === 'reset_password') {
            $newPassword = (string) request_string('new_password', '');
            $confirmPassword = (string) request_string('confirm_password', '');
            $errors = [];

            if (strlen($newPassword) < 8) {
                $errors['new_password'] = 'Password baru minimal 8 karakter.';
            }

            if ($newPassword !== $confirmPassword) {
                $errors['confirm_password'] = 'Konfirmasi password tidak sama.';
            }

            if ($errors === []) {
                db_execute(
                    'UPDATE users SET password_hash = ? WHERE id = ?',
                    [password_hash($newPassword, PASSWORD_DEFAULT), $userRecord['id']]
                );

                log_activity('update_account', 'users', [
                    'referensi_tabel' => 'users',
                    'referensi_id' => (int) $userRecord['id'],
                    'deskripsi' => sprintf('%s mereset password akun %s.', current_user()['display_name'], $userRecord['username']),
                ]);

                flash('success', 'Password akun berhasil direset.');
                redirect_to(route_url('users', ['action' => 'edit', 'id' => (int) $userRecord['id']]));
            }
        }
    }
}

$roleRows = $allowedRoles !== []
    ? db_all("SELECT id, kode, nama FROM roles WHERE kode IN ($allowedRolePlaceholders) ORDER BY id", $allowedRoles)
    : [];

$users = db_all(
    'SELECT u.*, r.kode AS role_kode, r.nama AS role_nama, creator.nama_tampil AS creator_name
     FROM users u
     JOIN roles r ON r.id = u.role_id
     LEFT JOIN users creator ON creator.id = u.dibuat_oleh_user_id
     WHERE (? = "" OR u.username LIKE CONCAT("%", ?, "%") OR u.nama_tampil LIKE CONCAT("%", ?, "%"))
     ORDER BY u.created_at DESC',
    [$search, $search, $search]
);

include BASE_PATH . '/layouts/app_top.php';
?>
<?php if ($action === 'create' || ($action === 'edit' && $userRecord !== null)): ?>
    <section class="panel">
        <div class="panel-header">
            <h3><?= $action === 'create' ? 'Buat akun baru' : 'Edit akun' ?></h3>
            <a class="button button-secondary small" href="<?= e(route_url('users')) ?>">Kembali</a>
        </div>

        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <?php if ($action === 'edit'): ?>
                <div class="form-group">
                    <label>Role</label>
                    <input type="text" value="<?= e($userRecord['role_nama']) ?>" disabled>
                </div>
            <?php else: ?>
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

            <div class="form-group">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="<?= e($userRecord['username'] ?? '') ?>">
                <?php if (isset($errors['username'])): ?><small class="form-error"><?= e($errors['username']) ?></small><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="nama_tampil">Nama Tampil</label>
                <input id="nama_tampil" name="nama_tampil" type="text" value="<?= e($userRecord['nama_tampil'] ?? '') ?>">
                <?php if (isset($errors['nama_tampil'])): ?><small class="form-error"><?= e($errors['nama_tampil']) ?></small><?php endif; ?>
            </div>

            <?php if ($action === 'create'): ?>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password">
                    <?php if (isset($errors['password'])): ?><small class="form-error"><?= e($errors['password']) ?></small><?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="form-group checkbox-group">
                <label><input type="checkbox" name="is_active" value="1" <?= ($action === 'edit' ? ((int) $userRecord['is_active'] === 1) : true) ? 'checked' : '' ?>> Akun aktif</label>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit"><?= $action === 'create' ? 'Simpan akun' : 'Simpan perubahan' ?></button>
            </div>
        </form>
    </section>

    <?php if ($action === 'edit'): ?>
        <section class="panel">
            <div class="panel-header">
                <h3>Reset password</h3>
            </div>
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
<?php else: ?>
    <section class="panel">
        <div class="panel-header">
            <h3>Daftar akun</h3>
            <div class="panel-actions">
                <form method="get" class="inline-form">
                    <input type="hidden" name="page" value="users">
                    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari username atau nama">
                    <button class="button button-secondary small" type="submit">Cari</button>
                </form>
                <a class="button button-primary small" href="<?= e(route_url('users', ['action' => 'create'])) ?>">Buat akun</a>
            </div>
        </div>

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
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
