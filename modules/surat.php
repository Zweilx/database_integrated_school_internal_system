<?php

// Mengaktifkan mode pengetikan ketat untuk modul surat.
declare(strict_types=1);

// Helper ini mengembalikan status surat yang boleh dipilih oleh user aktif.
if (!function_exists('surat_status_options_for_current_user')) {
    function surat_status_options_for_current_user(): array
    {
        return has_role(ROLE_GURU) ? ['draft'] : parse_db_enum('surat', 'status_surat');
    }
}

// Helper ini menghitung total poin pelanggaran aktif milik seorang siswa.
if (!function_exists('total_poin_siswa')) {
    function total_poin_siswa(int $siswaId): int
    {
        return (int) db_value(
            "SELECT COALESCE(SUM(aturan_pelanggaran.poin), 0)
             FROM pelanggaran
             JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
             WHERE pelanggaran.siswa_id = ? AND pelanggaran.status NOT IN ('draft', 'cancelled')",
            [$siswaId]
        );
    }
}

// Helper ini mengambil detail tabel turunan surat sesuai jenis suratnya.
if (!function_exists('fetch_surat_detail')) {
    function fetch_surat_detail(int $suratId, string $jenisSurat): ?array
    {
        return match ($jenisSurat) {
            'panggilan_ortu' => db_one('SELECT * FROM surat_panggilan_ortu WHERE surat_id = ?', [$suratId]),
            'peringatan' => db_one('SELECT * FROM surat_peringatan WHERE surat_id = ?', [$suratId]),
            'pindah' => db_one('SELECT * FROM surat_pindah WHERE surat_id = ?', [$suratId]),
            default => null,
        };
    }
}

// Helper ini mengubah nomor bulan menjadi angka Romawi untuk format nomor surat.
if (!function_exists('surat_month_to_roman')) {
    function surat_month_to_roman(int $month): string
    {
        $months = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
        ];

        return $months[$month] ?? 'I';
    }
}

// Helper ini membentuk kode sekolah singkat dari nama sekolah.
if (!function_exists('surat_school_code')) {
    function surat_school_code(string $schoolName): string
    {
        $parts = preg_split('/[^A-Z0-9]+/', strtoupper(trim($schoolName)));
        $parts = array_values(array_filter($parts, static fn ($part): bool => $part !== ''));

        if ($parts === []) {
            return 'SEKOLAH';
        }

        $firstPart = array_shift($parts);
        $suffix = implode('', array_map(static fn ($part): string => substr($part, 0, 1), $parts));

        return $suffix !== '' ? $firstPart . '-' . $suffix : $firstPart;
    }
}

// Helper ini membuat nomor surat otomatis berdasarkan tanggal dan profil sekolah.
if (!function_exists('generate_surat_number')) {
    function generate_surat_number(string $tanggalDibuat, int $profilSekolahId): string
    {
        $timestamp = strtotime($tanggalDibuat);

        if ($timestamp === false) {
            throw new RuntimeException('Tanggal dibuat tidak valid untuk membuat nomor surat.');
        }

        $profile = db_one('SELECT nama_sekolah FROM profil_sekolah WHERE id = ?', [$profilSekolahId]);

        if ($profile === null) {
            throw new RuntimeException('Profil sekolah tidak ditemukan.');
        }

        $year = (int) date('Y', $timestamp);
        $month = (int) date('n', $timestamp);
        $lastSequence = (int) db_value(
            'SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(nomor_surat, "/", -1) AS UNSIGNED)), 0)
             FROM surat
             WHERE profil_sekolah_id = ? AND YEAR(tanggal_dibuat) = ? AND MONTH(tanggal_dibuat) = ?',
            [$profilSekolahId, $year, $month]
        );

        return sprintf(
            '421.5/%s/%s/%d/%03d',
            surat_school_code((string) $profile['nama_sekolah']),
            surat_month_to_roman($month),
            $year,
            $lastSequence + 1
        );
    }
}

// Menetapkan judul halaman modul surat.
$pageTitle = 'Surat';
// Menandai menu surat sebagai menu aktif.
$activeMenu = 'surat';
// Mengambil aksi yang diminta dari request, default ke daftar.
$action = request_string('action', 'list');
// Mengambil ID surat target bila tersedia.
$suratId = request_int('id');
// Mengambil kata kunci pencarian daftar surat.
$search = request_string('q', '');
// Mengambil filter status surat.
$statusFilter = request_string('status', '');
// Menyediakan wadah error validasi.
$errors = [];

