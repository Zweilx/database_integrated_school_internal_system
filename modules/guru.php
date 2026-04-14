<?php

// Mengaktifkan mode pengetikan ketat untuk modul data guru.
declare(strict_types=1);

// Menetapkan judul halaman modul guru.
$pageTitle = 'Data Guru';
// Menandai menu guru sebagai menu aktif di sidebar.
$activeMenu = 'guru';
// Mengambil aksi yang diminta dari query string, default ke daftar.
$action = request_string('action', 'list');
// Mengambil ID guru target bila tersedia.
$guruId = request_int('id');
// Mengambil kata kunci pencarian daftar guru.
$search = request_string('q', '');
// Menyediakan wadah error validasi form.
$errors = [];

// Menyediakan wadah record guru yang sedang diedit.
$guruRecord = null;
if (in_array($action, ['edit'], true) && $guruId !== null) {
    $guruRecord = db_one(
        'SELECT guru.*, users.username, users.nama_tampil, roles.nama AS role_nama, roles.kode AS role_kode
         FROM guru
         JOIN users ON users.id = guru.user_id
         JOIN roles ON roles.id = users.role_id
         WHERE guru.id = ?',
        [$guruId]
    );

    // Jika record guru tidak ditemukan, tampilkan halaman 404.
    if ($guruRecord === null) {
        include BASE_PATH . '/pages/not_found.php';
        return;
    }
}

// Menangani submit form create dan edit melalui request POST.
if (is_post()) {
    // Memastikan submit form membawa token CSRF yang sah.
    require_csrf();

    // Mengambil data input utama dari form guru.
    $userId = request_int('user_id');
    $kodeGuru = (string) request_string('kode_guru', '');
    $nama = (string) request_string('nama', '');
    $jabatan = (string) request_string('jabatan', '');
    $telp = request_string('telp', '');

    // Cabang ini menangani pembuatan data guru baru.
    if ($action === 'create') {
        $errors = validate_required(
            ['user_id' => $userId, 'kode_guru' => $kodeGuru, 'nama' => $nama, 'jabatan' => $jabatan],
            ['user_id' => 'User', 'kode_guru' => 'Kode guru', 'nama' => 'Nama', 'jabatan' => 'Jabatan']
        );

        // Pastikan satu akun user tidak dihubungkan ke lebih dari satu record guru.
        if ((int) db_value('SELECT COUNT(*) FROM guru WHERE user_id = ?', [$userId]) > 0) {
            $errors['user_id'] = 'User tersebut sudah terhubung ke data guru.';
        }

        // Pastikan kode guru unik di tabel guru.
        if ((int) db_value('SELECT COUNT(*) FROM guru WHERE kode_guru = ?', [$kodeGuru]) > 0) {
            $errors['kode_guru'] = 'Kode guru sudah digunakan.';
        }

        // Jika validasi lolos, simpan data guru baru.
        if ($errors === []) {
            db_execute(
                'INSERT INTO guru (user_id, kode_guru, nama, jabatan, telp) VALUES (?, ?, ?, ?, ?)',
                [$userId, $kodeGuru, $nama, $jabatan, $telp !== '' ? $telp : null]
            );

            // Samakan nama tampil akun user dengan nama guru yang baru dibuat.
            sync_user_display_name($userId, $nama);

            // Tampilkan notifikasi sukses lalu kembali ke daftar guru.
            flash('success', 'Data guru berhasil ditambahkan.');
            redirect_to(route_url('guru'));
        }
    }

    // Cabang ini menangani edit dan hapus data guru yang sudah ada.
    if ($action === 'edit' && $guruRecord !== null) {
        $subAction = request_string('subaction', 'save');

        // Menyimpan perubahan data guru.
        if ($subAction === 'save') {
            $errors = validate_required(
                ['kode_guru' => $kodeGuru, 'nama' => $nama, 'jabatan' => $jabatan],
                ['kode_guru' => 'Kode guru', 'nama' => 'Nama', 'jabatan' => 'Jabatan']
            );

            // Pastikan kode guru baru tidak bentrok dengan record lain.
            if ((int) db_value('SELECT COUNT(*) FROM guru WHERE kode_guru = ? AND id != ?', [$kodeGuru, $guruRecord['id']]) > 0) {
                $errors['kode_guru'] = 'Kode guru sudah digunakan.';
            }

            // Jika validasi sukses, perbarui data guru.
            if ($errors === []) {
                db_execute(
                    'UPDATE guru SET kode_guru = ?, nama = ?, jabatan = ?, telp = ? WHERE id = ?',
                    [$kodeGuru, $nama, $jabatan, $telp !== '' ? $telp : null, $guruRecord['id']]
                );

                // Sinkronkan nama tampil akun user setelah nama guru diperbarui.
                sync_user_display_name((int) $guruRecord['user_id'], $nama);

                // Tampilkan pesan sukses lalu tetap di halaman edit record ini.
                flash('success', 'Data guru berhasil diperbarui.');
                redirect_to(route_url('guru', ['action' => 'edit', 'id' => (int) $guruRecord['id']]));
            }
        }

        // Menghapus data guru jika diminta dari panel hapus.
        if ($subAction === 'delete') {
            try {
                db_execute('DELETE FROM guru WHERE id = ?', [$guruRecord['id']]);
                flash('success', 'Data guru berhasil dihapus.');
                redirect_to(route_url('guru'));
            } catch (Throwable $exception) {
                flash('error', 'Data guru tidak dapat dihapus karena masih dipakai pada data lain.');
                redirect_to(route_url('guru', ['action' => 'edit', 'id' => (int) $guruRecord['id']]));
            }
        }
    }
}

