<?php

// Mengaktifkan mode pengetikan ketat untuk halaman cetak surat.
declare(strict_types=1);

// Mencatat aktivitas cetak surat untuk keperluan audit.
log_activity('print_surat', 'surat', [
    'referensi_tabel' => 'surat',
    'referensi_id' => (int) $suratRecord['id'],
    'deskripsi' => sprintf('%s mencetak surat %s.', current_user()['display_name'], $suratRecord['nomor_surat']),
]);

// Menentukan path fisik file kop surat.
$kopPath = BASE_PATH . '/assets/img/kop.jpg';
// Jika file kop tersedia, bentuk URL publiknya untuk dirender.
$kopUrl = is_file($kopPath) ? app_url('assets/img/kop.jpg') : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Menentukan encoding halaman HTML. -->
    <meta charset="UTF-8">
    <!-- Menjaga halaman tetap responsif saat dibuka di browser. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Menggunakan nomor surat sebagai judul halaman cetak. -->
    <title><?= e($suratRecord['nomor_surat']) ?></title>
    <!-- Memuat stylesheet utama yang juga memuat gaya cetak. -->
    <link rel="stylesheet" href="<?= e(app_url('assets/css/site.css')) ?>">
</head>
<body class="print-page">
    <main class="print-sheet">
        <!-- Tampilkan kop surat jika file gambarnya tersedia. -->
        <?php if ($kopUrl !== null): ?>
            <img class="kop-image" src="<?= e($kopUrl) ?>" alt="Kop surat sekolah">
        <?php endif; ?>
        <!-- Header surat yang menampilkan jenis dan nomor surat. -->
        <section class="print-header">
            <h1><?= e(strtoupper(str_replace('_', ' ', $suratRecord['jenis_surat']))) ?></h1>
            <p>Nomor: <?= e($suratRecord['nomor_surat']) ?></p>
        </section>
        <!-- Informasi siswa dan metadata dasar surat. -->
        <section class="print-info">
            <p><strong>Siswa:</strong> <?= e($suratRecord['siswa_nama']) ?> (<?= e($suratRecord['nis']) ?>)</p>
            <p><strong>Kelas:</strong> <?= e($suratRecord['nama_kelas']) ?></p>
            <p><strong>Tanggal dibuat:</strong> <?= e(format_date($suratRecord['tanggal_dibuat'])) ?></p>
        </section>
        <!-- Isi surat ditampilkan menyesuaikan jenis surat yang sedang dicetak. -->
        <section class="print-body">
            <?php if ($suratRecord['jenis_surat'] === 'panggilan_ortu' && $detailRecord !== null): ?>
                <ul class="print-list">
                    <li>Tanggal: <?= e(format_date($detailRecord['tanggal_panggilan'])) ?></li>
                    <li>Jam: <?= e($detailRecord['jam_panggilan']) ?></li>
                    <li>Tempat: <?= e($detailRecord['tempat']) ?></li>
                    <li>Alasan: <?= e($detailRecord['alasan']) ?></li>
                    <li>Catatan: <?= e($detailRecord['catatan'] ?? '-') ?></li>
                </ul>
            <?php elseif ($suratRecord['jenis_surat'] === 'peringatan' && $detailRecord !== null): ?>
                <p><?= e($detailRecord['isi_peringatan']) ?></p>
                <ul class="print-list">
                    <li>Tingkat peringatan: <?= e($detailRecord['tingkat_peringatan']) ?></li>
                    <li>Total poin snapshot: <?= e((string) $detailRecord['total_poin_snapshot']) ?></li>
                    <li>Tindak lanjut: <?= e($detailRecord['tindak_lanjut'] ?? '-') ?></li>
                </ul>
            <?php elseif ($suratRecord['jenis_surat'] === 'pindah' && $detailRecord !== null): ?>
                <ul class="print-list">
                    <li>Sekolah tujuan: <?= e($detailRecord['sekolah_tujuan']) ?></li>
                    <li>Alasan pindah: <?= e($detailRecord['alasan_pindah']) ?></li>
                    <li>Tanggal pindah: <?= e(format_date($detailRecord['tanggal_pindah'])) ?></li>
                    <li>Keterangan: <?= e($detailRecord['keterangan'] ?? '-') ?></li>
                </ul>
            <?php endif; ?>
        </section>
        <!-- Blok tanda tangan surat. -->
        <section class="print-signature">
            <p><?= e($suratRecord['kota']) ?>, <?= e(format_date($suratRecord['tanggal_dibuat'])) ?></p>
            <p><?= e($suratRecord['guru_nama']) ?></p>
        </section>
    </main>
    <!-- Membuka dialog print browser otomatis saat halaman dimuat. -->
    <script>window.print();</script>
</body>
</html>