// Menyediakan wadah record surat yang sedang dibuka.
$suratRecord = null;
// Menyediakan wadah detail surat turunan berdasarkan jenisnya.
$detailRecord = null;
// Jika aksi memerlukan detail surat, ambil record lengkapnya.
if (in_array($action, ['view', 'edit', 'print'], true) && $suratId !== null) {
    $suratRecord = db_one(
        'SELECT surat.*, siswa.nama AS siswa_nama, siswa.nis, kelas.nama_kelas, tahun_ajaran.nama AS tahun_ajaran_nama, profil_sekolah.nama_sekolah, profil_sekolah.alamat, profil_sekolah.kota, profil_sekolah.telp, profil_sekolah.email, guru.nama AS guru_nama
         FROM surat
         JOIN siswa ON siswa.id = surat.siswa_id
         JOIN kelas ON kelas.id = siswa.kelas_id
         JOIN tahun_ajaran ON tahun_ajaran.id = surat.tahun_ajaran_id
         JOIN profil_sekolah ON profil_sekolah.id = surat.profil_sekolah_id
         JOIN guru ON guru.id = surat.dibuat_oleh_guru_id
         WHERE surat.id = ?',
        [$suratId]
    );

    // Jika surat tidak ditemukan, tampilkan halaman 404.
    if ($suratRecord === null) {
        include BASE_PATH . '/pages/not_found.php';
        return;
    }

    // Jika role siswa mencoba membuka surat milik siswa lain, tolak akses.
    if (current_role() === ROLE_SISWA && !can_view_siswa_id((int) $suratRecord['siswa_id'])) {
        include BASE_PATH . '/pages/forbidden.php';
        return;
    }

    // Ambil detail surat spesifik sesuai jenis surat yang tersimpan.
    $detailRecord = fetch_surat_detail((int) $suratRecord['id'], $suratRecord['jenis_surat']);
}

// Jika aksi print aktif, delegasikan render ke halaman cetak khusus.
if ($action === 'print' && $suratRecord !== null) {
    include BASE_PATH . '/pages/surat_print.php';
    return;
}

// Batasi create dan edit hanya untuk role yang boleh mengelola surat.
if (in_array($action, ['create', 'edit'], true) && !can_manage_surat()) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

// Jika mode edit aktif, pastikan surat ini memang boleh diubah oleh user aktif.
if ($action === 'edit' && $suratRecord !== null && !can_edit_surat($suratRecord)) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

