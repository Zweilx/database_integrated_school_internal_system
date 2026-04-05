<?php

declare(strict_types=1);

$pageTitle = 'Log Aktivitas';
$activeMenu = 'logs';
$search = request_string('q', '');
$moduleFilter = request_string('modul', '');
$actionFilter = request_string('aksi', '');

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(users.nama_tampil LIKE CONCAT("%", ?, "%") OR log_aktivitas.deskripsi LIKE CONCAT("%", ?, "%"))';
    array_push($params, $search, $search);
}

if ($moduleFilter !== '') {
    $where[] = 'log_aktivitas.modul = ?';
    $params[] = $moduleFilter;
}

if ($actionFilter !== '') {
    $where[] = 'log_aktivitas.aksi = ?';
    $params[] = $actionFilter;
}

$sql = 'SELECT log_aktivitas.*, users.nama_tampil, guru.nama AS guru_nama
        FROM log_aktivitas
        JOIN users ON users.id = log_aktivitas.user_id
        LEFT JOIN guru ON guru.id = log_aktivitas.guru_id';

if ($where !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY log_aktivitas.created_at DESC LIMIT 200';

$logRows = db_all($sql, $params);
$modules = db_all('SELECT DISTINCT modul FROM log_aktivitas ORDER BY modul ASC');
$actions = db_all('SELECT DISTINCT aksi FROM log_aktivitas ORDER BY aksi ASC');

include BASE_PATH . '/layouts/app_top.php';
?>
<section class="panel">
    <div class="panel-header">
        <h3>Riwayat aktivitas</h3>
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
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
