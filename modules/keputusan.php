<?php

declare(strict_types=1);

$pageTitle = 'Keputusan Siswa';
$activeMenu = 'keputusan';
$action = request_string('action', 'list');
$keputusanId = request_int('id');
$search = request_string('q', '');
$statusFilter = request_string('status', '');
$errors = [];

$keputusanRecord = null;
if (in_array($action, ['view', 'edit'], true) && $keputusanId !== null) {
    $keputusanRecord = db_one(
        'SELECT keputusan_siswa.*, siswa.nama AS siswa_nama, guru_buat.nama AS dibuat_oleh_nama, guru_setuju.nama AS disetujui_oleh_nama
         FROM keputusan_siswa
         JOIN siswa ON siswa.id = keputusan_siswa.siswa_id
         JOIN guru AS guru_buat ON guru_buat.id = keputusan_siswa.dibuat_oleh_guru_id
         LEFT JOIN guru AS guru_setuju ON guru_setuju.id = keputusan_siswa.disetujui_oleh_guru_id
         WHERE keputusan_siswa.id = ?',
        [$keputusanId]
    );

    if ($keputusanRecord === null) {
        include BASE_PATH . '/pages/not_found.php';
        return;
    }

    if (current_role() === ROLE_SISWA && !can_view_siswa_id((int) $keputusanRecord['siswa_id'])) {
        include BASE_PATH . '/pages/forbidden.php';
        return;
    }
}

if (in_array($action, ['create', 'edit'], true) && !can_manage_keputusan()) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

if ($action === 'edit' && $keputusanRecord !== null && !can_edit_keputusan($keputusanRecord)) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