// Mengambil akun user yang masih bisa dihubungkan ke data guru baru.
$availableUsers = db_all(
    'SELECT users.id, users.username, users.nama_tampil, roles.nama AS role_nama
     FROM users
     JOIN roles ON roles.id = users.role_id
     LEFT JOIN guru ON guru.user_id = users.id
     WHERE roles.kode IN ("kepala_sekolah", "manajemen", "guru") AND guru.id IS NULL
     ORDER BY users.nama_tampil ASC'
);

// Mengambil daftar guru untuk ditampilkan di tabel beserta dukungan pencarian.
$guruRows = db_all(
    'SELECT guru.*, users.username, roles.nama AS role_nama
     FROM guru
     JOIN users ON users.id = guru.user_id
     JOIN roles ON roles.id = users.role_id
     WHERE (? = "" OR guru.nama LIKE CONCAT("%", ?, "%") OR guru.kode_guru LIKE CONCAT("%", ?, "%") OR users.username LIKE CONCAT("%", ?, "%"))
     ORDER BY guru.nama ASC',
    [$search, $search, $search, $search]
);

// Memuat layout aplikasi bagian atas.
include BASE_PATH . '/layouts/app_top.php';
?>
<?php // Jika sedang create atau edit, tampilkan form pengelolaan guru. ?>
<?php if ($action === 'create' || ($action === 'edit' && $guruRecord !== null)): ?>
    <section class="panel">
        <div class="panel-header">
            <h3><?= $action === 'create' ? 'Tambah data guru' : 'Edit data guru' ?></h3>
            <a class="button button-secondary small" href="<?= e(route_url('guru')) ?>">Kembali</a>
        </div>
        <!-- Form utama untuk membuat atau memperbarui data guru. -->
        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <!-- Saat create, pilih akun user yang akan dikaitkan dengan data guru. -->
            <?php if ($action === 'create'): ?>
                <div class="form-group">
                    <label for="user_id">Akun User</label>
                    <select id="user_id" name="user_id">
                        <option value="">Pilih user</option>
                        <?php foreach ($availableUsers as $availableUser): ?>
                            <option value="<?= e((string) $availableUser['id']) ?>">
                                <?= e($availableUser['nama_tampil'] . ' (@' . $availableUser['username'] . ' - ' . $availableUser['role_nama'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['user_id'])): ?><small class="form-error"><?= e($errors['user_id']) ?></small><?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Saat edit, akun user ditampilkan sebagai informasi saja. -->
                <div class="form-group">
                    <label>Akun User</label>
                    <input type="text" value="<?= e($guruRecord['nama_tampil'] . ' (@' . $guruRecord['username'] . ' - ' . $guruRecord['role_nama'] . ')') ?>" disabled>
                </div>
            <?php endif; ?>

            <!-- Field kode guru unik. -->
            <div class="form-group">
                <label for="kode_guru">Kode Guru</label>
                <input id="kode_guru" name="kode_guru" type="text" value="<?= e($guruRecord['kode_guru'] ?? '') ?>">
                <?php if (isset($errors['kode_guru'])): ?><small class="form-error"><?= e($errors['kode_guru']) ?></small><?php endif; ?>
            </div>

            <!-- Field nama lengkap guru. -->
            <div class="form-group">
                <label for="nama">Nama</label>
                <input id="nama" name="nama" type="text" value="<?= e($guruRecord['nama'] ?? '') ?>">
                <?php if (isset($errors['nama'])): ?><small class="form-error"><?= e($errors['nama']) ?></small><?php endif; ?>
            </div>

            <!-- Field jabatan guru. -->
            <div class="form-group">
                <label for="jabatan">Jabatan</label>
                <input id="jabatan" name="jabatan" type="text" value="<?= e($guruRecord['jabatan'] ?? '') ?>">
                <?php if (isset($errors['jabatan'])): ?><small class="form-error"><?= e($errors['jabatan']) ?></small><?php endif; ?>
            </div>

            <!-- Field nomor telepon yang bersifat opsional. -->
            <div class="form-group">
                <label for="telp">Telepon</label>
                <input id="telp" name="telp" type="text" value="<?= e($guruRecord['telp'] ?? '') ?>">
            </div>

            <!-- Tombol submit untuk menyimpan perubahan. -->
            <div class="form-actions">
                <button class="button button-primary" type="submit"><?= $action === 'create' ? 'Simpan' : 'Perbarui' ?></button>
            </div>
        </form>
    </section>

    <?php // Saat edit, tampilkan panel penghapusan data guru. ?>
    <?php if ($action === 'edit'): ?>
        <section class="panel">
            <div class="panel-header">
                <h3>Hapus data</h3>
            </div>
            <!-- Form hapus memakai konfirmasi browser agar tidak terpicu tanpa sengaja. -->
            <form method="post" onsubmit="return confirm('Hapus data guru ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="subaction" value="delete">
                <button class="button button-danger" type="submit">Hapus data guru</button>
            </form>
        </section>
    <?php endif; ?>