// Menangani seluruh submit form surat.
if (is_post()) {
    // Pastikan request POST dilindungi token CSRF.
    require_csrf();

    // Menangani penghapusan surat.
    if ($action === 'delete' && $suratRecord !== null) {
        if (!can_delete_surat($suratRecord)) {
            include BASE_PATH . '/pages/forbidden.php';
            return;
        }

        try {
            db_execute('DELETE FROM surat WHERE id = ?', [$suratRecord['id']]);
            flash('success', 'Surat berhasil dihapus.');
        } catch (Throwable $exception) {
            flash('error', 'Surat tidak dapat dihapus karena terkait dengan data lain.');
        }

        redirect_to(route_url('surat'));
    }

    // Mengambil data input utama surat dari form.
    $siswaId = request_int('siswa_id');
    $jenisSurat = (string) request_string('jenis_surat', '');
    $tanggalDibuat = (string) request_string('tanggal_dibuat', '');
    $tahunAjaranId = request_int('tahun_ajaran_id');
    $profilSekolahId = request_int('profil_sekolah_id', 1);
    $statusSurat = (string) request_string('status_surat', 'draft');

    // Validasi field wajib untuk data induk surat.
    $errors = validate_required(
        ['siswa_id' => $siswaId, 'jenis_surat' => $jenisSurat, 'tanggal_dibuat' => $tanggalDibuat, 'tahun_ajaran_id' => $tahunAjaranId, 'profil_sekolah_id' => $profilSekolahId],
        ['siswa_id' => 'Siswa', 'jenis_surat' => 'Jenis surat', 'tanggal_dibuat' => 'Tanggal dibuat', 'tahun_ajaran_id' => 'Tahun ajaran', 'profil_sekolah_id' => 'Profil sekolah']
    );

    // Pastikan jenis surat valid sesuai ENUM database.
    if (!in_array($jenisSurat, parse_db_enum('surat', 'jenis_surat'), true)) {
        $errors['jenis_surat'] = 'Jenis surat tidak valid.';
    }
    // Pastikan status surat yang dipilih diizinkan untuk role aktif.
    if (!in_array($statusSurat, surat_status_options_for_current_user(), true)) {
        $errors['status_surat'] = 'Status surat tidak diizinkan.';
    }

    // Wadah detail surat turunan yang dibentuk berdasarkan jenis surat.
    $detailData = [];
    // Kumpulkan dan validasi field detail untuk surat panggilan orang tua.
    if ($jenisSurat === 'panggilan_ortu') {
        $detailData = [
            'pelanggaran_id' => request_int('spo_pelanggaran_id'),
            'keputusan_id' => request_int('spo_keputusan_id'),
            'tanggal_panggilan' => request_string('spo_tanggal_panggilan', ''),
            'jam_panggilan' => request_string('spo_jam_panggilan', ''),
            'tempat' => request_string('spo_tempat', ''),
            'alasan' => request_string('spo_alasan', ''),
            'catatan' => request_string('spo_catatan', ''),
        ];
        $errors = array_merge($errors, validate_required($detailData, ['tanggal_panggilan' => 'Tanggal panggilan', 'jam_panggilan' => 'Jam panggilan', 'tempat' => 'Tempat', 'alasan' => 'Alasan']));
    // Kumpulkan dan validasi field detail untuk surat peringatan.
    } elseif ($jenisSurat === 'peringatan') {
        $detailData = [
            'keputusan_id' => request_int('sp_keputusan_id'),
            'tingkat_peringatan' => request_string('sp_tingkat_peringatan', ''),
            'isi_peringatan' => request_string('sp_isi_peringatan', ''),
            'tindak_lanjut' => request_string('sp_tindak_lanjut', ''),
        ];
        $errors = array_merge($errors, validate_required($detailData, ['tingkat_peringatan' => 'Tingkat peringatan', 'isi_peringatan' => 'Isi peringatan']));
    // Kumpulkan dan validasi field detail untuk surat pindah.
    } elseif ($jenisSurat === 'pindah') {
        $detailData = [
            'sekolah_tujuan' => request_string('spindah_sekolah_tujuan', ''),
            'alasan_pindah' => request_string('spindah_alasan_pindah', ''),
            'tanggal_pindah' => request_string('spindah_tanggal_pindah', ''),
            'keterangan' => request_string('spindah_keterangan', ''),
        ];
        $errors = array_merge($errors, validate_required($detailData, ['sekolah_tujuan' => 'Sekolah tujuan', 'alasan_pindah' => 'Alasan pindah']));
    }

    // Jika validasi sukses, simpan data surat beserta detail turunannya dalam satu transaksi.
    if ($errors === []) {
        db_transaction(function () use ($action, $suratRecord, $siswaId, $jenisSurat, $tanggalDibuat, $tahunAjaranId, $profilSekolahId, $statusSurat, $detailData) {
            // Nomor surat dibuat otomatis untuk data baru, atau dipertahankan saat edit.
            $nomorSurat = $action === 'create'
                ? generate_surat_number($tanggalDibuat, $profilSekolahId)
                : (string) ($suratRecord['nomor_surat'] ?? '');

            // Simpan record surat induk.
            if ($action === 'create') {
                db_execute(
                    'INSERT INTO surat (siswa_id, jenis_surat, nomor_surat, tanggal_dibuat, tahun_ajaran_id, profil_sekolah_id, dibuat_oleh_guru_id, status_surat) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [$siswaId, $jenisSurat, $nomorSurat, $tanggalDibuat, $tahunAjaranId, $profilSekolahId, current_guru_id(), $statusSurat]
                );
                $currentId = (int) db()->lastInsertId();
            } else {
                // Saat edit, perbarui record induk lalu hapus detail lama agar bisa ditulis ulang bersih.
                db_execute(
                    'UPDATE surat SET siswa_id = ?, jenis_surat = ?, nomor_surat = ?, tanggal_dibuat = ?, tahun_ajaran_id = ?, profil_sekolah_id = ?, status_surat = ? WHERE id = ?',
                    [$siswaId, $jenisSurat, $nomorSurat, $tanggalDibuat, $tahunAjaranId, $profilSekolahId, $statusSurat, $suratRecord['id']]
                );
                $currentId = (int) $suratRecord['id'];
                db_execute('DELETE FROM surat_panggilan_ortu WHERE surat_id = ?', [$currentId]);
                db_execute('DELETE FROM surat_peringatan WHERE surat_id = ?', [$currentId]);
                db_execute('DELETE FROM surat_pindah WHERE surat_id = ?', [$currentId]);
            }

            // Simpan detail surat ke tabel turunan yang sesuai jenis surat.
            if ($jenisSurat === 'panggilan_ortu') {
                db_execute(
                    'INSERT INTO surat_panggilan_ortu (surat_id, pelanggaran_id, keputusan_id, tanggal_panggilan, jam_panggilan, tempat, alasan, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [$currentId, $detailData['pelanggaran_id'] ?: null, $detailData['keputusan_id'] ?: null, $detailData['tanggal_panggilan'], $detailData['jam_panggilan'], $detailData['tempat'], $detailData['alasan'], $detailData['catatan'] !== '' ? $detailData['catatan'] : null]
                );
            } elseif ($jenisSurat === 'peringatan') {
                // Untuk surat peringatan, snapshot poin diambil dari keputusan terkait atau dihitung langsung.
                $snapshot = !empty($detailData['keputusan_id']) ? (int) db_value('SELECT total_poin_snapshot FROM keputusan_siswa WHERE id = ?', [$detailData['keputusan_id']]) : total_poin_siswa($siswaId);
                db_execute(
                    'INSERT INTO surat_peringatan (surat_id, keputusan_id, tingkat_peringatan, total_poin_snapshot, isi_peringatan, tindak_lanjut) VALUES (?, ?, ?, ?, ?, ?)',
                    [$currentId, $detailData['keputusan_id'] ?: null, $detailData['tingkat_peringatan'], $snapshot, $detailData['isi_peringatan'], $detailData['tindak_lanjut'] !== '' ? $detailData['tindak_lanjut'] : null]
                );
            } else {
                db_execute(
                    'INSERT INTO surat_pindah (surat_id, sekolah_tujuan, alasan_pindah, tanggal_pindah, keterangan) VALUES (?, ?, ?, ?, ?)',
                    [$currentId, $detailData['sekolah_tujuan'], $detailData['alasan_pindah'], $detailData['tanggal_pindah'] !== '' ? $detailData['tanggal_pindah'] : null, $detailData['keterangan'] !== '' ? $detailData['keterangan'] : null]
                );
            }

            // Catat aktivitas create atau update surat ke log.
            log_activity($action === 'create' ? 'create_surat' : 'update_surat', 'surat', [
                'referensi_tabel' => 'surat',
                'referensi_id' => $currentId,
                'deskripsi' => sprintf('%s %s surat %s.', current_user()['display_name'], $action === 'create' ? 'membuat' : 'memperbarui', $nomorSurat),
            ]);
        });

        flash('success', 'Surat berhasil disimpan.');
        redirect_to(route_url('surat'));
    }
}

