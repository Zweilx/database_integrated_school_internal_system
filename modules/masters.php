<?php

// Mengaktifkan mode pengetikan ketat untuk modul master data generik.
declare(strict_types=1);

// Mengambil entitas master aktif dari request, default ke tingkat.
$entity = request_string('entity', 'tingkat');
// Mengambil seluruh konfigurasi entitas master dari helper terpusat.
$configs = master_entity_configs();

// Jika entitas yang diminta tidak ada di konfigurasi, tampilkan halaman 404.
if (!isset($configs[$entity])) {
    include BASE_PATH . '/pages/not_found.php';
    return;
}

// Mengambil konfigurasi milik entitas yang sedang dipilih.
$config = $configs[$entity];
// Menetapkan judul halaman berdasarkan label entitas.
$pageTitle = $config['label'];
// Menandai menu master data sebagai menu aktif.
$activeMenu = 'masters';
// Menentukan aksi default: edit untuk single record, list untuk entitas biasa.
$action = request_string('action', $config['single_record'] ?? false ? 'edit' : 'list');
// Mengambil ID record target atau fixed_id jika entitas bersifat tunggal.
$recordId = request_int('id', isset($config['fixed_id']) ? (int) $config['fixed_id'] : null);
// Mengambil parameter pencarian untuk kemungkinan penggunaan lebih lanjut.
$search = request_string('q', '');
// Menyediakan wadah error validasi.
$errors = [];
// Menyediakan wadah record aktif.
$record = null;

// Jika ID tersedia, ambil record saat ini dari tabel entitas terkait.
if ($recordId !== null) {
    $record = db_one('SELECT * FROM ' . $config['table'] . ' WHERE ' . $config['key'] . ' = ?', [$recordId]);
}

// Menangani seluruh submit create, edit, dan delete.
if (is_post()) {
    // Memastikan request POST dilindungi token CSRF.
    require_csrf();

    // Tangani penghapusan untuk entitas yang bukan single record.
    if ($action === 'delete' && $recordId !== null && !($config['single_record'] ?? false)) {
        try {
            db_execute('DELETE FROM ' . $config['table'] . ' WHERE ' . $config['key'] . ' = ?', [$recordId]);
            flash('success', $config['label'] . ' berhasil dihapus.');
        } catch (Throwable $exception) {
            flash('error', 'Data tidak dapat dihapus karena masih dipakai pada modul lain.');
        }

        redirect_to(route_url('masters', ['entity' => $entity]));
    }

    // Kumpulkan data input sesuai definisi field pada konfigurasi entitas.
    $data = [];
    foreach ($config['fields'] as $field) {
        $name = $field['name'];
        $type = $field['type'] ?? 'text';

        // Field hidden tidak diambil dari input pengguna.
        if ($type === 'hidden') {
            continue;
        }

        // Checkbox diterjemahkan ke nilai 1 atau 0.
        if ($type === 'checkbox') {
            $data[$name] = request_bool($name) ? 1 : 0;
        } else {
            // Field lain dibaca sebagai string dengan dukungan nilai default.
            $default = array_key_exists('default', $field) ? (string) $field['default'] : null;
            $data[$name] = request_string($name, $default);
        }
    }

    // Bangun daftar field wajib dari konfigurasi entitas.
    $required = [];
    foreach ($config['fields'] as $field) {
        if (($field['required'] ?? false) === true) {
            $required[$field['name']] = $field['label'];
        }
    }
    // Jalankan validasi wajib isi berdasarkan field yang sudah dikumpulkan.
    $errors = validate_required($data, $required);

    // Jika validasi lolos, lanjutkan ke proses penyimpanan.
    if ($errors === []) {
        // Filter field yang benar-benar ditulis ke database.
        $writeFields = array_filter(
            $config['fields'],
            static fn (array $field): bool => $field['type'] !== 'hidden'
        );

        // Ambil nama kolom dari field yang boleh ditulis.
        $columns = array_map(static fn (array $field): string => $field['name'], $writeFields);
        // Konversi string kosong menjadi null agar penyimpanan lebih bersih.
        $values = array_map(static fn (string $column) => $data[$column] !== '' ? $data[$column] : null, $columns);

        try {
            // Untuk create, susun query INSERT dinamis berdasarkan field aktif.
            if ($action === 'create') {
                $placeholders = implode(',', array_fill(0, count($columns), '?'));
                db_execute(
                    'INSERT INTO ' . $config['table'] . ' (' . implode(', ', $columns) . ') VALUES (' . $placeholders . ')',
                    $values
                );
                flash('success', $config['label'] . ' berhasil ditambahkan.');
            // Untuk edit, susun query UPDATE dinamis berdasarkan field aktif.
            } elseif ($action === 'edit' && $recordId !== null) {
                $setSql = implode(', ', array_map(static fn (string $column): string => $column . ' = ?', $columns));
                $params = array_merge($values, [$recordId]);
                db_execute(
                    'UPDATE ' . $config['table'] . ' SET ' . $setSql . ' WHERE ' . $config['key'] . ' = ?',
                    $params
                );
                flash('success', $config['label'] . ' berhasil diperbarui.');
            }

            // Setelah simpan berhasil, kembali ke daftar entitas saat ini.
            redirect_to(route_url('masters', ['entity' => $entity]));
        } catch (Throwable $exception) {
            // Simpan pesan error generik jika penyimpanan gagal karena relasi atau duplikasi.
            $errors['general'] = 'Data tidak dapat disimpan. Periksa keterkaitan atau nilai unik yang duplikat.';
        }
    }
}

