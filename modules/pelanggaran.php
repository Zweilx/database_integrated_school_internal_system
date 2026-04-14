<?php

// Mengaktifkan mode pengetikan ketat untuk modul pelanggaran.
declare(strict_types=1);

// Menetapkan judul halaman modul pelanggaran.
$pageTitle = 'Data Pelanggaran';
// Menandai menu pelanggaran sebagai menu aktif.
$activeMenu = 'pelanggaran';
// Mengambil aksi yang diminta, default ke daftar.
$action = request_string('action', 'list');
// Mengambil ID pelanggaran target bila tersedia.
$pelanggaranId = request_int('id');
// Mengambil kata kunci pencarian.
$search = request_string('q', '');
// Mengambil filter status pelanggaran.
$statusFilter = request_string('status', '');
// Menyediakan wadah error validasi.
$errors = [];

// Menyediakan wadah record pelanggaran yang sedang dibuka.
$pelanggaranRecord = null;
// Jika aksi view atau edit dipanggil, ambil data detail pelanggaran dari database.
if (in_array($action, ['view', 'edit'], true) && $pelanggaranId !== null) {
    $pelanggaranRecord = db_one(
        'SELECT pelanggaran.*, siswa.nama AS siswa_nama, siswa.user_id AS siswa_user_id, aturan_pelanggaran.nama AS aturan_nama, aturan_pelanggaran.poin, kategori_pelanggaran.nama AS kategori_nama, guru.nama AS guru_nama
         FROM pelanggaran
         JOIN siswa ON siswa.id = pelanggaran.siswa_id
         JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
         JOIN kategori_pelanggaran ON kategori_pelanggaran.id = aturan_pelanggaran.kategori_id
         JOIN guru ON guru.id = pelanggaran.dicatat_oleh_guru_id
         WHERE pelanggaran.id = ?',
        [$pelanggaranId]
    );

    // Jika data pelanggaran tidak ditemukan, tampilkan halaman 404.
    if ($pelanggaranRecord === null) {
        include BASE_PATH . '/pages/not_found.php';
        return;
    }

    // Jika role siswa mencoba membuka data milik siswa lain, tolak akses.
    if (current_role() === ROLE_SISWA && !can_view_siswa_id((int) $pelanggaranRecord['siswa_id'])) {
        include BASE_PATH . '/pages/forbidden.php';
        return;
    }
}

// Batasi create dan edit hanya untuk peran yang berwenang mengelola pelanggaran.
if (in_array($action, ['create', 'edit'], true) && !has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU])) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

// Jika mode edit aktif, pastikan record ini memang boleh diedit oleh user aktif.
if ($action === 'edit' && $pelanggaranRecord !== null && !can_edit_pelanggaran($pelanggaranRecord)) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

