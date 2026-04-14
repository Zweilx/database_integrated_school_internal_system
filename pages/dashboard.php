<?php

// Mengaktifkan mode pengetikan ketat untuk halaman dashboard.
declare(strict_types=1);

// Menetapkan judul halaman dashboard.
$pageTitle = 'Dashboard';
// Menandai menu dashboard sebagai menu aktif di sidebar.
$activeMenu = 'dashboard';
// Mengambil role user aktif untuk menentukan isi dashboard yang relevan.
$role = current_role();
// Mengambil data user aktif untuk kebutuhan sapaan dan relasi data.
$user = current_user();

// Menyediakan wadah untuk daftar log terbaru.
$recentLogs = [];
// Menyediakan wadah untuk data pelanggaran terbaru.
$recentPelanggaran = [];
// Menyediakan wadah untuk kartu statistik utama.
$statCards = [];
// Menyediakan wadah untuk tombol akses cepat sesuai role.
$quickLinks = [];
// Menyediakan wadah ringkasan data siswa untuk role siswa.
$studentSummary = null;
// Menyediakan wadah tindak lanjut terbaru untuk siswa.
$latestTindakLanjut = null;
// Menyediakan wadah keputusan terbaru untuk siswa.
$latestKeputusan = null;
// Menyediakan wadah surat terbaru untuk siswa.
$latestSurat = null;
// Menyediakan wadah ringkasan kelas wali untuk guru.
$waliClassSummary = [];