// Gunakan query list khusus jika disediakan, atau fallback ke SELECT tabel penuh.
$listSql = $config['list_sql'] ?? ('SELECT * FROM ' . $config['table']);
// Ambil seluruh record entitas aktif untuk tampilan daftar.
$records = db_all(
    $listSql . ' ORDER BY ' . $config['order_by']
);

// Memuat layout aplikasi bagian atas.
include BASE_PATH . '/layouts/app_top.php';
?>
<section class="panel">
    <div class="panel-header">
        <h3>Master data</h3>
    </div>
    <!-- Menampilkan tab untuk berpindah antar entitas master. -->
    <div class="tab-links">
        <?php foreach (master_entity_tabs() as $key => $label): ?>
            <a class="tab-link <?= $entity === $key ? 'is-active' : '' ?>" href="<?= e(route_url('masters', ['entity' => $key])) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>
</section>

<?php // Jika aksi create atau edit aktif, tampilkan form master data. ?>
<?php if ($action === 'create' || $action === 'edit'): ?>
    <section class="panel">
        <div class="panel-header">
            <h3><?= $action === 'create' ? 'Tambah ' . strtolower($config['label']) : 'Edit ' . strtolower($config['label']) ?></h3>
            <a class="button button-secondary small" href="<?= e(route_url('masters', ['entity' => $entity])) ?>">Kembali</a>
        </div>
        <?php if (isset($errors['general'])): ?><div class="alert alert-error"><?= e($errors['general']) ?></div><?php endif; ?>
        <!-- Form ini dibangun otomatis dari konfigurasi field entitas aktif. -->
        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <?php foreach ($config['fields'] as $field): ?>
                <?php
                // Ambil nama field dan nilai awal untuk input.
                $name = $field['name'];
                $value = $record[$name] ?? ($field['default'] ?? '');
                // Field hidden tidak dirender sebagai input biasa.
                if ($field['type'] === 'hidden') {
                    continue;
                }
                ?>
                <div class="form-group <?= ($field['type'] ?? '') === 'textarea' ? 'full-width' : '' ?>">
                    <label for="<?= e($name) ?>"><?= e($field['label']) ?></label>
                    <!-- Jenis input dirender mengikuti tipe field pada konfigurasi. -->
                    <?php if (($field['type'] ?? 'text') === 'select'): ?>
                        <?php $options = fetch_options($field['options_sql']); ?>
                        <select id="<?= e($name) ?>" name="<?= e($name) ?>">
                            <option value="">Pilih <?= e(strtolower($field['label'])) ?></option>
                            <?php foreach ($options as $option): ?>
                                <option value="<?= e((string) $option['id']) ?>" <?= (string) $value === (string) $option['id'] ? 'selected' : '' ?>><?= e($option['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php elseif (($field['type'] ?? 'text') === 'textarea'): ?>
                        <textarea id="<?= e($name) ?>" name="<?= e($name) ?>" rows="3"><?= e((string) $value) ?></textarea>
                    <?php elseif (($field['type'] ?? 'text') === 'checkbox'): ?>
                        <label><input type="checkbox" name="<?= e($name) ?>" value="1" <?= (int) $value === 1 ? 'checked' : '' ?>> Ya</label>
                    <?php else: ?>
                        <input id="<?= e($name) ?>" name="<?= e($name) ?>" type="<?= e($field['type'] ?? 'text') ?>" value="<?= e((string) $value) ?>">
                    <?php endif; ?>
                    <?php if (isset($errors[$name])): ?><small class="form-error"><?= e($errors[$name]) ?></small><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="form-actions">
                <button class="button button-primary" type="submit">Simpan</button>
            </div>
        </form>
    </section>
<?php // Jika bukan create/edit, tampilkan tabel daftar master data. ?>
<?php else: ?>
    <section class="panel">
        <div class="panel-header">
            <h3>Daftar <?= e(strtolower($config['label'])) ?></h3>
            <?php if (!($config['single_record'] ?? false)): ?>
                <a class="button button-primary small" href="<?= e(route_url('masters', ['entity' => $entity, 'action' => 'create'])) ?>">Tambah data</a>
            <?php endif; ?>
        </div>

        <!-- Tabel daftar record untuk entitas master yang aktif. -->
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <?php foreach ($config['list_columns'] as $columnLabel): ?>
                            <th><?= e($columnLabel) ?></th>
                        <?php endforeach; ?>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $item): ?>
                        <tr>
                            <?php foreach ($config['list_columns'] as $column => $columnLabel): ?>
                                <td>
                                    <!-- Beberapa tipe kolom dirender khusus agar lebih informatif. -->
                                    <?php if (in_array($column, ['is_active'], true)): ?>
                                        <span class="<?= e(badge_class((int) $item[$column] === 1 ? 'active' : 'cancelled')) ?>"><?= (int) $item[$column] === 1 ? 'Aktif' : 'Nonaktif' ?></span>
                                    <?php elseif (str_starts_with($column, 'tanggal_')): ?>
                                        <?= e(format_date($item[$column])) ?>
                                    <?php else: ?>
                                        <?= e((string) ($item[$column] ?? '-')) ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                            <td class="actions-cell">
                                <a class="text-link" href="<?= e(route_url('masters', ['entity' => $entity, 'action' => 'edit', 'id' => (int) $item[$config['key']]])) ?>">Edit</a>
                                <?php if (!($config['single_record'] ?? false)): ?>
                                    <form method="post" onsubmit="return confirm('Hapus data ini?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="page" value="masters">
                                        <input type="hidden" name="entity" value="<?= e($entity) ?>">
                                        <button class="text-link danger-link" formaction="<?= e(route_url('masters', ['entity' => $entity, 'action' => 'delete', 'id' => (int) $item[$config['key']]])) ?>" type="submit">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>
<?php // Memuat penutup layout aplikasi. ?>
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
