<?php

declare(strict_types=1);

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
$role = current_role();
$user = current_user();

$recentLogs = [];
$recentPelanggaran = [];
$statCards = [];
$quickLinks = [];
$studentSummary = null;
$latestTindakLanjut = null;
$latestKeputusan = null;
$latestSurat = null;
$waliClassSummary = [];

if ($role === ROLE_KEPALA_SEKOLAH) {
    $statCards = [
        ['label' => 'Total Users', 'value' => (int) db_value('SELECT COUNT(*) FROM users')],
        ['label' => 'Total Guru', 'value' => (int) db_value('SELECT COUNT(*) FROM guru')],
        ['label' => 'Total Siswa', 'value' => (int) db_value('SELECT COUNT(*) FROM siswa')],
        ['label' => 'Total Pelanggaran', 'value' => (int) db_value('SELECT COUNT(*) FROM pelanggaran')],
        ['label' => 'Keputusan Siswa', 'value' => (int) db_value('SELECT COUNT(*) FROM keputusan_siswa')],
        ['label' => 'Total Surat', 'value' => (int) db_value('SELECT COUNT(*) FROM surat')],
    ];

    $recentLogs = db_all(
        'SELECT log_aktivitas.*, users.nama_tampil
         FROM log_aktivitas
         JOIN users ON users.id = log_aktivitas.user_id
         ORDER BY log_aktivitas.created_at DESC
         LIMIT 8'
    );

    $recentPelanggaran = db_all(
        'SELECT pelanggaran.id, siswa.nama AS siswa_nama, aturan_pelanggaran.nama AS aturan_nama, aturan_pelanggaran.poin, pelanggaran.status, pelanggaran.tanggal_kejadian
         FROM pelanggaran
         JOIN siswa ON siswa.id = pelanggaran.siswa_id
         JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
         ORDER BY pelanggaran.tanggal_kejadian DESC
         LIMIT 6'
    );

    $quickLinks = [
        ['label' => 'Kelola akun', 'url' => route_url('users')],
        ['label' => 'Data siswa', 'url' => route_url('siswa')],
        ['label' => 'Pelanggaran', 'url' => route_url('pelanggaran')],
        ['label' => 'Surat', 'url' => route_url('surat')],
    ];
} elseif ($role === ROLE_MANAJEMEN) {
    $statCards = [
        ['label' => 'Data Guru', 'value' => (int) db_value('SELECT COUNT(*) FROM guru')],
        ['label' => 'Data Siswa', 'value' => (int) db_value('SELECT COUNT(*) FROM siswa')],
        ['label' => 'Data Pelanggaran', 'value' => (int) db_value('SELECT COUNT(*) FROM pelanggaran')],
        ['label' => 'Total Surat', 'value' => (int) db_value('SELECT COUNT(*) FROM surat')],
        ['label' => 'Keputusan Draft', 'value' => (int) db_value("SELECT COUNT(*) FROM keputusan_siswa WHERE status = 'draft'")],
        ['label' => 'Surat Draft', 'value' => (int) db_value("SELECT COUNT(*) FROM surat WHERE status_surat = 'draft'")],
    ];

    $recentLogs = db_all(
        'SELECT log_aktivitas.*, users.nama_tampil
         FROM log_aktivitas
         JOIN users ON users.id = log_aktivitas.user_id
         ORDER BY log_aktivitas.created_at DESC
         LIMIT 8'
    );

    $recentPelanggaran = db_all(
        'SELECT pelanggaran.id, siswa.nama AS siswa_nama, aturan_pelanggaran.nama AS aturan_nama, aturan_pelanggaran.poin, pelanggaran.status, pelanggaran.tanggal_kejadian
         FROM pelanggaran
         JOIN siswa ON siswa.id = pelanggaran.siswa_id
         JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
         ORDER BY pelanggaran.tanggal_kejadian DESC
         LIMIT 6'
    );

    $quickLinks = [
        ['label' => 'Tambah pelanggaran', 'url' => route_url('pelanggaran', ['action' => 'create'])],
        ['label' => 'Buat keputusan', 'url' => route_url('keputusan', ['action' => 'create'])],
        ['label' => 'Buat surat', 'url' => route_url('surat', ['action' => 'create'])],
        ['label' => 'Log aktivitas', 'url' => route_url('logs')],
    ];
} elseif ($role === ROLE_GURU) {
    $guruId = (int) ($user['guru_id'] ?? 0);

    $statCards = [
        ['label' => 'Pelanggaran Dicatat', 'value' => (int) db_value('SELECT COUNT(*) FROM pelanggaran WHERE dicatat_oleh_guru_id = ?', [$guruId])],
        ['label' => 'Tindak Lanjut Dibuat', 'value' => (int) db_value('SELECT COUNT(*) FROM tindak_lanjut WHERE dibuat_oleh_guru_id = ?', [$guruId])],
        ['label' => 'Surat Dibuat', 'value' => (int) db_value('SELECT COUNT(*) FROM surat WHERE dibuat_oleh_guru_id = ?', [$guruId])],
    ];

    $recentPelanggaran = db_all(
        'SELECT pelanggaran.id, siswa.nama AS siswa_nama, aturan_pelanggaran.nama AS aturan_nama, aturan_pelanggaran.poin, pelanggaran.status, pelanggaran.tanggal_kejadian
         FROM pelanggaran
         JOIN siswa ON siswa.id = pelanggaran.siswa_id
         JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
         WHERE pelanggaran.dicatat_oleh_guru_id = ?
         ORDER BY pelanggaran.tanggal_kejadian DESC
         LIMIT 6',
        [$guruId]
    );

    $waliClassSummary = db_all(
        'SELECT kelas.nama_kelas, COUNT(siswa.id) AS total_siswa
         FROM kelas
         LEFT JOIN siswa ON siswa.kelas_id = kelas.id
         WHERE kelas.wali_guru_id = ?
         GROUP BY kelas.id
         ORDER BY kelas.nama_kelas ASC',
        [$guruId]
    );

    $quickLinks = [
        ['label' => 'Tambah pelanggaran', 'url' => route_url('pelanggaran', ['action' => 'create'])],
        ['label' => 'Tambah tindak lanjut', 'url' => route_url('tindak_lanjut', ['action' => 'create'])],
        ['label' => 'Buat surat draft', 'url' => route_url('surat', ['action' => 'create'])],
    ];
} elseif ($role === ROLE_SISWA) {
    $siswaId = (int) ($user['siswa_id'] ?? 0);

    $studentSummary = db_one(
        'SELECT siswa.*, kelas.nama_kelas, angkatan.nama AS angkatan_nama
         FROM siswa
         JOIN kelas ON kelas.id = siswa.kelas_id
         JOIN angkatan ON angkatan.id = siswa.angkatan_id
         WHERE siswa.id = ?',
        [$siswaId]
    );

    $totalPelanggaran = (int) db_value(
        "SELECT COUNT(*) FROM pelanggaran WHERE siswa_id = ? AND status NOT IN ('draft', 'cancelled')",
        [$siswaId]
    );
    $totalPoin = (int) db_value(
        "SELECT COALESCE(SUM(aturan_pelanggaran.poin), 0)
         FROM pelanggaran
         JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
         WHERE pelanggaran.siswa_id = ? AND pelanggaran.status NOT IN ('draft', 'cancelled')",
        [$siswaId]
    );

    $statCards = [
        ['label' => 'Kelas', 'value' => $studentSummary['nama_kelas'] ?? '-'],
        ['label' => 'Angkatan', 'value' => $studentSummary['angkatan_nama'] ?? '-'],
        ['label' => 'Total Pelanggaran', 'value' => $totalPelanggaran],
        ['label' => 'Total Poin', 'value' => $totalPoin],
    ];

    $recentPelanggaran = db_all(
        'SELECT pelanggaran.id, aturan_pelanggaran.nama AS aturan_nama, aturan_pelanggaran.poin, pelanggaran.status, pelanggaran.tanggal_kejadian
         FROM pelanggaran
         JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
         WHERE pelanggaran.siswa_id = ?
         ORDER BY pelanggaran.tanggal_kejadian DESC
         LIMIT 6',
        [$siswaId]
    );

    $latestTindakLanjut = db_one(
        'SELECT tindak_lanjut.*, pelanggaran.id AS pelanggaran_id
         FROM tindak_lanjut
         JOIN pelanggaran ON pelanggaran.id = tindak_lanjut.pelanggaran_id
         WHERE pelanggaran.siswa_id = ?
         ORDER BY tindak_lanjut.tanggal DESC
         LIMIT 1',
        [$siswaId]
    );

    $latestKeputusan = db_one(
        'SELECT * FROM keputusan_siswa WHERE siswa_id = ? ORDER BY tanggal_keputusan DESC, id DESC LIMIT 1',
        [$siswaId]
    );

    $latestSurat = db_one(
        'SELECT * FROM surat WHERE siswa_id = ? ORDER BY tanggal_dibuat DESC, id DESC LIMIT 1',
        [$siswaId]
    );
}

