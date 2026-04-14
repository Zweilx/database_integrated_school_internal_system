<?php

// Mengaktifkan mode pengetikan ketat untuk modul log aktivitas.
declare(strict_types=1);

// Menetapkan judul halaman log aktivitas.
$pageTitle = 'Log Aktivitas';
// Menandai menu log sebagai menu aktif.
$activeMenu = 'logs';
// Mengambil kata kunci pencarian bebas.
$search = request_string('q', '');
// Mengambil filter modul.
$moduleFilter = request_string('modul', '');
// Mengambil filter aksi.
$actionFilter = request_string('aksi', '');

// Menyediakan array kondisi WHERE dinamis.
$where = [];
// Menyediakan parameter terikat untuk query dinamis.
$params = [];

// Jika ada kata kunci, cari pada nama pengguna dan deskripsi log.
if ($search !== '') {
    $where[] = '(users.nama_tampil LIKE CONCAT("%", ?, "%") OR log_aktivitas.deskripsi LIKE CONCAT("%", ?, "%"))';
    array_push($params, $search, $search);
}

// Jika modul dipilih, batasi hanya pada modul tersebut.
if ($moduleFilter !== '') {
    $where[] = 'log_aktivitas.modul = ?';
    $params[] = $moduleFilter;
}

// Jika aksi dipilih, batasi hanya pada aksi tersebut.
if ($actionFilter !== '') {
    $where[] = 'log_aktivitas.aksi = ?';
    $params[] = $actionFilter;
}

// Menyusun query dasar log beserta relasi nama pengguna dan guru.
$sql = 'SELECT log_aktivitas.*, users.nama_tampil, guru.nama AS guru_nama
        FROM log_aktivitas
        JOIN users ON users.id = log_aktivitas.user_id
        LEFT JOIN guru ON guru.id = log_aktivitas.guru_id';

// Tambahkan bagian WHERE bila memang ada filter aktif.
if ($where !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

// Urutkan log terbaru terlebih dahulu dan batasi jumlah hasil.
$sql .= ' ORDER BY log_aktivitas.created_at DESC LIMIT 200';

// Menjalankan query log final.
$logRows = db_all($sql, $params);
// Mengambil daftar modul unik untuk dropdown filter.
$modules = db_all('SELECT DISTINCT modul FROM log_aktivitas ORDER BY modul ASC');
// Mengambil daftar aksi unik untuk dropdown filter.
$actions = db_all('SELECT DISTINCT aksi FROM log_aktivitas ORDER BY aksi ASC');

// Memuat layout aplikasi.
include BASE_PATH . '/layouts/app_top.php';
?>
<section class="panel">
    <div class="panel-header">
        <h3>Riwayat aktivitas</h3>
        <!-- Form filter log berdasarkan pencarian teks, modul, dan aksi. -->
        <form method="get" class="inline-form">
            <input type="hidden" name="page" value="logs">
            <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari pengguna atau deskripsi">
            <select name="modul">
                <option value="">Semua modul</option>
                <?php foreach ($modules as $module): ?>
                    <option value="<?= e($module['modul']) ?>" <?= $moduleFilter === $module['modul'] ? 'selected' : '' ?>><?= e($module['modul']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="aksi">
                <option value="">Semua aksi</option>
                <?php foreach ($actions as $item): ?>
                    <option value="<?= e($item['aksi']) ?>" <?= $actionFilter === $item['aksi'] ? 'selected' : '' ?>><?= e($item['aksi']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="button button-secondary small" type="submit">Filter</button>
        </form>
    </div>

    <!-- Tabel daftar log aktivitas terbaru. -->
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Guru</th>
                    <th>Aksi</th>
                    <th>Modul</th>
                    <th>Referensi</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logRows as $log): ?>
                    <tr>
                        <td><?= e(format_datetime($log['created_at'])) ?></td>
                        <td><?= e($log['nama_tampil']) ?></td>
                        <td><?= e($log['guru_nama'] ?? '-') ?></td>
                        <td><span class="<?= e(badge_class($log['aksi'])) ?>"><?= e($log['aksi']) ?></span></td>
                        <td><?= e($log['modul']) ?></td>
                        <td><?= e(($log['referensi_tabel'] ?? '-') . ' #' . ($log['referensi_id'] ?? '-')) ?></td>
                        <td><?= e($log['deskripsi'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php // Memuat penutup layout aplikasi. ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
