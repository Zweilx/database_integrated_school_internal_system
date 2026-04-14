<?php

// Mengaktifkan mode pengetikan ketat untuk modul tindak lanjut.
declare(strict_types=1);

// Menetapkan judul halaman modul tindak lanjut.
$pageTitle = 'Tindak Lanjut';
// Menandai menu tindak lanjut sebagai menu aktif.
$activeMenu = 'tindak_lanjut';
// Mengambil aksi yang diminta dari request, default ke daftar.
$action = request_string('action', 'list');
// Mengambil ID tindak lanjut target bila tersedia.
$tindakLanjutId = request_int('id');
// Mengambil kata kunci pencarian.
$search = request_string('q', '');
// Menyediakan wadah error validasi.
$errors = [];

// Menyediakan wadah record tindak lanjut yang sedang dibuka.
$tindakRecord = null;
// Jika aksi membutuhkan detail tindak lanjut, ambil record lengkapnya.
if (in_array($action, ['view', 'edit', 'download'], true) && $tindakLanjutId !== null) {
    $tindakRecord = db_one(
        'SELECT tindak_lanjut.*, siswa.id AS siswa_id, siswa.nama AS siswa_nama, pelanggaran.status AS pelanggaran_status, guru.nama AS guru_nama
         FROM tindak_lanjut
         JOIN pelanggaran ON pelanggaran.id = tindak_lanjut.pelanggaran_id
         JOIN siswa ON siswa.id = pelanggaran.siswa_id
         JOIN guru ON guru.id = tindak_lanjut.dibuat_oleh_guru_id
         WHERE tindak_lanjut.id = ?',
        [$tindakLanjutId]
    );

    // Jika record tidak ditemukan, tampilkan halaman 404.
    if ($tindakRecord === null) {
        include BASE_PATH . '/pages/not_found.php';
        return;
    }

    // Jika role siswa mengakses data milik siswa lain, tolak akses.
    if (current_role() === ROLE_SISWA && !can_view_siswa_id((int) $tindakRecord['siswa_id'])) {
        include BASE_PATH . '/pages/forbidden.php';
        return;
    }
}

// Menangani aksi unduh dokumen lampiran tindak lanjut.
if ($action === 'download' && $tindakRecord !== null) {
    // Ambil nama file lampiran dari record.
    $filename = $tindakRecord['file_dokumen'] ?? null;
    // Bentuk path file yang aman dengan basename.
    $filePath = $filename ? TINDAK_LANJUT_UPLOAD_PATH . '/' . basename($filename) : '';

    // Jika file tidak ada, tampilkan pesan error lalu kembali ke halaman detail.
    if ($filename === null || !is_file($filePath)) {
        flash('error', 'Dokumen tidak tersedia.');
        redirect_to(route_url('tindak_lanjut', ['action' => 'view', 'id' => (int) $tindakRecord['id']]));
    }

    // Tentukan MIME type file untuk header download.
    $mime = mime_content_type($filePath) ?: 'application/octet-stream';
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($filePath));
    header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
    // Kirim isi file ke browser lalu hentikan eksekusi script.
    readfile($filePath);
    exit;
}

// Batasi create dan edit hanya untuk peran yang boleh mengelola tindak lanjut.
if (in_array($action, ['create', 'edit'], true) && !has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU])) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

// Jika mode edit aktif, pastikan user aktif memang boleh mengubah record ini.
if ($action === 'edit' && $tindakRecord !== null && !can_edit_tindak_lanjut($tindakRecord)) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