// Menangani seluruh submit form pada modul pelanggaran.
if (is_post()) {
    // Memastikan semua submit POST membawa token CSRF yang valid.
    require_csrf();

    // Menangani penghapusan pelanggaran.
    if ($action === 'delete' && $pelanggaranId !== null && $pelanggaranRecord !== null) {
        if (!can_delete_pelanggaran($pelanggaranRecord)) {
            include BASE_PATH . '/pages/forbidden.php';
            return;
        }

        try {
            db_execute('DELETE FROM pelanggaran WHERE id = ?', [$pelanggaranId]);
            flash('success', 'Data pelanggaran berhasil dihapus.');
        } catch (Throwable $exception) {
            flash('error', 'Data pelanggaran tidak dapat dihapus karena sudah terkait dengan tindak lanjut atau keputusan.');
        }

        redirect_to(route_url('pelanggaran'));
    }

    // Mengambil data input utama dari form pelanggaran.
    $siswaId = request_int('siswa_id');
    $aturanId = request_int('aturan_id');
    $tanggalKejadian = (string) request_string('tanggal_kejadian', '');
    $keterangan = request_string('keterangan', '');
    $status = (string) request_string('status', 'draft');

    // Validasi field wajib untuk data pelanggaran.
    $errors = validate_required(
        ['siswa_id' => $siswaId, 'aturan_id' => $aturanId, 'tanggal_kejadian' => $tanggalKejadian, 'status' => $status],
        ['siswa_id' => 'Siswa', 'aturan_id' => 'Aturan pelanggaran', 'tanggal_kejadian' => 'Tanggal kejadian', 'status' => 'Status']
    );

    // Pastikan status yang dipilih diizinkan untuk role user aktif.
    if (!in_array($status, allowed_pelanggaran_statuses_for_current_user(), true)) {
        $errors['status'] = 'Status yang dipilih tidak diizinkan untuk peran Anda.';
    }

    // Jika validasi sukses, simpan perubahan ke database.
    if ($errors === []) {
        // Buat record pelanggaran baru.
        if ($action === 'create') {
            db_execute(
                'INSERT INTO pelanggaran (siswa_id, aturan_id, dicatat_oleh_guru_id, tanggal_kejadian, keterangan, status)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [$siswaId, $aturanId, current_guru_id(), $tanggalKejadian, $keterangan !== '' ? $keterangan : null, $status]
            );

            // Ambil ID record baru untuk kebutuhan logging.
            $newId = (int) db()->lastInsertId();
            log_activity('create_pelanggaran', 'pelanggaran', [
                'referensi_tabel' => 'pelanggaran',
                'referensi_id' => $newId,
                'deskripsi' => sprintf('%s membuat data pelanggaran baru.', current_user()['display_name']),
            ]);

            flash('success', 'Pelanggaran berhasil dicatat.');
            redirect_to(route_url('pelanggaran'));
        }

        // Perbarui record pelanggaran yang sudah ada.
        if ($action === 'edit' && $pelanggaranRecord !== null) {
            db_execute(
                'UPDATE pelanggaran SET siswa_id = ?, aturan_id = ?, tanggal_kejadian = ?, keterangan = ?, status = ? WHERE id = ?',
                [$siswaId, $aturanId, $tanggalKejadian, $keterangan !== '' ? $keterangan : null, $status, $pelanggaranRecord['id']]
            );

            log_activity('update_pelanggaran', 'pelanggaran', [
                'referensi_tabel' => 'pelanggaran',
                'referensi_id' => (int) $pelanggaranRecord['id'],
                'deskripsi' => sprintf('%s memperbarui data pelanggaran.', current_user()['display_name']),
            ]);

            flash('success', 'Data pelanggaran berhasil diperbarui.');
            redirect_to(route_url('pelanggaran', ['action' => 'edit', 'id' => (int) $pelanggaranRecord['id']]));
        }
    }
}

// Menyusun bagian WHERE query daftar pelanggaran secara dinamis.
$where = [];
$params = [];

// Filter pencarian berdasarkan nama siswa, aturan, atau kategori.
if ($search !== '') {
    $where[] = '(siswa.nama LIKE CONCAT("%", ?, "%") OR aturan_pelanggaran.nama LIKE CONCAT("%", ?, "%") OR kategori_pelanggaran.nama LIKE CONCAT("%", ?, "%"))';
    array_push($params, $search, $search, $search);
}

// Filter status jika dipilih.
if ($statusFilter !== '') {
    $where[] = 'pelanggaran.status = ?';
    $params[] = $statusFilter;
}

// Guru hanya melihat pelanggaran yang dia catat.
if (current_role() === ROLE_GURU) {
    $where[] = 'pelanggaran.dicatat_oleh_guru_id = ?';
    $params[] = current_guru_id();
}

// Siswa hanya melihat pelanggaran miliknya sendiri.
if (current_role() === ROLE_SISWA) {
    $where[] = 'pelanggaran.siswa_id = ?';
    $params[] = current_siswa_id();
}

