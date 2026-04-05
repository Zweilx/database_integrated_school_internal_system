<?php

declare(strict_types=1);

$pageTitle = 'Data Siswa';
$activeMenu = 'siswa';
$action = request_string('action', 'list');
$siswaId = request_int('id');
$search = request_string('q', '');
$errors = [];
$contactErrors = [];

if (current_role() === ROLE_SISWA) {
    $action = 'view';
    $siswaId = current_siswa_id();
}

$siswaRecord = null;
if (in_array($action, ['view', 'edit'], true) && $siswaId !== null) {
    $siswaRecord = db_one(
        'SELECT siswa.*, users.username, users.nama_tampil, kelas.nama_kelas, angkatan.nama AS angkatan_nama
         FROM siswa
         LEFT JOIN users ON users.id = siswa.user_id
         JOIN kelas ON kelas.id = siswa.kelas_id
         JOIN angkatan ON angkatan.id = siswa.angkatan_id
         WHERE siswa.id = ?',
        [$siswaId]
    );

    if ($siswaRecord === null) {
        include BASE_PATH . '/pages/not_found.php';
        return;
    }

    if (!can_view_siswa_id((int) $siswaRecord['id'])) {
        include BASE_PATH . '/pages/forbidden.php';
        return;
    }
}

if (in_array($action, ['create', 'edit'], true) && !has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN])) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