<?php // Jika tidak sedang create/edit, tampilkan daftar guru. ?>
<?php else: ?>
    <section class="panel">
        <div class="panel-header">
            <h3>Daftar guru</h3>
            <div class="panel-actions">
                <!-- Form pencarian sederhana berdasarkan nama atau kode guru. -->
                <form method="get" class="inline-form">
                    <input type="hidden" name="page" value="guru">
                    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari nama atau kode">
                    <button class="button button-secondary small" type="submit">Cari</button>
                </form>
                <a class="button button-primary small" href="<?= e(route_url('guru', ['action' => 'create'])) ?>">Tambah guru</a>
            </div>
        </div>
        <!-- Tabel utama daftar data guru. -->
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($guruRows as $item): ?>
                        <tr>
                            <td><?= e($item['kode_guru']) ?></td>
                            <td><?= e($item['nama']) ?></td>
                            <td><?= e($item['jabatan']) ?></td>
                            <td><?= e($item['username']) ?></td>
                            <td><?= e($item['role_nama']) ?></td>
                            <td><?= e($item['telp'] ?? '-') ?></td>
                            <td><a class="text-link" href="<?= e(route_url('guru', ['action' => 'edit', 'id' => (int) $item['id']])) ?>">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>
<?php // Memuat penutup layout aplikasi. ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