// Menyusun query utama daftar pelanggaran beserta relasi nama siswa, aturan, kategori, dan guru.
$sql = 'SELECT pelanggaran.*, siswa.nama AS siswa_nama, aturan_pelanggaran.nama AS aturan_nama, aturan_pelanggaran.poin, kategori_pelanggaran.nama AS kategori_nama, guru.nama AS guru_nama
        FROM pelanggaran
        JOIN siswa ON siswa.id = pelanggaran.siswa_id
        JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
        JOIN kategori_pelanggaran ON kategori_pelanggaran.id = aturan_pelanggaran.kategori_id
        JOIN guru ON guru.id = pelanggaran.dicatat_oleh_guru_id';

// Jika ada filter aktif, tambahkan ke query.
if ($where !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

// Urutkan pelanggaran terbaru di atas.
$sql .= ' ORDER BY pelanggaran.tanggal_kejadian DESC';

// Eksekusi query daftar pelanggaran.
$pelanggaranRows = db_all($sql, $params);
// Ambil opsi siswa untuk form create/edit.
$siswaOptions = db_all('SELECT id, CONCAT(nis, " - ", nama) AS label FROM siswa ORDER BY nama ASC');
// Ambil opsi aturan pelanggaran aktif untuk form.
$aturanOptions = db_all(
    'SELECT aturan_pelanggaran.id, CONCAT(aturan_pelanggaran.kode, " - ", aturan_pelanggaran.nama, " (", aturan_pelanggaran.poin, " poin)") AS label
     FROM aturan_pelanggaran
     WHERE aturan_pelanggaran.is_active = 1
     ORDER BY aturan_pelanggaran.kode ASC'
);
// Ambil tindak lanjut yang terkait dengan pelanggaran aktif.
$relatedTindakLanjut = $pelanggaranRecord !== null ? db_all('SELECT * FROM tindak_lanjut WHERE pelanggaran_id = ? ORDER BY tanggal DESC', [$pelanggaranRecord['id']]) : [];
// Ambil keputusan yang dibuat berdasarkan pelanggaran aktif.
$relatedKeputusan = $pelanggaranRecord !== null ? db_all('SELECT * FROM keputusan_siswa WHERE dibuat_berdasarkan_pelanggaran_id = ? ORDER BY tanggal_keputusan DESC', [$pelanggaranRecord['id']]) : [];

// Memuat layout aplikasi.
include BASE_PATH . '/layouts/app_top.php';
?>
<?php // Jika aksi create atau edit aktif, tampilkan form pelanggaran. ?>
<?php if ($action === 'create' || ($action === 'edit' && $pelanggaranRecord !== null)): ?>
    <section class="panel">
        <div class="panel-header">
            <h3><?= $action === 'create' ? 'Catat pelanggaran baru' : 'Edit pelanggaran' ?></h3>
            <a class="button button-secondary small" href="<?= e(route_url('pelanggaran')) ?>">Kembali</a>
        </div>
        <!-- Form utama untuk mencatat atau memperbarui pelanggaran. -->
        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <!-- Pilih siswa yang melakukan pelanggaran. -->
            <div class="form-group">
                <label for="siswa_id">Siswa</label>
                <select id="siswa_id" name="siswa_id">
                    <option value="">Pilih siswa</option>
                    <?php foreach ($siswaOptions as $student): ?>
                        <option value="<?= e((string) $student['id']) ?>" <?= ((int) ($pelanggaranRecord['siswa_id'] ?? 0) === (int) $student['id']) ? 'selected' : '' ?>><?= e($student['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['siswa_id'])): ?><small class="form-error"><?= e($errors['siswa_id']) ?></small><?php endif; ?>
            </div>
            <!-- Pilih aturan pelanggaran yang dilanggar. -->
            <div class="form-group">
                <label for="aturan_id">Aturan Pelanggaran</label>
                <select id="aturan_id" name="aturan_id">
                    <option value="">Pilih aturan</option>
                    <?php foreach ($aturanOptions as $option): ?>
                        <option value="<?= e((string) $option['id']) ?>" <?= ((int) ($pelanggaranRecord['aturan_id'] ?? 0) === (int) $option['id']) ? 'selected' : '' ?>><?= e($option['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['aturan_id'])): ?><small class="form-error"><?= e($errors['aturan_id']) ?></small><?php endif; ?>
            </div>
            <!-- Input tanggal dan waktu kejadian pelanggaran. -->
            <div class="form-group">
                <label for="tanggal_kejadian">Tanggal Kejadian</label>
                <input id="tanggal_kejadian" name="tanggal_kejadian" type="datetime-local" value="<?= e(isset($pelanggaranRecord['tanggal_kejadian']) ? date('Y-m-d\TH:i', strtotime($pelanggaranRecord['tanggal_kejadian'])) : '') ?>">
                <?php if (isset($errors['tanggal_kejadian'])): ?><small class="form-error"><?= e($errors['tanggal_kejadian']) ?></small><?php endif; ?>
            </div>
            <!-- Pilih status pelanggaran sesuai izin role aktif. -->
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <?php foreach (allowed_pelanggaran_statuses_for_current_user() as $statusOption): ?>
                        <option value="<?= e($statusOption) ?>" <?= (($pelanggaranRecord['status'] ?? 'draft') === $statusOption) ? 'selected' : '' ?>><?= e($statusOption) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['status'])): ?><small class="form-error"><?= e($errors['status']) ?></small><?php endif; ?>
            </div>
            <!-- Catatan tambahan tentang kejadian pelanggaran. -->
            <div class="form-group full-width">
                <label for="keterangan">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="4"><?= e($pelanggaranRecord['keterangan'] ?? '') ?></textarea>
            </div>
            <!-- Tombol simpan data pelanggaran. -->
            <div class="form-actions">
                <button class="button button-primary" type="submit"><?= $action === 'create' ? 'Simpan pelanggaran' : 'Perbarui pelanggaran' ?></button>
            </div>
        </form>
    </section>

    <?php // Jika mode edit dan user punya hak hapus, tampilkan panel hapus. ?>
    <?php if ($action === 'edit' && can_delete_pelanggaran($pelanggaranRecord)): ?>
        <section class="panel">
            <div class="panel-header">
                <h3>Hapus data</h3>
            </div>
            <form method="post" action="<?= e(route_url('pelanggaran', ['action' => 'delete', 'id' => (int) $pelanggaranRecord['id']])) ?>" onsubmit="return confirm('Hapus data pelanggaran ini?');">
                <?= csrf_field() ?>
                <button class="button button-danger" type="submit">Hapus pelanggaran</button>
            </form>
        </section>
    <?php endif; ?>
<?php // Jika aksi view aktif, tampilkan detail pelanggaran. ?>
<?php elseif ($action === 'view' && $pelanggaranRecord !== null): ?>
    <section class="content-grid">
        <article class="panel">
            <div class="panel-header">
                <h3>Detail pelanggaran</h3>
                <?php if (has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU]) && can_edit_pelanggaran($pelanggaranRecord)): ?>
                    <a class="button button-secondary small" href="<?= e(route_url('pelanggaran', ['action' => 'edit', 'id' => (int) $pelanggaranRecord['id']])) ?>">Edit</a>
                <?php endif; ?>
            </div>
            <!-- Menampilkan ringkasan lengkap data pelanggaran. -->
            <div class="info-list">
                <div><strong>Siswa</strong><span><?= e($pelanggaranRecord['siswa_nama']) ?></span></div>
                <div><strong>Kategori</strong><span><?= e($pelanggaranRecord['kategori_nama']) ?></span></div>
                <div><strong>Aturan</strong><span><?= e($pelanggaranRecord['aturan_nama']) ?></span></div>
                <div><strong>Poin</strong><span><?= e((string) $pelanggaranRecord['poin']) ?></span></div>
                <div><strong>Dicatat oleh</strong><span><?= e($pelanggaranRecord['guru_nama']) ?></span></div>
                <div><strong>Status</strong><span><span class="<?= e(badge_class($pelanggaranRecord['status'])) ?>"><?= e($pelanggaranRecord['status']) ?></span></span></div>
                <div><strong>Tanggal kejadian</strong><span><?= e(format_datetime($pelanggaranRecord['tanggal_kejadian'])) ?></span></div>
                <div><strong>Keterangan</strong><span><?= e($pelanggaranRecord['keterangan'] ?? '-') ?></span></div>
            </div>
        </article>

        <article class="panel">
            <div class="panel-header"><h3>Tindak lanjut terkait</h3></div>
            <?php if ($relatedTindakLanjut === []): ?>
                <p class="empty-copy">Belum ada tindak lanjut untuk pelanggaran ini.</p>
            <?php else: ?>
                <!-- Daftar tindak lanjut yang berhubungan dengan pelanggaran ini. -->
                <div class="activity-list">
                    <?php foreach ($relatedTindakLanjut as $item): ?>
                        <article class="activity-item">
                            <div class="activity-meta">
                                <strong><?= e($item['pihak']) ?></strong>
                                <span><?= e(format_datetime($item['tanggal'])) ?></span>
                            </div>
                            <div class="activity-body">
                                <span class="<?= e(badge_class($item['status'])) ?>"><?= e($item['status']) ?></span>
                                <span><?= e($item['catatan'] ?? '-') ?></span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="panel-header compact"><h3>Keputusan terkait</h3></div>
            <?php if ($relatedKeputusan === []): ?>
                <p class="empty-copy">Belum ada keputusan untuk pelanggaran ini.</p>
            <?php else: ?>
                <!-- Daftar keputusan yang diambil berdasarkan pelanggaran ini. -->
                <div class="activity-list">
                    <?php foreach ($relatedKeputusan as $item): ?>
                        <article class="activity-item">
                            <div class="activity-meta">
                                <strong><?= e($item['jenis_keputusan']) ?></strong>
                                <span><?= e(format_date($item['tanggal_keputusan'])) ?></span>
                            </div>
                            <div class="activity-body">
                                <span class="<?= e(badge_class($item['status'])) ?>"><?= e($item['status']) ?></span>
                                <span><?= e($item['deskripsi']) ?></span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>
    </section>
<?php // Jika tidak sedang create/edit/view, tampilkan daftar pelanggaran. ?>
<?php else: ?>
    <section class="panel">
        <div class="panel-header">
            <h3>Daftar pelanggaran</h3>
            <div class="panel-actions">
                <!-- Form pencarian dan filter status pelanggaran. -->
                <form method="get" class="inline-form">
                    <input type="hidden" name="page" value="pelanggaran">
                    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari siswa atau aturan">
                    <select name="status">
                        <option value="">Semua status</option>
                        <?php foreach (pelanggaran_status_options() as $statusOption): ?>
                            <option value="<?= e($statusOption) ?>" <?= $statusFilter === $statusOption ? 'selected' : '' ?>><?= e($statusOption) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="button button-secondary small" type="submit">Filter</button>
                </form>
                <?php if (has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU])): ?>
                    <a class="button button-primary small" href="<?= e(route_url('pelanggaran', ['action' => 'create'])) ?>">Tambah pelanggaran</a>
                <?php endif; ?>
            </div>
        </div>
        <!-- Tabel daftar pelanggaran sesuai filter dan role user. -->
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Kategori</th>
                        <th>Aturan</th>
                        <th>Poin</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Guru</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pelanggaranRows as $item): ?>
                        <tr>
                            <td><?= e($item['siswa_nama']) ?></td>
                            <td><?= e($item['kategori_nama']) ?></td>
                            <td><?= e($item['aturan_nama']) ?></td>
                            <td><?= e((string) $item['poin']) ?></td>
                            <td><span class="<?= e(badge_class($item['status'])) ?>"><?= e($item['status']) ?></span></td>
                            <td><?= e(format_datetime($item['tanggal_kejadian'])) ?></td>
                            <td><?= e($item['guru_nama']) ?></td>
                            <td><a class="text-link" href="<?= e(route_url('pelanggaran', ['action' => 'view', 'id' => (int) $item['id']])) ?>">Lihat</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>
<?php // Memuat penutup layout aplikasi. ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