if (is_post()) {
    require_csrf();

    if ($action === 'create') {
        $userId = request_int('user_id');
        $nis = (string) request_string('nis', '');
        $nama = (string) request_string('nama', '');
        $jenisKelamin = (string) request_string('jenis_kelamin', '');
        $alamat = request_string('alamat', '');
        $status = (string) request_string('status', 'aktif');
        $kelasId = request_int('kelas_id');
        $angkatanId = request_int('angkatan_id');

        $errors = validate_required(
            ['user_id' => $userId, 'nis' => $nis, 'nama' => $nama, 'jenis_kelamin' => $jenisKelamin, 'kelas_id' => $kelasId, 'angkatan_id' => $angkatanId],
            ['user_id' => 'User', 'nis' => 'NIS', 'nama' => 'Nama', 'jenis_kelamin' => 'Jenis kelamin', 'kelas_id' => 'Kelas', 'angkatan_id' => 'Angkatan']
        );

        if ((int) db_value('SELECT COUNT(*) FROM siswa WHERE user_id = ?', [$userId]) > 0) {
            $errors['user_id'] = 'User tersebut sudah terhubung ke data siswa.';
        }

        if ((int) db_value('SELECT COUNT(*) FROM siswa WHERE nis = ?', [$nis]) > 0) {
            $errors['nis'] = 'NIS sudah digunakan.';
        }

        if (!in_array($jenisKelamin, ['L', 'P'], true)) {
            $errors['jenis_kelamin'] = 'Jenis kelamin tidak valid.';
        }

        if ($errors === []) {
            db_execute(
                'INSERT INTO siswa (user_id, nis, nama, jenis_kelamin, alamat, status, kelas_id, angkatan_id)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$userId, $nis, $nama, $jenisKelamin, $alamat !== '' ? $alamat : null, $status, $kelasId, $angkatanId]
            );

            sync_user_display_name($userId, $nama);

            flash('success', 'Data siswa berhasil ditambahkan.');
            redirect_to(route_url('siswa'));
        }
    }

    if ($action === 'edit' && $siswaRecord !== null) {
        $subAction = request_string('subaction', 'save');

        if ($subAction === 'save') {
            $nis = (string) request_string('nis', '');
            $nama = (string) request_string('nama', '');
            $jenisKelamin = (string) request_string('jenis_kelamin', '');
            $alamat = request_string('alamat', '');
            $status = (string) request_string('status', 'aktif');
            $kelasId = request_int('kelas_id');
            $angkatanId = request_int('angkatan_id');

            $errors = validate_required(
                ['nis' => $nis, 'nama' => $nama, 'jenis_kelamin' => $jenisKelamin, 'kelas_id' => $kelasId, 'angkatan_id' => $angkatanId],
                ['nis' => 'NIS', 'nama' => 'Nama', 'jenis_kelamin' => 'Jenis kelamin', 'kelas_id' => 'Kelas', 'angkatan_id' => 'Angkatan']
            );

            if ((int) db_value('SELECT COUNT(*) FROM siswa WHERE nis = ? AND id != ?', [$nis, $siswaRecord['id']]) > 0) {
                $errors['nis'] = 'NIS sudah digunakan.';
            }

            if ($errors === []) {
                db_execute(
                    'UPDATE siswa SET nis = ?, nama = ?, jenis_kelamin = ?, alamat = ?, status = ?, kelas_id = ?, angkatan_id = ? WHERE id = ?',
                    [$nis, $nama, $jenisKelamin, $alamat !== '' ? $alamat : null, $status, $kelasId, $angkatanId, $siswaRecord['id']]
                );

                sync_user_display_name($siswaRecord['user_id'] !== null ? (int) $siswaRecord['user_id'] : null, $nama);

                flash('success', 'Data siswa berhasil diperbarui.');
                redirect_to(route_url('siswa', ['action' => 'edit', 'id' => (int) $siswaRecord['id']]));
            }
        }

        if ($subAction === 'save_contact') {
            $contactId = request_int('contact_id');
            $hubungan = (string) request_string('hubungan', '');
            $namaKontak = (string) request_string('nama_kontak', '');
            $pekerjaan = request_string('pekerjaan', '');
            $telp = request_string('telp', '');
            $alamatKontak = request_string('alamat_kontak', '');
            $isPrimary = request_bool('is_primary') ? 1 : 0;

            $contactErrors = validate_required(
                ['hubungan' => $hubungan, 'nama_kontak' => $namaKontak],
                ['hubungan' => 'Hubungan', 'nama_kontak' => 'Nama kontak']
            );

            if (!in_array($hubungan, ['ayah', 'ibu', 'wali'], true)) {
                $contactErrors['hubungan'] = 'Hubungan tidak valid.';
            }

            if ($contactErrors === []) {
                if ($isPrimary === 1) {
                    db_execute('UPDATE kontak_wali SET is_primary = 0 WHERE siswa_id = ?', [$siswaRecord['id']]);
                }

                if ($contactId !== null) {
                    db_execute(
                        'UPDATE kontak_wali SET hubungan = ?, nama = ?, pekerjaan = ?, telp = ?, alamat = ?, is_primary = ? WHERE id = ? AND siswa_id = ?',
                        [$hubungan, $namaKontak, $pekerjaan !== '' ? $pekerjaan : null, $telp !== '' ? $telp : null, $alamatKontak !== '' ? $alamatKontak : null, $isPrimary, $contactId, $siswaRecord['id']]
                    );
                } else {
                    db_execute(
                        'INSERT INTO kontak_wali (siswa_id, hubungan, nama, pekerjaan, telp, alamat, is_primary) VALUES (?, ?, ?, ?, ?, ?, ?)
                         ON DUPLICATE KEY UPDATE nama = VALUES(nama), pekerjaan = VALUES(pekerjaan), telp = VALUES(telp), alamat = VALUES(alamat), is_primary = VALUES(is_primary)',
                        [$siswaRecord['id'], $hubungan, $namaKontak, $pekerjaan !== '' ? $pekerjaan : null, $telp !== '' ? $telp : null, $alamatKontak !== '' ? $alamatKontak : null, $isPrimary]
                    );
                }

                flash('success', 'Kontak wali berhasil disimpan.');
                redirect_to(route_url('siswa', ['action' => 'edit', 'id' => (int) $siswaRecord['id']]));
            }
        }

        if ($subAction === 'delete_contact') {
            $contactId = request_int('contact_id');
            if ($contactId !== null) {
                db_execute('DELETE FROM kontak_wali WHERE id = ? AND siswa_id = ?', [$contactId, $siswaRecord['id']]);
                flash('success', 'Kontak wali berhasil dihapus.');
            }
            redirect_to(route_url('siswa', ['action' => 'edit', 'id' => (int) $siswaRecord['id']]));
        }

        if ($subAction === 'delete_student') {
            try {
                db_execute('DELETE FROM siswa WHERE id = ?', [$siswaRecord['id']]);
                flash('success', 'Data siswa berhasil dihapus.');
                redirect_to(route_url('siswa'));
            } catch (Throwable $exception) {
                flash('error', 'Data siswa tidak dapat dihapus karena masih dipakai pada data lain.');
                redirect_to(route_url('siswa', ['action' => 'edit', 'id' => (int) $siswaRecord['id']]));
            }
        }
    }
}