// Menyusun isi dashboard khusus kepala sekolah.
if ($role === ROLE_KEPALA_SEKOLAH) {
    // Menampilkan statistik total lintas modul untuk kebutuhan monitoring menyeluruh.
    $statCards = [
        ['label' => 'Total Users', 'value' => (int) db_value('SELECT COUNT(*) FROM users')],
        ['label' => 'Total Guru', 'value' => (int) db_value('SELECT COUNT(*) FROM guru')],
        ['label' => 'Total Siswa', 'value' => (int) db_value('SELECT COUNT(*) FROM siswa')],
        ['label' => 'Total Pelanggaran', 'value' => (int) db_value('SELECT COUNT(*) FROM pelanggaran')],
        ['label' => 'Keputusan Siswa', 'value' => (int) db_value('SELECT COUNT(*) FROM keputusan_siswa')],
        ['label' => 'Total Surat', 'value' => (int) db_value('SELECT COUNT(*) FROM surat')],
    ];

    // Mengambil delapan aktivitas terbaru dari log sistem.
    $recentLogs = db_all(
        'SELECT log_aktivitas.*, users.nama_tampil
         FROM log_aktivitas
         JOIN users ON users.id = log_aktivitas.user_id
         ORDER BY log_aktivitas.created_at DESC
         LIMIT 8'
    );

    // Mengambil enam data pelanggaran terbaru untuk ringkasan operasional.
    $recentPelanggaran = db_all(
        'SELECT pelanggaran.id, siswa.nama AS siswa_nama, aturan_pelanggaran.nama AS aturan_nama, aturan_pelanggaran.poin, pelanggaran.status, pelanggaran.tanggal_kejadian
         FROM pelanggaran
         JOIN siswa ON siswa.id = pelanggaran.siswa_id
         JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
         ORDER BY pelanggaran.tanggal_kejadian DESC
         LIMIT 6'
    );

    // Menyediakan tautan cepat ke modul yang paling sering dipakai pimpinan sekolah.
    $quickLinks = [
        ['label' => 'Kelola akun', 'url' => route_url('users')],
        ['label' => 'Data siswa', 'url' => route_url('siswa')],
        ['label' => 'Pelanggaran', 'url' => route_url('pelanggaran')],
        ['label' => 'Surat', 'url' => route_url('surat')],
    ];
// Menyusun isi dashboard khusus manajemen sekolah.
} elseif ($role === ROLE_MANAJEMEN) {
    // Menampilkan statistik yang fokus pada operasional harian dan item yang masih draft.
    $statCards = [
        ['label' => 'Data Guru', 'value' => (int) db_value('SELECT COUNT(*) FROM guru')],
        ['label' => 'Data Siswa', 'value' => (int) db_value('SELECT COUNT(*) FROM siswa')],
        ['label' => 'Data Pelanggaran', 'value' => (int) db_value('SELECT COUNT(*) FROM pelanggaran')],
        ['label' => 'Total Surat', 'value' => (int) db_value('SELECT COUNT(*) FROM surat')],
        ['label' => 'Keputusan Draft', 'value' => (int) db_value("SELECT COUNT(*) FROM keputusan_siswa WHERE status = 'draft'")],
        ['label' => 'Surat Draft', 'value' => (int) db_value("SELECT COUNT(*) FROM surat WHERE status_surat = 'draft'")],
    ];

    // Mengambil log terbaru untuk keperluan monitoring aktivitas administrasi.
    $recentLogs = db_all(
        'SELECT log_aktivitas.*, users.nama_tampil
         FROM log_aktivitas
         JOIN users ON users.id = log_aktivitas.user_id
         ORDER BY log_aktivitas.created_at DESC
         LIMIT 8'
    );

    // Mengambil pelanggaran terbaru untuk memudahkan tindak lanjut cepat.
    $recentPelanggaran = db_all(
        'SELECT pelanggaran.id, siswa.nama AS siswa_nama, aturan_pelanggaran.nama AS aturan_nama, aturan_pelanggaran.poin, pelanggaran.status, pelanggaran.tanggal_kejadian
         FROM pelanggaran
         JOIN siswa ON siswa.id = pelanggaran.siswa_id
         JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
         ORDER BY pelanggaran.tanggal_kejadian DESC
         LIMIT 6'
    );

    // Menyediakan shortcut ke aksi operasional yang paling umum bagi manajemen.
    $quickLinks = [
        ['label' => 'Tambah pelanggaran', 'url' => route_url('pelanggaran', ['action' => 'create'])],
        ['label' => 'Buat keputusan', 'url' => route_url('keputusan', ['action' => 'create'])],
        ['label' => 'Buat surat', 'url' => route_url('surat', ['action' => 'create'])],
        ['label' => 'Log aktivitas', 'url' => route_url('logs')],
    ];
// Menyusun isi dashboard khusus guru.
} elseif ($role === ROLE_GURU) {
    // Mengambil ID guru dari user aktif untuk membatasi data ke milik guru tersebut.
    $guruId = (int) ($user['guru_id'] ?? 0);

    // Menampilkan statistik aktivitas yang dilakukan oleh guru yang sedang login.
    $statCards = [
        ['label' => 'Pelanggaran Dicatat', 'value' => (int) db_value('SELECT COUNT(*) FROM pelanggaran WHERE dicatat_oleh_guru_id = ?', [$guruId])],
        ['label' => 'Tindak Lanjut Dibuat', 'value' => (int) db_value('SELECT COUNT(*) FROM tindak_lanjut WHERE dibuat_oleh_guru_id = ?', [$guruId])],
        ['label' => 'Surat Dibuat', 'value' => (int) db_value('SELECT COUNT(*) FROM surat WHERE dibuat_oleh_guru_id = ?', [$guruId])],
    ];

    // Mengambil pelanggaran yang dicatat oleh guru ini untuk ditampilkan di dashboard.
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

    // Mengambil ringkasan kelas di mana guru ini menjadi wali kelas.
    $waliClassSummary = db_all(
        'SELECT kelas.nama_kelas, COUNT(siswa.id) AS total_siswa
         FROM kelas
         LEFT JOIN siswa ON siswa.kelas_id = kelas.id
         WHERE kelas.wali_guru_id = ?
         GROUP BY kelas.id
         ORDER BY kelas.nama_kelas ASC',
        [$guruId]
    );

    // Menyediakan tombol cepat ke aksi-aksi yang biasa dikerjakan guru.
    $quickLinks = [
        ['label' => 'Tambah pelanggaran', 'url' => route_url('pelanggaran', ['action' => 'create'])],
        ['label' => 'Tambah tindak lanjut', 'url' => route_url('tindak_lanjut', ['action' => 'create'])],
        ['label' => 'Buat surat draft', 'url' => route_url('surat', ['action' => 'create'])],
    ];
// Menyusun isi dashboard khusus siswa.
} elseif ($role === ROLE_SISWA) {
    // Mengambil ID siswa dari user aktif untuk membatasi seluruh query ke data pribadinya.
    $siswaId = (int) ($user['siswa_id'] ?? 0);

    // Mengambil data profil akademik siswa seperti kelas dan angkatan.
    $studentSummary = db_one(
        'SELECT siswa.*, kelas.nama_kelas, angkatan.nama AS angkatan_nama
         FROM siswa
         JOIN kelas ON kelas.id = siswa.kelas_id
         JOIN angkatan ON angkatan.id = siswa.angkatan_id
         WHERE siswa.id = ?',
        [$siswaId]
    );

    // Menghitung total pelanggaran valid milik siswa, tidak termasuk draft dan cancelled.
    $totalPelanggaran = (int) db_value(
        "SELECT COUNT(*) FROM pelanggaran WHERE siswa_id = ? AND status NOT IN ('draft', 'cancelled')",
        [$siswaId]
    );
    // Menjumlahkan total poin dari seluruh pelanggaran valid siswa.
    $totalPoin = (int) db_value(
        "SELECT COALESCE(SUM(aturan_pelanggaran.poin), 0)
         FROM pelanggaran
         JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
         WHERE pelanggaran.siswa_id = ? AND pelanggaran.status NOT IN ('draft', 'cancelled')",
        [$siswaId]
    );

    // Menampilkan statistik pribadi siswa pada dashboard.
    $statCards = [
        ['label' => 'Kelas', 'value' => $studentSummary['nama_kelas'] ?? '-'],
        ['label' => 'Angkatan', 'value' => $studentSummary['angkatan_nama'] ?? '-'],
        ['label' => 'Total Pelanggaran', 'value' => $totalPelanggaran],
        ['label' => 'Total Poin', 'value' => $totalPoin],
    ];

    // Mengambil enam pelanggaran terbaru milik siswa.
    $recentPelanggaran = db_all(
        'SELECT pelanggaran.id, aturan_pelanggaran.nama AS aturan_nama, aturan_pelanggaran.poin, pelanggaran.status, pelanggaran.tanggal_kejadian
         FROM pelanggaran
         JOIN aturan_pelanggaran ON aturan_pelanggaran.id = pelanggaran.aturan_id
         WHERE pelanggaran.siswa_id = ?
         ORDER BY pelanggaran.tanggal_kejadian DESC
         LIMIT 6',
        [$siswaId]
    );

    // Mengambil satu tindak lanjut terbaru yang terkait dengan pelanggaran siswa.
    $latestTindakLanjut = db_one(
        'SELECT tindak_lanjut.*, pelanggaran.id AS pelanggaran_id
         FROM tindak_lanjut
         JOIN pelanggaran ON pelanggaran.id = tindak_lanjut.pelanggaran_id
         WHERE pelanggaran.siswa_id = ?
         ORDER BY tindak_lanjut.tanggal DESC
         LIMIT 1',
        [$siswaId]
    );

    // Mengambil keputusan siswa terbaru berdasarkan tanggal keputusan.
    $latestKeputusan = db_one(
        'SELECT * FROM keputusan_siswa WHERE siswa_id = ? ORDER BY tanggal_keputusan DESC, id DESC LIMIT 1',
        [$siswaId]
    );

    // Mengambil surat terbaru milik siswa berdasarkan tanggal dibuat.
    $latestSurat = db_one(
        'SELECT * FROM surat WHERE siswa_id = ? ORDER BY tanggal_dibuat DESC, id DESC LIMIT 1',
        [$siswaId]
    );
}