// Menangani seluruh submit form pada modul tindak lanjut.
if (is_post()) {
    // Pastikan request POST dilindungi token CSRF.
    require_csrf();

    // Mengambil data input utama dari form tindak lanjut.
    $pelanggaranId = request_int('pelanggaran_id');
    $pihak = (string) request_string('pihak', '');
    $status = (string) request_string('status', 'draft');
    $catatan = request_string('catatan', '');
    $tanggal = (string) request_string('tanggal', '');

    // Validasi field wajib pada tindak lanjut.
    $errors = validate_required(
        ['pelanggaran_id' => $pelanggaranId, 'pihak' => $pihak, 'status' => $status, 'tanggal' => $tanggal],
        ['pelanggaran_id' => 'Pelanggaran', 'pihak' => 'Pihak', 'status' => 'Status', 'tanggal' => 'Tanggal']
    );

    // Pastikan nilai pihak sesuai ENUM database.
    if (!in_array($pihak, parse_db_enum('tindak_lanjut', 'pihak'), true)) {
        $errors['pihak'] = 'Pihak tidak valid.';
    }

    // Pastikan nilai status sesuai ENUM database.
    if (!in_array($status, parse_db_enum('tindak_lanjut', 'status'), true)) {
        $errors['status'] = 'Status tidak valid.';
    }

    // Siapkan nama file hasil upload bila ada lampiran baru.
    $uploadedFilename = null;
    if ($errors === []) {
        try {
            // Jika field file diisi, proses upload dokumen pendukung.
            if (isset($_FILES['file_dokumen'])) {
                $uploadedFilename = upload_tindak_lanjut_file($_FILES['file_dokumen']);
            }
        } catch (Throwable $exception) {
            // Simpan pesan error upload agar bisa ditampilkan di form.
            $errors['file_dokumen'] = $exception->getMessage();
        }
    }

    // Jika semua validasi termasuk upload sukses, simpan data tindak lanjut.
    if ($errors === []) {
        // Buat record tindak lanjut baru.
        if ($action === 'create') {
            db_execute(
                'INSERT INTO tindak_lanjut (pelanggaran_id, dibuat_oleh_guru_id, pihak, status, file_dokumen, catatan, tanggal)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$pelanggaranId, current_guru_id(), $pihak, $status, $uploadedFilename, $catatan !== '' ? $catatan : null, $tanggal]
            );

            flash('success', 'Tindak lanjut berhasil dibuat.');
            redirect_to(route_url('tindak_lanjut'));
        }

        // Perbarui record tindak lanjut yang sudah ada.
        if ($action === 'edit' && $tindakRecord !== null) {
            // Jika tidak ada upload baru, pertahankan nama file lama.
            $finalFilename = $uploadedFilename ?? $tindakRecord['file_dokumen'];
            db_execute(
                'UPDATE tindak_lanjut SET pelanggaran_id = ?, pihak = ?, status = ?, file_dokumen = ?, catatan = ?, tanggal = ? WHERE id = ?',
                [$pelanggaranId, $pihak, $status, $finalFilename, $catatan !== '' ? $catatan : null, $tanggal, $tindakRecord['id']]
            );

            // Jika ada file baru, hapus file lama agar storage tetap rapi.
            if ($uploadedFilename !== null) {
                delete_uploaded_file($tindakRecord['file_dokumen']);
            }

            flash('success', 'Tindak lanjut berhasil diperbarui.');
            redirect_to(route_url('tindak_lanjut', ['action' => 'edit', 'id' => (int) $tindakRecord['id']]));
        }
    }
}

// Menyusun filter WHERE daftar tindak lanjut secara dinamis.
$where = [];
$params = [];

// Pencarian bebas berdasarkan nama siswa atau isi catatan.
if ($search !== '') {
    $where[] = '(siswa.nama LIKE CONCAT("%", ?, "%") OR tindak_lanjut.catatan LIKE CONCAT("%", ?, "%"))';
    array_push($params, $search, $search);
}

// Guru hanya melihat tindak lanjut yang ia buat.
if (current_role() === ROLE_GURU) {
    $where[] = 'tindak_lanjut.dibuat_oleh_guru_id = ?';
    $params[] = current_guru_id();
}

// Siswa hanya melihat tindak lanjut yang berkaitan dengan dirinya.
if (current_role() === ROLE_SISWA) {
    $where[] = 'siswa.id = ?';
    $params[] = current_siswa_id();
}

// Menyusun query utama daftar tindak lanjut.
$sql = 'SELECT tindak_lanjut.*, siswa.nama AS siswa_nama, guru.nama AS guru_nama, pelanggaran.id AS pelanggaran_nomor
        FROM tindak_lanjut
        JOIN pelanggaran ON pelanggaran.id = tindak_lanjut.pelanggaran_id
        JOIN siswa ON siswa.id = pelanggaran.siswa_id
        JOIN guru ON guru.id = tindak_lanjut.dibuat_oleh_guru_id';