include BASE_PATH . '/layouts/app_top.php';
?>
<section class="hero-card">
    <div>
        <p class="eyebrow">Ringkasan peran</p>
        <h2>Welcome, <?= e($user['display_name']) ?></h2>
        <p class="muted">Peran aktif Anda: <?= e(format_role_name($role)) ?>.</p>
    </div>
    <?php if ($quickLinks !== []): ?>
        <div class="quick-links">
            <?php foreach ($quickLinks as $link): ?>
                <a class="button button-secondary" href="<?= e($link['url']) ?>"><?= e($link['label']) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="stats-grid">
    <?php foreach ($statCards as $card): ?>
        <article class="stat-card">
            <div class="stat-label"><?= e((string) $card['label']) ?></div>
            <div class="stat-value"><?= e((string) $card['value']) ?></div>
        </article>
    <?php endforeach; ?>
</section>

<?php if ($role === ROLE_SISWA): ?>
    <section class="content-grid">
        <article class="panel">
            <div class="panel-header">
                <h3>Pelanggaran Terbaru</h3>
            </div>
            <?php if ($recentPelanggaran === []): ?>
                <p class="empty-copy">Belum ada catatan pelanggaran.</p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Aturan</th>
                                <th>Poin</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPelanggaran as $item): ?>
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
            <div class="panel-header">
                <h3>Ringkasan Pribadi</h3>
            </div>
            <div class="info-list">
                <div><strong>Kelas</strong><span><?= e($studentSummary['nama_kelas'] ?? '-') ?></span></div>
                <div><strong>Angkatan</strong><span><?= e($studentSummary['angkatan_nama'] ?? '-') ?></span></div>
                <div><strong>Tindak lanjut terbaru</strong><span><?= e($latestTindakLanjut['status'] ?? '-') ?></span></div>
                <div><strong>Keputusan terbaru</strong><span><?= e($latestKeputusan['jenis_keputusan'] ?? '-') ?></span></div>
                <div><strong>Surat terbaru</strong><span><?= e($latestSurat['jenis_surat'] ?? '-') ?></span></div>
            </div>
        </article>
    </section>