// Memuat layout aplikasi bagian atas sebelum isi dashboard dirender.
include BASE_PATH . '/layouts/app_top.php';
?>
<section class="hero-card">
    <!-- Menampilkan sapaan utama dan ringkasan role user aktif. -->
    <div>
        <p class="eyebrow">Ringkasan peran</p>
        <h2>Welcome, <?= e($user['display_name']) ?></h2>
        <p class="muted">Peran aktif Anda: <?= e(format_role_name($role)) ?>.</p>
    </div>
    <!-- Menampilkan tombol akses cepat jika role aktif memilikinya. -->
    <?php if ($quickLinks !== []): ?>
        <div class="quick-links">
            <?php foreach ($quickLinks as $link): ?>
                <a class="button button-secondary" href="<?= e($link['url']) ?>"><?= e($link['label']) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="stats-grid">
    <!-- Menampilkan semua kartu statistik yang sudah disiapkan sesuai role. -->
    <?php foreach ($statCards as $card): ?>
        <article class="stat-card">
            <div class="stat-label"><?= e((string) $card['label']) ?></div>
            <div class="stat-value"><?= e((string) $card['value']) ?></div>
        </article>
    <?php endforeach; ?>
</section>

<?php // Jika role adalah siswa, tampilkan dashboard versi personal siswa. ?>
<?php if ($role === ROLE_SISWA): ?>
    <section class="content-grid">
        <article class="panel">
            <div class="panel-header">
                <h3>Pelanggaran Terbaru</h3>
            </div>
            <!-- Jika belum ada pelanggaran, tampilkan teks kosong yang informatif. -->
            <?php if ($recentPelanggaran === []): ?>
                <p class="empty-copy">Belum ada catatan pelanggaran.</p>
            <?php else: ?>
                <!-- Tabel ini menampilkan daftar pelanggaran terbaru milik siswa. -->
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
            <!-- Menampilkan data ringkas siswa dan status dokumen/penanganan terakhir. -->
            <div class="info-list">
                <div><strong>Kelas</strong><span><?= e($studentSummary['nama_kelas'] ?? '-') ?></span></div>
                <div><strong>Angkatan</strong><span><?= e($studentSummary['angkatan_nama'] ?? '-') ?></span></div>
                <div><strong>Tindak lanjut terbaru</strong><span><?= e($latestTindakLanjut['status'] ?? '-') ?></span></div>
                <div><strong>Keputusan terbaru</strong><span><?= e($latestKeputusan['jenis_keputusan'] ?? '-') ?></span></div>
                <div><strong>Surat terbaru</strong><span><?= e($latestSurat['jenis_surat'] ?? '-') ?></span></div>
            </div>
        </article>
    </section>