// Tambahkan WHERE bila filter tersedia.
if ($where !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

// Urutkan tindak lanjut terbaru di atas.
$sql .= ' ORDER BY tindak_lanjut.tanggal DESC';

// Menjalankan query daftar tindak lanjut.
$tindakRows = db_all($sql, $params);
// Mengambil opsi pelanggaran untuk form create/edit.
$pelanggaranOptions = db_all(
    'SELECT pelanggaran.id, CONCAT(siswa.nama, " - ", aturan_pelanggaran.nama, " - ", DATE_FORMAT(pelanggaran.tanggal_kejadian, "%d/%m/%Y")) AS label
     FROM pelanggaran
     JOIN siswa ON siswa.id = pelanggaran.siswa_id
     JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
     ORDER BY pelanggaran.tanggal_kejadian DESC'
);

// Memuat layout aplikasi bagian atas.
include BASE_PATH . '/layouts/app_top.php';
?>
<?php // Jika aksi create atau edit aktif, tampilkan form tindak lanjut. ?>
<?php if ($action === 'create' || ($action === 'edit' && $tindakRecord !== null)): ?>
    <section class="panel">
        <div class="panel-header">
            <h3><?= $action === 'create' ? 'Tambah tindak lanjut' : 'Edit tindak lanjut' ?></h3>
            <a class="button button-secondary small" href="<?= e(route_url('tindak_lanjut')) ?>">Kembali</a>
        </div>
        <!-- Form utama untuk menambah atau memperbarui tindak lanjut. -->
        <form method="post" enctype="multipart/form-data" class="form-grid">
            <?= csrf_field() ?>
            <!-- Pilih pelanggaran yang ditindaklanjuti. -->
            <div class="form-group">
                <label for="pelanggaran_id">Pelanggaran</label>
                <select id="pelanggaran_id" name="pelanggaran_id">
                    <option value="">Pilih pelanggaran</option>
                    <?php foreach ($pelanggaranOptions as $option): ?>
                        <option value="<?= e((string) $option['id']) ?>" <?= ((int) ($tindakRecord['pelanggaran_id'] ?? 0) === (int) $option['id']) ? 'selected' : '' ?>><?= e($option['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['pelanggaran_id'])): ?><small class="form-error"><?= e($errors['pelanggaran_id']) ?></small><?php endif; ?>
            </div>
            <!-- Pilih pihak yang terlibat dalam tindak lanjut. -->
            <div class="form-group">
                <label for="pihak">Pihak</label>
                <select id="pihak" name="pihak">
                    <?php foreach (parse_db_enum('tindak_lanjut', 'pihak') as $option): ?>
                        <option value="<?= e($option) ?>" <?= (($tindakRecord['pihak'] ?? '') === $option) ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['pihak'])): ?><small class="form-error"><?= e($errors['pihak']) ?></small><?php endif; ?>
            </div>
            <!-- Pilih status progres tindak lanjut. -->
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <?php foreach (parse_db_enum('tindak_lanjut', 'status') as $option): ?>
                        <option value="<?= e($option) ?>" <?= (($tindakRecord['status'] ?? 'draft') === $option) ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['status'])): ?><small class="form-error"><?= e($errors['status']) ?></small><?php endif; ?>
            </div>
            <!-- Input tanggal dan waktu tindak lanjut. -->
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input id="tanggal" name="tanggal" type="datetime-local" value="<?= e(isset($tindakRecord['tanggal']) ? date('Y-m-d\TH:i', strtotime($tindakRecord['tanggal'])) : '') ?>">
                <?php if (isset($errors['tanggal'])): ?><small class="form-error"><?= e($errors['tanggal']) ?></small><?php endif; ?>
            </div>
            <!-- Catatan naratif tindak lanjut. -->
            <div class="form-group full-width">
                <label for="catatan">Catatan</label>
                <textarea id="catatan" name="catatan" rows="4"><?= e($tindakRecord['catatan'] ?? '') ?></textarea>
            </div>
            <!-- Upload dokumen pendukung seperti bukti atau laporan. -->
            <div class="form-group">
                <label for="file_dokumen">Dokumen pendukung</label>
                <input id="file_dokumen" name="file_dokumen" type="file" accept=".pdf,.jpg,.jpeg,.png">
                <?php if (isset($errors['file_dokumen'])): ?><small class="form-error"><?= e($errors['file_dokumen']) ?></small><?php endif; ?>
                <?php if (!empty($tindakRecord['file_dokumen'])): ?>
                    <small class="form-help">Dokumen saat ini: <?= e($tindakRecord['file_dokumen']) ?></small>
                <?php endif; ?>
            </div>
            <!-- Tombol submit untuk menyimpan tindak lanjut. -->
            <div class="form-actions">
                <button class="button button-primary" type="submit">Simpan</button>
            </div>
        </form>
    </section>