<?php else: ?>
    <section class="content-grid">
        <article class="panel">
            <div class="panel-header">
                <h3><?= $role === ROLE_GURU ? 'Pelanggaran yang Anda catat' : 'Pelanggaran terbaru' ?></h3>
                <a class="button button-secondary small" href="<?= e(route_url('pelanggaran')) ?>">Lihat semua</a>
            </div>
            <?php if ($recentPelanggaran === []): ?>
                <p class="empty-copy">Belum ada data pelanggaran untuk ditampilkan.</p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <?php if ($role !== ROLE_GURU): ?><th>Siswa</th><?php endif; ?>
                                <th>Aturan</th>
                                <th>Poin</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPelanggaran as $item): ?>
                                <tr>
                                    <?php if ($role !== ROLE_GURU): ?><td><?= e($item['siswa_nama']) ?></td><?php endif; ?>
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
            <div class="panel-header">
                <h3><?= $role === ROLE_GURU ? 'Ringkasan wali / kelas' : 'Aktivitas terbaru' ?></h3>
            </div>
            <?php if ($role === ROLE_GURU): ?>
                <?php if ($waliClassSummary === []): ?>
                    <p class="empty-copy">Belum ada kelas wali yang terkait dengan akun Anda.</p>
                <?php else: ?>
                    <div class="info-list">
                        <?php foreach ($waliClassSummary as $summary): ?>
                            <div>
                                <strong><?= e($summary['nama_kelas']) ?></strong>
                                <span><?= e((string) $summary['total_siswa']) ?> siswa</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <?php if ($recentLogs === []): ?>
                    <p class="empty-copy">Belum ada log aktivitas.</p>
                <?php else: ?>
                    <div class="activity-list">
                        <?php foreach ($recentLogs as $log): ?>
                            <article class="activity-item">
                                <div class="activity-meta">
                                    <strong><?= e($log['nama_tampil']) ?></strong>
                                    <span><?= e(format_datetime($log['created_at'])) ?></span>
                                </div>
                                <div class="activity-body">
                                    <span class="<?= e(badge_class($log['aksi'])) ?>"><?= e($log['aksi']) ?></span>
                                    <span><?= e($log['deskripsi'] ?? ($log['modul'] . ' - ' . $log['aksi'])) ?></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </article>
    </section>
<?php endif; ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