$availableUsers = db_all(
    'SELECT users.id, users.username, users.nama_tampil
     FROM users
     JOIN roles ON roles.id = users.role_id
     LEFT JOIN siswa ON siswa.user_id = users.id
     WHERE roles.kode = "siswa" AND siswa.id IS NULL
     ORDER BY users.nama_tampil ASC'
);
$kelasOptions = db_all('SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas ASC');
$angkatanOptions = db_all('SELECT id, nama FROM angkatan ORDER BY tahun_masuk DESC, nama DESC');

$siswaRows = db_all(
    'SELECT siswa.*, users.username, kelas.nama_kelas, angkatan.nama AS angkatan_nama
     FROM siswa
     LEFT JOIN users ON users.id = siswa.user_id
     JOIN kelas ON kelas.id = siswa.kelas_id
     JOIN angkatan ON angkatan.id = siswa.angkatan_id
     WHERE (? = "" OR siswa.nama LIKE CONCAT("%", ?, "%") OR siswa.nis LIKE CONCAT("%", ?, "%") OR kelas.nama_kelas LIKE CONCAT("%", ?, "%"))
     ORDER BY siswa.nama ASC',
    [$search, $search, $search, $search]
);

$contactRows = [];
$recentStudentPelanggaran = [];
$recentStudentSurat = [];
$recentStudentKeputusan = [];

if ($siswaRecord !== null) {
    $contactRows = db_all('SELECT * FROM kontak_wali WHERE siswa_id = ? ORDER BY is_primary DESC, hubungan ASC', [$siswaRecord['id']]);
    $recentStudentPelanggaran = db_all(
        'SELECT pelanggaran.*, aturan_pelanggaran.nama AS aturan_nama, aturan_pelanggaran.poin
         FROM pelanggaran
         JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
         WHERE pelanggaran.siswa_id = ?
         ORDER BY pelanggaran.tanggal_kejadian DESC
         LIMIT 5',
        [$siswaRecord['id']]
    );
    $recentStudentSurat = db_all('SELECT * FROM surat WHERE siswa_id = ? ORDER BY tanggal_dibuat DESC LIMIT 5', [$siswaRecord['id']]);
    $recentStudentKeputusan = db_all('SELECT * FROM keputusan_siswa WHERE siswa_id = ? ORDER BY tanggal_keputusan DESC LIMIT 5', [$siswaRecord['id']]);
}