<?php // Untuk role selain siswa, tampilkan dashboard operasional umum. ?>
<?php else: ?>
    <section class="content-grid">
        <article class="panel">
            <div class="panel-header">
                <h3><?= $role === ROLE_GURU ? 'Pelanggaran yang Anda catat' : 'Pelanggaran terbaru' ?></h3>
                <a class="button button-secondary small" href="<?= e(route_url('pelanggaran')) ?>">Lihat semua</a>
            </div>
            <!-- Tampilkan pesan kosong jika data pelanggaran belum tersedia. -->
            <?php if ($recentPelanggaran === []): ?>
                <p class="empty-copy">Belum ada data pelanggaran untuk ditampilkan.</p>
            <?php else: ?>
                <!-- Tabel ini menampilkan daftar pelanggaran terbaru sesuai konteks role. -->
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
            <!-- Guru melihat ringkasan kelas wali, role lain melihat log aktivitas terbaru. -->
            <?php if ($role === ROLE_GURU): ?>
                <?php if ($waliClassSummary === []): ?>
                    <p class="empty-copy">Belum ada kelas wali yang terkait dengan akun Anda.</p>
                <?php else: ?>
                    <!-- Menampilkan daftar kelas wali beserta jumlah siswanya. -->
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
                    <!-- Menampilkan feed aktivitas terbaru untuk monitoring cepat. -->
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
<?php // Memuat penutup layout aplikasi setelah seluruh isi dashboard selesai. ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
