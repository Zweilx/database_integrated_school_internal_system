<?php

declare(strict_types=1);

log_activity('print_surat', 'surat', [
    'referensi_tabel' => 'surat',
    'referensi_id' => (int) $suratRecord['id'],
    'deskripsi' => sprintf('%s mencetak surat %s.', current_user()['display_name'], $suratRecord['nomor_surat']),
]);

$kopPath = BASE_PATH . '/assets/img/kop.jpg';
$kopUrl = is_file($kopPath) ? app_url('assets/img/kop.jpg') : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($suratRecord['nomor_surat']) ?></title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/site.css')) ?>">
</head>
<body class="print-page">
    <main class="print-sheet">
        <?php if ($kopUrl !== null): ?>
            <img class="kop-image" src="<?= e($kopUrl) ?>" alt="Kop surat sekolah">
        <?php endif; ?>
        <section class="print-header">
            <h1><?= e(strtoupper(str_replace('_', ' ', $suratRecord['jenis_surat']))) ?></h1>
            <p>Nomor: <?= e($suratRecord['nomor_surat']) ?></p>
        </section>
        <section class="print-info">
            <p><strong>Siswa:</strong> <?= e($suratRecord['siswa_nama']) ?> (<?= e($suratRecord['nis']) ?>)</p>
            <p><strong>Kelas:</strong> <?= e($suratRecord['nama_kelas']) ?></p>
            <p><strong>Tanggal dibuat:</strong> <?= e(format_date($suratRecord['tanggal_dibuat'])) ?></p>
        </section>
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
        <section class="print-signature">
            <p><?= e($suratRecord['kota']) ?>, <?= e(format_date($suratRecord['tanggal_dibuat'])) ?></p>
            <p><?= e($suratRecord['guru_nama']) ?></p>
        </section>
    </main>
    <script>window.print();</script>
</body>
</html>