// Menyusun filter WHERE daftar surat secara dinamis.
$where = [];
$params = [];
// Cari berdasarkan nama siswa atau nomor surat.
if ($search !== '') { $where[] = '(siswa.nama LIKE CONCAT("%", ?, "%") OR surat.nomor_surat LIKE CONCAT("%", ?, "%"))'; array_push($params, $search, $search); }
// Filter berdasarkan status surat.
if ($statusFilter !== '') { $where[] = 'surat.status_surat = ?'; $params[] = $statusFilter; }
// Guru hanya melihat surat yang ia buat.
if (current_role() === ROLE_GURU) { $where[] = 'surat.dibuat_oleh_guru_id = ?'; $params[] = current_guru_id(); }
// Siswa hanya melihat surat miliknya sendiri.
if (current_role() === ROLE_SISWA) { $where[] = 'surat.siswa_id = ?'; $params[] = current_siswa_id(); }

// Menyusun query utama daftar surat.
$sql = 'SELECT surat.*, siswa.nama AS siswa_nama, guru.nama AS guru_nama FROM surat JOIN siswa ON siswa.id = surat.siswa_id JOIN guru ON guru.id = surat.dibuat_oleh_guru_id';
if ($where !== []) { $sql .= ' WHERE ' . implode(' AND ', $where); }
$sql .= ' ORDER BY surat.tanggal_dibuat DESC, surat.id DESC';