include BASE_PATH . '/layouts/app_top.php';
?>
<?php if ($action === 'create' || ($action === 'edit' && $siswaRecord !== null)): ?>
    <section class="panel">
        <div class="panel-header">
            <h3><?= $action === 'create' ? 'Tambah data siswa' : 'Edit data siswa' ?></h3>
            <a class="button button-secondary small" href="<?= e(route_url('siswa')) ?>">Kembali</a>
        </div>
        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <?php if ($action === 'create'): ?>
                <div class="form-group">
                    <label for="user_id">Akun User</label>
                    <select id="user_id" name="user_id">
                        <option value="">Pilih user siswa</option>
                        <?php foreach ($availableUsers as $availableUser): ?>
                            <option value="<?= e((string) $availableUser['id']) ?>"><?= e($availableUser['nama_tampil'] . ' (@' . $availableUser['username'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['user_id'])): ?><small class="form-error"><?= e($errors['user_id']) ?></small><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="form-group">
                    <label>Akun User</label>
                    <input type="text" value="<?= e(($siswaRecord['nama_tampil'] ?? '-') . ' (@' . ($siswaRecord['username'] ?? '-') . ')') ?>" disabled>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="nis">NIS</label>
                <input id="nis" name="nis" type="text" value="<?= e($siswaRecord['nis'] ?? '') ?>">
                <?php if (isset($errors['nis'])): ?><small class="form-error"><?= e($errors['nis']) ?></small><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input id="nama" name="nama" type="text" value="<?= e($siswaRecord['nama'] ?? '') ?>">
                <?php if (isset($errors['nama'])): ?><small class="form-error"><?= e($errors['nama']) ?></small><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin">
                    <option value="L" <?= ($siswaRecord['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= ($siswaRecord['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
                <?php if (isset($errors['jenis_kelamin'])): ?><small class="form-error"><?= e($errors['jenis_kelamin']) ?></small><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <?php foreach (parse_db_enum('siswa', 'status') as $statusOption): ?>
                        <option value="<?= e($statusOption) ?>" <?= ($siswaRecord['status'] ?? 'aktif') === $statusOption ? 'selected' : '' ?>><?= e($statusOption) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="kelas_id">Kelas</label>
                <select id="kelas_id" name="kelas_id">
                    <?php foreach ($kelasOptions as $kelas): ?>
                        <option value="<?= e((string) $kelas['id']) ?>" <?= ((int) ($siswaRecord['kelas_id'] ?? 0) === (int) $kelas['id']) ? 'selected' : '' ?>><?= e($kelas['nama_kelas']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['kelas_id'])): ?><small class="form-error"><?= e($errors['kelas_id']) ?></small><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="angkatan_id">Angkatan</label>
                <select id="angkatan_id" name="angkatan_id">
                    <?php foreach ($angkatanOptions as $angkatan): ?>
                        <option value="<?= e((string) $angkatan['id']) ?>" <?= ((int) ($siswaRecord['angkatan_id'] ?? 0) === (int) $angkatan['id']) ? 'selected' : '' ?>><?= e($angkatan['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['angkatan_id'])): ?><small class="form-error"><?= e($errors['angkatan_id']) ?></small><?php endif; ?>
            </div>

            <div class="form-group full-width">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3"><?= e($siswaRecord['alamat'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit"><?= $action === 'create' ? 'Simpan' : 'Perbarui' ?></button>
            </div>
        </form>
    </section>

    <?php if ($action === 'edit'): ?>
        <section class="panel">
            <div class="panel-header">
                <h3>Kontak wali</h3>
            </div>

            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Hubungan</th>
                            <th>Nama</th>
                            <th>Telepon</th>
                            <th>Primary</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contactRows as $contact): ?>
                            <tr>
                                <td><?= e($contact['hubungan']) ?></td>
                                <td><?= e($contact['nama']) ?></td>
                                <td><?= e($contact['telp'] ?? '-') ?></td>
                                <td><?= (int) $contact['is_primary'] === 1 ? 'Ya' : 'Tidak' ?></td>
                                <td>
                                    <form method="post" onsubmit="return confirm('Hapus kontak wali ini?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="subaction" value="delete_contact">
                                        <input type="hidden" name="contact_id" value="<?= e((string) $contact['id']) ?>">
                                        <button class="text-link danger-link" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <form method="post" class="form-grid">
                <?= csrf_field() ?>
                <input type="hidden" name="subaction" value="save_contact">
                <div class="form-group">
                    <label for="hubungan">Hubungan</label>
                    <select id="hubungan" name="hubungan">
                        <option value="ayah">Ayah</option>
                        <option value="ibu">Ibu</option>
                        <option value="wali">Wali</option>
                    </select>
                    <?php if (isset($contactErrors['hubungan'])): ?><small class="form-error"><?= e($contactErrors['hubungan']) ?></small><?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="nama_kontak">Nama</label>
                    <input id="nama_kontak" name="nama_kontak" type="text">
                    <?php if (isset($contactErrors['nama_kontak'])): ?><small class="form-error"><?= e($contactErrors['nama_kontak']) ?></small><?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="pekerjaan">Pekerjaan</label>
                    <input id="pekerjaan" name="pekerjaan" type="text">
                </div>
                <div class="form-group">
                    <label for="telp">Telepon</label>
                    <input id="telp" name="telp" type="text">
                </div>
                <div class="form-group full-width">
                    <label for="alamat_kontak">Alamat</label>
                    <textarea id="alamat_kontak" name="alamat_kontak" rows="2"></textarea>
                </div>
                <div class="form-group checkbox-group">
                    <label><input type="checkbox" name="is_primary" value="1"> Jadikan kontak utama</label>
                </div>
                <div class="form-actions">
                    <button class="button button-secondary" type="submit">Simpan kontak wali</button>
                </div>
            </form>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h3>Hapus data siswa</h3>
            </div>
            <form method="post" onsubmit="return confirm('Hapus data siswa ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="subaction" value="delete_student">
                <button class="button button-danger" type="submit">Hapus data siswa</button>
            </form>
        </section>
    <?php endif; ?>
<?php elseif ($action === 'view' && $siswaRecord !== null): ?>
    <section class="content-grid">
        <article class="panel">
            <div class="panel-header">
                <h3>Profil siswa</h3>
                <?php if (has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN])): ?>
                    <a class="button button-secondary small" href="<?= e(route_url('siswa', ['action' => 'edit', 'id' => (int) $siswaRecord['id']])) ?>">Edit</a>
                <?php endif; ?>
            </div>
            <div class="info-list">
                <div><strong>NIS</strong><span><?= e($siswaRecord['nis']) ?></span></div>
                <div><strong>Nama</strong><span><?= e($siswaRecord['nama']) ?></span></div>
                <div><strong>Kelas</strong><span><?= e($siswaRecord['nama_kelas']) ?></span></div>
                <div><strong>Angkatan</strong><span><?= e($siswaRecord['angkatan_nama']) ?></span></div>
                <div><strong>Status</strong><span><span class="<?= e(badge_class($siswaRecord['status'])) ?>"><?= e($siswaRecord['status']) ?></span></span></div>
                <div><strong>Alamat</strong><span><?= e($siswaRecord['alamat'] ?? '-') ?></span></div>
            </div>
        </article>

        <article class="panel">
            <div class="panel-header"><h3>Kontak wali</h3></div>
            <?php if ($contactRows === []): ?>
                <p class="empty-copy">Belum ada kontak wali.</p>
            <?php else: ?>
                <div class="info-list">
                    <?php foreach ($contactRows as $contact): ?>
                        <div>
                            <strong><?= e(ucfirst($contact['hubungan']) . ' - ' . $contact['nama']) ?></strong>
                            <span><?= e(($contact['telp'] ?? '-') . ((int) $contact['is_primary'] === 1 ? ' (Utama)' : '')) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>
    </section>

    <section class="content-grid">
        <article class="panel">
            <div class="panel-header"><h3>Pelanggaran terbaru</h3></div>
            <?php if ($recentStudentPelanggaran === []): ?>
                <p class="empty-copy">Belum ada data pelanggaran.</p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="table">
                        <thead><tr><th>Aturan</th><th>Poin</th><th>Status</th><th>Tanggal</th></tr></thead>
                        <tbody>
                            <?php foreach ($recentStudentPelanggaran as $item): ?>
                                <tr>
                                    <td><?= e($item['aturan_nama']) ?></td>
                                    <td><?= e((string) $item['poin']) ?></td>
                                    <td><span class="<?= e(badge_class($item['status'])) ?>"><?= e($item['status']) ?></span></td>
                                    <td><?= e(format_datetime($item['tanggal_kejadian'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </article>

        <article class="panel">
            <div class="panel-header"><h3>Surat dan keputusan terbaru</h3></div>
            <div class="info-list">
                <div><strong>Keputusan terbaru</strong><span><?= e($recentStudentKeputusan[0]['jenis_keputusan'] ?? '-') ?></span></div>
                <div><strong>Status keputusan</strong><span><?= e($recentStudentKeputusan[0]['status'] ?? '-') ?></span></div>
                <div><strong>Surat terbaru</strong><span><?= e($recentStudentSurat[0]['jenis_surat'] ?? '-') ?></span></div>
                <div><strong>Status surat</strong><span><?= e($recentStudentSurat[0]['status_surat'] ?? '-') ?></span></div>
            </div>
        </article>
    </section>
<?php else: ?>
    <section class="panel">
        <div class="panel-header">
            <h3>Daftar siswa</h3>
            <div class="panel-actions">
                <form method="get" class="inline-form">
                    <input type="hidden" name="page" value="siswa">
                    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari siswa, NIS, atau kelas">
                    <button class="button button-secondary small" type="submit">Cari</button>
                </form>
                <?php if (has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN])): ?>
                    <a class="button button-primary small" href="<?= e(route_url('siswa', ['action' => 'create'])) ?>">Tambah siswa</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Angkatan</th>
                        <th>Status</th>
                        <th>User</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($siswaRows as $item): ?>
                        <?php if (!can_view_siswa_id((int) $item['id'])) { continue; } ?>
                        <tr>
                            <td><?= e($item['nis']) ?></td>
                            <td><?= e($item['nama']) ?></td>
                            <td><?= e($item['nama_kelas']) ?></td>
                            <td><?= e($item['angkatan_nama']) ?></td>
                            <td><span class="<?= e(badge_class($item['status'])) ?>"><?= e($item['status']) ?></span></td>
                            <td><?= e($item['username'] ?? '-') ?></td>
                            <td><a class="text-link" href="<?= e(route_url('siswa', ['action' => 'view', 'id' => (int) $item['id']])) ?>">Lihat</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