<?php // Jika aksi view aktif, tampilkan detail tindak lanjut. ?>
<?php elseif ($action === 'view' && $tindakRecord !== null): ?>
    <section class="content-grid">
        <article class="panel">
            <div class="panel-header">
                <h3>Detail tindak lanjut</h3>
                <?php if (has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU]) && can_edit_tindak_lanjut($tindakRecord)): ?>
                    <a class="button button-secondary small" href="<?= e(route_url('tindak_lanjut', ['action' => 'edit', 'id' => (int) $tindakRecord['id']])) ?>">Edit</a>
                <?php endif; ?>
            </div>
            <!-- Menampilkan ringkasan lengkap tindak lanjut. -->
            <div class="info-list">
                <div><strong>Siswa</strong><span><?= e($tindakRecord['siswa_nama']) ?></span></div>
                <div><strong>Pihak</strong><span><?= e($tindakRecord['pihak']) ?></span></div>
                <div><strong>Status</strong><span><span class="<?= e(badge_class($tindakRecord['status'])) ?>"><?= e($tindakRecord['status']) ?></span></span></div>
                <div><strong>Dibuat oleh</strong><span><?= e($tindakRecord['guru_nama']) ?></span></div>
                <div><strong>Tanggal</strong><span><?= e(format_datetime($tindakRecord['tanggal'])) ?></span></div>
                <div><strong>Catatan</strong><span><?= e($tindakRecord['catatan'] ?? '-') ?></span></div>
            </div>
        </article>
        <article class="panel">
            <div class="panel-header"><h3>Dokumen</h3></div>
            <?php if (!empty($tindakRecord['file_dokumen'])): ?>
                <a class="button button-secondary" href="<?= e(route_url('tindak_lanjut', ['action' => 'download', 'id' => (int) $tindakRecord['id']])) ?>">Unduh dokumen</a>
            <?php else: ?>
                <p class="empty-copy">Belum ada dokumen terlampir.</p>
            <?php endif; ?>
        </article>
    </section>
<?php // Jika tidak sedang create/edit/view, tampilkan daftar tindak lanjut. ?>
<?php else: ?>
    <section class="panel">
        <div class="panel-header">
            <h3>Daftar tindak lanjut</h3>
            <div class="panel-actions">
                <!-- Form pencarian daftar tindak lanjut. -->
                <form method="get" class="inline-form">
                    <input type="hidden" name="page" value="tindak_lanjut">
                    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari siswa atau catatan">
                    <button class="button button-secondary small" type="submit">Cari</button>
                </form>
                <?php if (has_role([ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU])): ?>
                    <a class="button button-primary small" href="<?= e(route_url('tindak_lanjut', ['action' => 'create'])) ?>">Tambah tindak lanjut</a>
                <?php endif; ?>
            </div>
        </div>
        <!-- Tabel daftar tindak lanjut sesuai filter dan role. -->
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Pihak</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Guru</th>
                        <th>Dokumen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tindakRows as $item): ?>
                        <tr>
                            <td><?= e($item['siswa_nama']) ?></td>
                            <td><?= e($item['pihak']) ?></td>
                            <td><span class="<?= e(badge_class($item['status'])) ?>"><?= e($item['status']) ?></span></td>
                            <td><?= e(format_datetime($item['tanggal'])) ?></td>
                            <td><?= e($item['guru_nama']) ?></td>
                            <td><?= !empty($item['file_dokumen']) ? 'Ada' : '-' ?></td>
                            <td><a class="text-link" href="<?= e(route_url('tindak_lanjut', ['action' => 'view', 'id' => (int) $item['id']])) ?>">Lihat</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>
<?php // Memuat penutup layout aplikasi. ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