// Menjalankan query daftar surat dan mengambil seluruh opsi yang dibutuhkan form.
$suratRows = db_all($sql, $params);
$siswaOptions = db_all('SELECT id, CONCAT(nis, " - ", nama) AS label FROM siswa ORDER BY nama');
$tahunOptions = db_all('SELECT id, nama FROM tahun_ajaran ORDER BY tanggal_mulai DESC');
$profilOptions = db_all('SELECT id, nama_sekolah AS label FROM profil_sekolah ORDER BY id');
$pelanggaranOptions = db_all('SELECT pelanggaran.id, CONCAT(siswa.nama, " - ", aturan_pelanggaran.nama) AS label FROM pelanggaran JOIN siswa ON siswa.id = pelanggaran.siswa_id JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id ORDER BY pelanggaran.tanggal_kejadian DESC');
$keputusanOptions = db_all('SELECT keputusan_siswa.id, CONCAT(siswa.nama, " - ", keputusan_siswa.jenis_keputusan, " - ", keputusan_siswa.status) AS label FROM keputusan_siswa JOIN siswa ON siswa.id = keputusan_siswa.siswa_id ORDER BY keputusan_siswa.tanggal_keputusan DESC');
// Tampilkan nomor surat yang sudah ada atau placeholder jika surat baru belum disimpan.
$nomorSuratDisplay = $suratRecord['nomor_surat'] ?? 'Otomatis saat surat disimpan';

