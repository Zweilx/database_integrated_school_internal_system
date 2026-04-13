<?php

declare(strict_types=1);

$entity = request_string('entity', 'tingkat');
$configs = master_entity_configs();

if (!isset($configs[$entity])) {
    include BASE_PATH . '/pages/not_found.php';
    return;
}

$config = $configs[$entity];
$pageTitle = $config['label'];
$activeMenu = 'masters';
$action = request_string('action', $config['single_record'] ?? false ? 'edit' : 'list');
$recordId = request_int('id', isset($config['fixed_id']) ? (int) $config['fixed_id'] : null);
$search = request_string('q', '');
$errors = [];
$record = null;

if ($recordId !== null) {
    $record = db_one('SELECT * FROM ' . $config['table'] . ' WHERE ' . $config['key'] . ' = ?', [$recordId]);
}

if (is_post()) {
    require_csrf();

    if ($action === 'delete' && $recordId !== null && !($config['single_record'] ?? false)) {
        try {
            db_execute('DELETE FROM ' . $config['table'] . ' WHERE ' . $config['key'] . ' = ?', [$recordId]);
            flash('success', $config['label'] . ' berhasil dihapus.');
        } catch (Throwable $exception) {
            flash('error', 'Data tidak dapat dihapus karena masih dipakai pada modul lain.');
        }

        redirect_to(route_url('masters', ['entity' => $entity]));
    }

    $data = [];
    foreach ($config['fields'] as $field) {
        $name = $field['name'];
        $type = $field['type'] ?? 'text';

        if ($type === 'hidden') {
            continue;
        }

        if ($type === 'checkbox') {
            $data[$name] = request_bool($name) ? 1 : 0;
        } else {
            $default = array_key_exists('default', $field) ? (string) $field['default'] : null;
            $data[$name] = request_string($name, $default);
        }
    }

    $required = [];
    foreach ($config['fields'] as $field) {
        if (($field['required'] ?? false) === true) {
            $required[$field['name']] = $field['label'];
        }
    }
    $errors = validate_required($data, $required);

    if ($errors === []) {
        $writeFields = array_filter(
            $config['fields'],
            static fn (array $field): bool => $field['type'] !== 'hidden'
        );

        $columns = array_map(static fn (array $field): string => $field['name'], $writeFields);
        $values = array_map(static fn (string $column) => $data[$column] !== '' ? $data[$column] : null, $columns);

        try {
            if ($action === 'create') {
                $placeholders = implode(',', array_fill(0, count($columns), '?'));
                db_execute(
                    'INSERT INTO ' . $config['table'] . ' (' . implode(', ', $columns) . ') VALUES (' . $placeholders . ')',
                    $values
                );
                flash('success', $config['label'] . ' berhasil ditambahkan.');
            } elseif ($action === 'edit' && $recordId !== null) {
                $setSql = implode(', ', array_map(static fn (string $column): string => $column . ' = ?', $columns));
                $params = array_merge($values, [$recordId]);
                db_execute(
                    'UPDATE ' . $config['table'] . ' SET ' . $setSql . ' WHERE ' . $config['key'] . ' = ?',
                    $params
                );
                flash('success', $config['label'] . ' berhasil diperbarui.');
            }

            redirect_to(route_url('masters', ['entity' => $entity]));
        } catch (Throwable $exception) {
            $errors['general'] = 'Data tidak dapat disimpan. Periksa keterkaitan atau nilai unik yang duplikat.';
        }
    }
}

$listSql = $config['list_sql'] ?? ('SELECT * FROM ' . $config['table']);
$records = db_all(
    $listSql . ' ORDER BY ' . $config['order_by']
);

include BASE_PATH . '/layouts/app_top.php';
?>
<section class="panel">
    <div class="panel-header">
        <h3>Master data</h3>
    </div>
    <div class="tab-links">
        <?php foreach (master_entity_tabs() as $key => $label): ?>
            <a class="tab-link <?= $entity === $key ? 'is-active' : '' ?>" href="<?= e(route_url('masters', ['entity' => $key])) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>
</section>

<?php if ($action === 'create' || $action === 'edit'): ?>
    <section class="panel">
        <div class="panel-header">
            <h3><?= $action === 'create' ? 'Tambah ' . strtolower($config['label']) : 'Edit ' . strtolower($config['label']) ?></h3>
            <a class="button button-secondary small" href="<?= e(route_url('masters', ['entity' => $entity])) ?>">Kembali</a>
        </div>
        <?php if (isset($errors['general'])): ?><div class="alert alert-error"><?= e($errors['general']) ?></div><?php endif; ?>
        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <?php foreach ($config['fields'] as $field): ?>
                <?php
                $name = $field['name'];
                $value = $record[$name] ?? ($field['default'] ?? '');
                if ($field['type'] === 'hidden') {
                    continue;
                }
                ?>
                <div class="form-group <?= ($field['type'] ?? '') === 'textarea' ? 'full-width' : '' ?>">
                    <label for="<?= e($name) ?>"><?= e($field['label']) ?></label>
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
<?php else: ?>
    <section class="panel">
        <div class="panel-header">
            <h3>Daftar <?= e(strtolower($config['label'])) ?></h3>
            <?php if (!($config['single_record'] ?? false)): ?>
                <a class="button button-primary small" href="<?= e(route_url('masters', ['entity' => $entity, 'action' => 'create'])) ?>">Tambah data</a>
            <?php endif; ?>
        </div>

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
<?php include BASE_PATH . '/layouts/app_bottom.php'; ?>