if (is_post()) {
    require_csrf();

    if ($action === 'delete' && $keputusanRecord !== null) {
        if (!can_delete_keputusan($keputusanRecord)) {
            include BASE_PATH . '/pages/forbidden.php';
            return;
        }

        try {
            db_execute('DELETE FROM keputusan_siswa WHERE id = ?', [$keputusanRecord['id']]);
            flash('success', 'Keputusan siswa berhasil dihapus.');
        } catch (Throwable $exception) {
            flash('error', 'Keputusan siswa tidak dapat dihapus karena sudah terhubung ke surat atau data lain.');
        }

        redirect_to(route_url('keputusan'));
    }

    $siswaId = request_int('siswa_id');
    $pelanggaranId = request_int('dibuat_berdasarkan_pelanggaran_id');
    $jenisKeputusan = (string) request_string('jenis_keputusan', '');
    $deskripsi = (string) request_string('deskripsi', '');
    $status = (string) request_string('status', 'draft');
    $tanggalKeputusan = (string) request_string('tanggal_keputusan', '');

    $errors = validate_required(
        ['siswa_id' => $siswaId, 'jenis_keputusan' => $jenisKeputusan, 'deskripsi' => $deskripsi, 'status' => $status, 'tanggal_keputusan' => $tanggalKeputusan],
        ['siswa_id' => 'Siswa', 'jenis_keputusan' => 'Jenis keputusan', 'deskripsi' => 'Deskripsi', 'status' => 'Status', 'tanggal_keputusan' => 'Tanggal keputusan']
    );

    if (!in_array($jenisKeputusan, parse_db_enum('keputusan_siswa', 'jenis_keputusan'), true)) {
        $errors['jenis_keputusan'] = 'Jenis keputusan tidak valid.';
    }

    if (!in_array($status, parse_db_enum('keputusan_siswa', 'status'), true)) {
        $errors['status'] = 'Status tidak valid.';
    }

    $totalPoinSnapshot = 0;
    if ($errors === []) {
        $totalPoinSnapshot = (int) db_value(
            "SELECT COALESCE(SUM(aturan_pelanggaran.poin), 0)
             FROM pelanggaran
             JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
             WHERE pelanggaran.siswa_id = ? AND pelanggaran.status NOT IN ('draft', 'cancelled')",
            [$siswaId]
        );
    }

    if ($errors === []) {
        if ($action === 'create') {
            $approvedBy = in_array($status, ['approved', 'final', 'locked'], true) ? current_guru_id() : null;

            db_execute(
                'INSERT INTO keputusan_siswa (siswa_id, dibuat_berdasarkan_pelanggaran_id, jenis_keputusan, total_poin_snapshot, deskripsi, status, dibuat_oleh_guru_id, disetujui_oleh_guru_id, tanggal_keputusan)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$siswaId, $pelanggaranId ?: null, $jenisKeputusan, $totalPoinSnapshot, $deskripsi, $status, current_guru_id(), $approvedBy, $tanggalKeputusan]
            );

            $newId = (int) db()->lastInsertId();

            log_activity('create_keputusan', 'keputusan_siswa', [
                'referensi_tabel' => 'keputusan_siswa',
                'referensi_id' => $newId,
                'deskripsi' => sprintf('%s membuat keputusan siswa.', current_user()['display_name']),
            ]);

            if ($approvedBy !== null) {
                log_activity('approve_keputusan', 'keputusan_siswa', [
                    'referensi_tabel' => 'keputusan_siswa',
                    'referensi_id' => $newId,
                    'deskripsi' => sprintf('%s menetapkan status %s pada keputusan siswa.', current_user()['display_name'], $status),
                ]);
            }

            flash('success', 'Keputusan siswa berhasil dibuat.');
            redirect_to(route_url('keputusan'));
        }

        if ($action === 'edit' && $keputusanRecord !== null) {
            $approvedBy = $keputusanRecord['disetujui_oleh_guru_id'];
            if (in_array($status, ['approved', 'final', 'locked'], true) && $approvedBy === null) {
                $approvedBy = current_guru_id();
            }

            db_execute(
                'UPDATE keputusan_siswa
                 SET siswa_id = ?, dibuat_berdasarkan_pelanggaran_id = ?, jenis_keputusan = ?, total_poin_snapshot = ?, deskripsi = ?, status = ?, disetujui_oleh_guru_id = ?, tanggal_keputusan = ?
                 WHERE id = ?',
                [$siswaId, $pelanggaranId ?: null, $jenisKeputusan, $totalPoinSnapshot, $deskripsi, $status, $approvedBy, $tanggalKeputusan, $keputusanRecord['id']]
            );

            log_activity('update_keputusan', 'keputusan_siswa', [
                'referensi_tabel' => 'keputusan_siswa',
                'referensi_id' => (int) $keputusanRecord['id'],
                'deskripsi' => sprintf('%s memperbarui keputusan siswa.', current_user()['display_name']),
            ]);

            if (in_array($status, ['approved', 'final', 'locked'], true)) {
                log_activity('approve_keputusan', 'keputusan_siswa', [
                    'referensi_tabel' => 'keputusan_siswa',
                    'referensi_id' => (int) $keputusanRecord['id'],
                    'deskripsi' => sprintf('%s menetapkan status %s pada keputusan siswa.', current_user()['display_name'], $status),
                ]);
            }

            flash('success', 'Keputusan siswa berhasil diperbarui.');
            redirect_to(route_url('keputusan', ['action' => 'edit', 'id' => (int) $keputusanRecord['id']]));
        }
    }
}

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(siswa.nama LIKE CONCAT("%", ?, "%") OR keputusan_siswa.jenis_keputusan LIKE CONCAT("%", ?, "%") OR keputusan_siswa.deskripsi LIKE CONCAT("%", ?, "%"))';
    array_push($params, $search, $search, $search);
}

if ($statusFilter !== '') {
    $where[] = 'keputusan_siswa.status = ?';
    $params[] = $statusFilter;
}

if (current_role() === ROLE_SISWA) {
    $where[] = 'keputusan_siswa.siswa_id = ?';
    $params[] = current_siswa_id();
}

$sql = 'SELECT keputusan_siswa.*, siswa.nama AS siswa_nama, guru_buat.nama AS dibuat_oleh_nama
        FROM keputusan_siswa
        JOIN siswa ON siswa.id = keputusan_siswa.siswa_id
        JOIN guru AS guru_buat ON guru_buat.id = keputusan_siswa.dibuat_oleh_guru_id';