// Memuat layout aplikasi bagian atas.
include BASE_PATH . '/layouts/app_top.php';
?>
<?php // Jika aksi create atau edit aktif, tampilkan form surat. ?>
<?php if ($action === 'create' || ($action === 'edit' && $suratRecord !== null)): ?>
    <section class="panel">
        <div class="panel-header">
            <h3><?= $action === 'create' ? 'Buat surat' : 'Edit surat' ?></h3>
            <a class="button button-secondary small" href="<?= e(route_url('surat')) ?>">Kembali</a>
        </div>
        <!-- Form induk surat. Detail turunan ditampilkan dinamis berdasarkan jenis surat. -->
        <form method="post" class="form-grid" data-surat-form>
            <?= csrf_field() ?>
            <div class="form-group"><label for="siswa_id">Siswa</label><select id="siswa_id" name="siswa_id"><option value="">Pilih siswa</option><?php foreach ($siswaOptions as $option): ?><option value="<?= e((string) $option['id']) ?>" <?= ((int) ($suratRecord['siswa_id'] ?? 0) === (int) $option['id']) ? 'selected' : '' ?>><?= e($option['label']) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label for="jenis_surat">Jenis Surat</label><select id="jenis_surat" name="jenis_surat" data-surat-type><?php foreach (parse_db_enum('surat', 'jenis_surat') as $option): ?><option value="<?= e($option) ?>" <?= (($suratRecord['jenis_surat'] ?? 'panggilan_ortu') === $option) ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label for="nomor_surat_display">Nomor Surat</label><input id="nomor_surat_display" type="text" value="<?= e($nomorSuratDisplay) ?>" readonly><small class="form-help">Nomor surat dibuat otomatis oleh sistem saat data disimpan.</small></div>
            <div class="form-group"><label for="tanggal_dibuat">Tanggal Dibuat</label><input id="tanggal_dibuat" name="tanggal_dibuat" type="date" value="<?= e($suratRecord['tanggal_dibuat'] ?? '') ?>"></div>
            <div class="form-group"><label for="tahun_ajaran_id">Tahun Ajaran</label><select id="tahun_ajaran_id" name="tahun_ajaran_id"><?php foreach ($tahunOptions as $option): ?><option value="<?= e((string) $option['id']) ?>" <?= ((int) ($suratRecord['tahun_ajaran_id'] ?? 0) === (int) $option['id']) ? 'selected' : '' ?>><?= e($option['nama']) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label for="profil_sekolah_id">Profil Sekolah</label><select id="profil_sekolah_id" name="profil_sekolah_id"><?php foreach ($profilOptions as $option): ?><option value="<?= e((string) $option['id']) ?>" <?= ((int) ($suratRecord['profil_sekolah_id'] ?? 1) === (int) $option['id']) ? 'selected' : '' ?>><?= e($option['label']) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label for="status_surat">Status</label><select id="status_surat" name="status_surat"><?php foreach (surat_status_options_for_current_user() as $option): ?><option value="<?= e($option) ?>" <?= (($suratRecord['status_surat'] ?? 'draft') === $option) ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select><?php if (isset($errors['status_surat'])): ?><small class="form-error"><?= e($errors['status_surat']) ?></small><?php endif; ?></div>

            <!-- Detail khusus untuk surat panggilan orang tua. -->
            <div class="detail-group full-width" data-detail-group="panggilan_ortu">
                <h4 class="section-title">Detail Panggilan Orang Tua</h4>
                <div class="nested-grid">
                    <div class="form-group"><label for="spo_pelanggaran_id">Pelanggaran</label><select id="spo_pelanggaran_id" name="spo_pelanggaran_id"><option value="">Opsional</option><?php foreach ($pelanggaranOptions as $option): ?><option value="<?= e((string) $option['id']) ?>" <?= ((int) ($detailRecord['pelanggaran_id'] ?? 0) === (int) $option['id']) ? 'selected' : '' ?>><?= e($option['label']) ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="spo_keputusan_id">Keputusan</label><select id="spo_keputusan_id" name="spo_keputusan_id"><option value="">Opsional</option><?php foreach ($keputusanOptions as $option): ?><option value="<?= e((string) $option['id']) ?>" <?= ((int) ($detailRecord['keputusan_id'] ?? 0) === (int) $option['id']) ? 'selected' : '' ?>><?= e($option['label']) ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="spo_tanggal_panggilan">Tanggal Panggilan</label><input id="spo_tanggal_panggilan" name="spo_tanggal_panggilan" type="date" value="<?= e($detailRecord['tanggal_panggilan'] ?? '') ?>"></div>
                    <div class="form-group"><label for="spo_jam_panggilan">Jam Panggilan</label><input id="spo_jam_panggilan" name="spo_jam_panggilan" type="time" value="<?= e($detailRecord['jam_panggilan'] ?? '') ?>"></div>
                    <div class="form-group full-width"><label for="spo_tempat">Tempat</label><input id="spo_tempat" name="spo_tempat" type="text" value="<?= e($detailRecord['tempat'] ?? '') ?>"></div>
                    <div class="form-group full-width"><label for="spo_alasan">Alasan</label><textarea id="spo_alasan" name="spo_alasan" rows="3"><?= e($detailRecord['alasan'] ?? '') ?></textarea></div>
                    <div class="form-group full-width"><label for="spo_catatan">Catatan</label><textarea id="spo_catatan" name="spo_catatan" rows="2"><?= e($detailRecord['catatan'] ?? '') ?></textarea></div>
                </div>
            </div>

            <!-- Detail khusus untuk surat peringatan. -->
            <div class="detail-group full-width" data-detail-group="peringatan">
                <h4 class="section-title">Detail Surat Peringatan</h4>
                <div class="nested-grid">
                    <div class="form-group"><label for="sp_keputusan_id">Keputusan</label><select id="sp_keputusan_id" name="sp_keputusan_id"><option value="">Opsional</option><?php foreach ($keputusanOptions as $option): ?><option value="<?= e((string) $option['id']) ?>" <?= ((int) ($detailRecord['keputusan_id'] ?? 0) === (int) $option['id']) ? 'selected' : '' ?>><?= e($option['label']) ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label for="sp_tingkat_peringatan">Tingkat Peringatan</label><select id="sp_tingkat_peringatan" name="sp_tingkat_peringatan"><option value="SP1" <?= ($detailRecord['tingkat_peringatan'] ?? '') === 'SP1' ? 'selected' : '' ?>>SP1</option><option value="SP2" <?= ($detailRecord['tingkat_peringatan'] ?? '') === 'SP2' ? 'selected' : '' ?>>SP2</option><option value="SP3" <?= ($detailRecord['tingkat_peringatan'] ?? '') === 'SP3' ? 'selected' : '' ?>>SP3</option></select></div>
                    <div class="form-group full-width"><label for="sp_isi_peringatan">Isi Peringatan</label><textarea id="sp_isi_peringatan" name="sp_isi_peringatan" rows="4"><?= e($detailRecord['isi_peringatan'] ?? '') ?></textarea></div>
                    <div class="form-group full-width"><label for="sp_tindak_lanjut">Tindak Lanjut</label><textarea id="sp_tindak_lanjut" name="sp_tindak_lanjut" rows="3"><?= e($detailRecord['tindak_lanjut'] ?? '') ?></textarea></div>
                </div>
            </div>

            <!-- Detail khusus untuk surat pindah sekolah. -->
            <div class="detail-group full-width" data-detail-group="pindah">
                <h4 class="section-title">Detail Surat Pindah</h4>
                <div class="nested-grid">
                    <div class="form-group full-width"><label for="spindah_sekolah_tujuan">Sekolah Tujuan</label><input id="spindah_sekolah_tujuan" name="spindah_sekolah_tujuan" type="text" value="<?= e($detailRecord['sekolah_tujuan'] ?? '') ?>"></div>
                    <div class="form-group full-width"><label for="spindah_alasan_pindah">Alasan Pindah</label><textarea id="spindah_alasan_pindah" name="spindah_alasan_pindah" rows="3"><?= e($detailRecord['alasan_pindah'] ?? '') ?></textarea></div>
                    <div class="form-group"><label for="spindah_tanggal_pindah">Tanggal Pindah</label><input id="spindah_tanggal_pindah" name="spindah_tanggal_pindah" type="date" value="<?= e($detailRecord['tanggal_pindah'] ?? '') ?>"></div>
                    <div class="form-group full-width"><label for="spindah_keterangan">Keterangan</label><textarea id="spindah_keterangan" name="spindah_keterangan" rows="2"><?= e($detailRecord['keterangan'] ?? '') ?></textarea></div>
                </div>
            </div>

            <div class="form-actions"><button class="button button-primary" type="submit">Simpan surat</button></div>
        </form>
    </section>
    <?php // Saat edit dan user punya hak hapus, tampilkan panel hapus surat. ?>
    <?php if ($action === 'edit' && can_delete_surat($suratRecord)): ?>
        <section class="panel"><div class="panel-header"><h3>Hapus surat</h3></div><form method="post" action="<?= e(route_url('surat', ['action' => 'delete', 'id' => (int) $suratRecord['id']])) ?>" onsubmit="return confirm('Hapus surat ini?');"><?= csrf_field() ?><button class="button button-danger" type="submit">Hapus surat</button></form></section>
    <?php endif; ?>
<?php // Jika aksi view aktif, tampilkan detail surat. ?>
<?php elseif ($action === 'view' && $suratRecord !== null): ?>
    <section class="content-grid">
        <article class="panel">
            <div class="panel-header"><h3>Detail surat</h3><div class="panel-actions"><a class="button button-secondary small" href="<?= e(route_url('surat', ['action' => 'print', 'id' => (int) $suratRecord['id']])) ?>" target="_blank">Print</a><?php if (can_manage_surat() && can_edit_surat($suratRecord)): ?><a class="button button-secondary small" href="<?= e(route_url('surat', ['action' => 'edit', 'id' => (int) $suratRecord['id']])) ?>">Edit</a><?php endif; ?></div></div>
            <!-- Menampilkan metadata utama surat. -->
            <div class="info-list">
                <div><strong>Nomor surat</strong><span><?= e($suratRecord['nomor_surat']) ?></span></div>
                <div><strong>Jenis surat</strong><span><?= e($suratRecord['jenis_surat']) ?></span></div>
                <div><strong>Siswa</strong><span><?= e($suratRecord['siswa_nama']) ?></span></div>
                <div><strong>Kelas</strong><span><?= e($suratRecord['nama_kelas']) ?></span></div>
                <div><strong>Status</strong><span><span class="<?= e(badge_class($suratRecord['status_surat'])) ?>"><?= e($suratRecord['status_surat']) ?></span></span></div>
                <div><strong>Tanggal dibuat</strong><span><?= e(format_date($suratRecord['tanggal_dibuat'])) ?></span></div>
                <div><strong>Dibuat oleh</strong><span><?= e($suratRecord['guru_nama']) ?></span></div>
            </div>
        </article>
        <article class="panel">
            <div class="panel-header"><h3>Isi surat</h3></div>
            <!-- Isi surat ditampilkan sesuai jenis surat yang dipilih. -->
            <?php if ($suratRecord['jenis_surat'] === 'panggilan_ortu' && $detailRecord !== null): ?><div class="info-list"><div><strong>Tanggal panggilan</strong><span><?= e(format_date($detailRecord['tanggal_panggilan'])) ?></span></div><div><strong>Jam</strong><span><?= e($detailRecord['jam_panggilan']) ?></span></div><div><strong>Tempat</strong><span><?= e($detailRecord['tempat']) ?></span></div><div><strong>Alasan</strong><span><?= e($detailRecord['alasan']) ?></span></div><div><strong>Catatan</strong><span><?= e($detailRecord['catatan'] ?? '-') ?></span></div></div><?php endif; ?>
            <?php if ($suratRecord['jenis_surat'] === 'peringatan' && $detailRecord !== null): ?><div class="info-list"><div><strong>Tingkat</strong><span><?= e($detailRecord['tingkat_peringatan']) ?></span></div><div><strong>Poin snapshot</strong><span><?= e((string) $detailRecord['total_poin_snapshot']) ?></span></div><div><strong>Isi</strong><span><?= e($detailRecord['isi_peringatan']) ?></span></div><div><strong>Tindak lanjut</strong><span><?= e($detailRecord['tindak_lanjut'] ?? '-') ?></span></div></div><?php endif; ?>
            <?php if ($suratRecord['jenis_surat'] === 'pindah' && $detailRecord !== null): ?><div class="info-list"><div><strong>Sekolah tujuan</strong><span><?= e($detailRecord['sekolah_tujuan']) ?></span></div><div><strong>Alasan pindah</strong><span><?= e($detailRecord['alasan_pindah']) ?></span></div><div><strong>Tanggal pindah</strong><span><?= e(format_date($detailRecord['tanggal_pindah'])) ?></span></div><div><strong>Keterangan</strong><span><?= e($detailRecord['keterangan'] ?? '-') ?></span></div></div><?php endif; ?>
        </article>
    </section>