if ($where !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY keputusan_siswa.tanggal_keputusan DESC, keputusan_siswa.id DESC';

$keputusanRows = db_all($sql, $params);
$siswaOptions = db_all('SELECT id, CONCAT(nis, " - ", nama) AS label FROM siswa ORDER BY nama ASC');
$pelanggaranOptions = db_all(
    'SELECT pelanggaran.id, CONCAT(siswa.nama, " - ", aturan_pelanggaran.nama, " - ", DATE_FORMAT(pelanggaran.tanggal_kejadian, "%d/%m/%Y")) AS label
     FROM pelanggaran
     JOIN siswa ON siswa.id = pelanggaran.siswa_id
     JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
     ORDER BY pelanggaran.tanggal_kejadian DESC'
);

include BASE_PATH . '/layouts/app_top.php';
?>
<?php if ($action === 'create' || ($action === 'edit' && $keputusanRecord !== null)): ?>
    <section class="panel">
        <div class="panel-header">
            <h3><?= $action === 'create' ? 'Buat keputusan siswa' : 'Edit keputusan siswa' ?></h3>
            <a class="button button-secondary small" href="<?= e(route_url('keputusan')) ?>">Kembali</a>
        </div>
        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="siswa_id">Siswa</label>
                <select id="siswa_id" name="siswa_id">
                    <option value="">Pilih siswa</option>
                    <?php foreach ($siswaOptions as $student): ?>
                        <option value="<?= e((string) $student['id']) ?>" <?= ((int) ($keputusanRecord['siswa_id'] ?? 0) === (int) $student['id']) ? 'selected' : '' ?>><?= e($student['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['siswa_id'])): ?><small class="form-error"><?= e($errors['siswa_id']) ?></small><?php endif; ?>
            </div>
            <div class="form-group">
                <label for="dibuat_berdasarkan_pelanggaran_id">Berdasarkan Pelanggaran</label>
                <select id="dibuat_berdasarkan_pelanggaran_id" name="dibuat_berdasarkan_pelanggaran_id">
                    <option value="">Opsional</option>
                    <?php foreach ($pelanggaranOptions as $option): ?>
                        <option value="<?= e((string) $option['id']) ?>" <?= ((int) ($keputusanRecord['dibuat_berdasarkan_pelanggaran_id'] ?? 0) === (int) $option['id']) ? 'selected' : '' ?>><?= e($option['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="jenis_keputusan">Jenis Keputusan</label>
                <select id="jenis_keputusan" name="jenis_keputusan">
                    <?php foreach (parse_db_enum('keputusan_siswa', 'jenis_keputusan') as $option): ?>
                        <option value="<?= e($option) ?>" <?= (($keputusanRecord['jenis_keputusan'] ?? '') === $option) ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['jenis_keputusan'])): ?><small class="form-error"><?= e($errors['jenis_keputusan']) ?></small><?php endif; ?>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <?php foreach (parse_db_enum('keputusan_siswa', 'status') as $option): ?>
                        <option value="<?= e($option) ?>" <?= (($keputusanRecord['status'] ?? 'draft') === $option) ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['status'])): ?><small class="form-error"><?= e($errors['status']) ?></small><?php endif; ?>
            </div>
            <div class="form-group">
                <label for="tanggal_keputusan">Tanggal Keputusan</label>
                <input id="tanggal_keputusan" name="tanggal_keputusan" type="date" value="<?= e($keputusanRecord['tanggal_keputusan'] ?? '') ?>">
                <?php if (isset($errors['tanggal_keputusan'])): ?><small class="form-error"><?= e($errors['tanggal_keputusan']) ?></small><?php endif; ?>
            </div>
            <div class="form-group">
                <label>Total poin snapshot</label>
                <input type="text" value="<?= e((string) ($keputusanRecord['total_poin_snapshot'] ?? 'otomatis saat disimpan')) ?>" disabled>
            </div>
            <div class="form-group full-width">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"><?= e($keputusanRecord['deskripsi'] ?? '') ?></textarea>
                <?php if (isset($errors['deskripsi'])): ?><small class="form-error"><?= e($errors['deskripsi']) ?></small><?php endif; ?>
            </div>
            <div class="form-actions">
                <button class="button button-primary" type="submit">Simpan keputusan</button>
            </div>
        </form>
    </section>

    <?php if ($action === 'edit' && can_delete_keputusan($keputusanRecord)): ?>
        <section class="panel">
            <div class="panel-header"><h3>Hapus keputusan</h3></div>
            <form method="post" action="<?= e(route_url('keputusan', ['action' => 'delete', 'id' => (int) $keputusanRecord['id']])) ?>" onsubmit="return confirm('Hapus keputusan siswa ini?');">
                <?= csrf_field() ?>
                <button class="button button-danger" type="submit">Hapus keputusan</button>
            </form>
        </section>
    <?php endif; ?>
<?php elseif ($action === 'view' && $keputusanRecord !== null): ?>
    <section class="content-grid">
        <article class="panel">
            <div class="panel-header">
                <h3>Detail keputusan</h3>
                <?php if (can_manage_keputusan() && can_edit_keputusan($keputusanRecord)): ?>
                    <a class="button button-secondary small" href="<?= e(route_url('keputusan', ['action' => 'edit', 'id' => (int) $keputusanRecord['id']])) ?>">Edit</a>
                <?php endif; ?>
            </div>
            <div class="info-list">
                <div><strong>Siswa</strong><span><?= e($keputusanRecord['siswa_nama']) ?></span></div>
                <div><strong>Jenis keputusan</strong><span><?= e($keputusanRecord['jenis_keputusan']) ?></span></div>
                <div><strong>Total poin snapshot</strong><span><?= e((string) $keputusanRecord['total_poin_snapshot']) ?></span></div>
                <div><strong>Status</strong><span><span class="<?= e(badge_class($keputusanRecord['status'])) ?>"><?= e($keputusanRecord['status']) ?></span></span></div>
                <div><strong>Dibuat oleh</strong><span><?= e($keputusanRecord['dibuat_oleh_nama']) ?></span></div>
                <div><strong>Disetujui oleh</strong><span><?= e($keputusanRecord['disetujui_oleh_nama'] ?? '-') ?></span></div>
                <div><strong>Tanggal keputusan</strong><span><?= e(format_date($keputusanRecord['tanggal_keputusan'])) ?></span></div>
                <div><strong>Deskripsi</strong><span><?= e($keputusanRecord['deskripsi']) ?></span></div>
            </div>
        </article>
    </section>
<?php else: ?>
    <section class="panel">
        <div class="panel-header">
            <h3>Daftar keputusan siswa</h3>
            <div class="panel-actions">
                <form method="get" class="inline-form">
                    <input type="hidden" name="page" value="keputusan">
                    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari siswa atau deskripsi">
                    <select name="status">
                        <option value="">Semua status</option>
                        <?php foreach (parse_db_enum('keputusan_siswa', 'status') as $option): ?>
                            <option value="<?= e($option) ?>" <?= $statusFilter === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="button button-secondary small" type="submit">Filter</button>
                </form>
                <?php if (can_manage_keputusan()): ?>
                    <a class="button button-primary small" href="<?= e(route_url('keputusan', ['action' => 'create'])) ?>">Buat keputusan</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Jenis</th>
                        <th>Poin Snapshot</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Dibuat oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($keputusanRows as $item): ?>
                        <tr>
                            <td><?= e($item['siswa_nama']) ?></td>
                            <td><?= e($item['jenis_keputusan']) ?></td>
                            <td><?= e((string) $item['total_poin_snapshot']) ?></td>
                            <td><span class="<?= e(badge_class($item['status'])) ?>"><?= e($item['status']) ?></span></td>
                            <td><?= e(format_date($item['tanggal_keputusan'])) ?></td>
                            <td><?= e($item['dibuat_oleh_nama']) ?></td>
                            <td><a class="text-link" href="<?= e(route_url('keputusan', ['action' => 'view', 'id' => (int) $item['id']])) ?>">Lihat</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