<?php // Jika tidak sedang create/edit/view, tampilkan daftar surat. ?>
<?php else: ?>
    <section class="panel">
        <div class="panel-header">
            <h3>Daftar surat</h3>
            <div class="panel-actions">
                <!-- Form pencarian nomor surat atau nama siswa serta filter status surat. -->
                <form method="get" class="inline-form"><input type="hidden" name="page" value="surat"><input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari nomor surat atau siswa"><select name="status"><option value="">Semua status</option><?php foreach (parse_db_enum('surat', 'status_surat') as $option): ?><option value="<?= e($option) ?>" <?= $statusFilter === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select><button class="button button-secondary small" type="submit">Filter</button></form>
                <?php if (can_manage_surat()): ?><a class="button button-primary small" href="<?= e(route_url('surat', ['action' => 'create'])) ?>">Buat surat</a><?php endif; ?>
            </div>
        </div>
        <!-- Tabel daftar seluruh surat sesuai filter dan hak akses user. -->
        <div class="table-wrapper"><table class="table"><thead><tr><th>Nomor</th><th>Jenis</th><th>Siswa</th><th>Tanggal</th><th>Status</th><th>Dibuat oleh</th><th>Aksi</th></tr></thead><tbody><?php foreach ($suratRows as $item): ?><tr><td><?= e($item['nomor_surat']) ?></td><td><?= e($item['jenis_surat']) ?></td><td><?= e($item['siswa_nama']) ?></td><td><?= e(format_date($item['tanggal_dibuat'])) ?></td><td><span class="<?= e(badge_class($item['status_surat'])) ?>"><?= e($item['status_surat']) ?></span></td><td><?= e($item['guru_nama']) ?></td><td><a class="text-link" href="<?= e(route_url('surat', ['action' => 'view', 'id' => (int) $item['id']])) ?>">Lihat</a></td></tr><?php endforeach; ?></tbody></table></div>
    </section>
<?php endif; ?>
<?php // Memuat penutup layout aplikasi. ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
