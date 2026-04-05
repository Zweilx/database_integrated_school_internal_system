<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/bootstrap.php';

require_guest();

$pageTitle = 'Login';
$errors = [];
$username = '';

if (is_post()) {
    require_csrf();

    $username = (string) request_string('username', '');
    $password = (string) request_string('password', '');

    if ($username === '') {
        $errors['username'] = 'Username wajib diisi.';
    }

    if ($password === '') {
        $errors['password'] = 'Password wajib diisi.';
    }

    if ($errors === [] && !attempt_login($username, $password)) {
        $errors['login'] = 'Username atau password tidak valid.';
    }

    if ($errors === []) {
        flash('success', 'Login berhasil.');
        redirect_to(route_url('dashboard'));
    }
}

include BASE_PATH . '/layouts/guest_top.php';
?>
<section class="login-card">
    <div class="login-header">
        <div class="brand-mark large">SP</div>
        <div>
            <h1>Login Sistem</h1>
            <p>Masuk ke panel administrasi sekolah sesuai peran Anda.</p>
        </div>
    </div>

    <?php if (isset($errors['login'])): ?>
        <div class="alert alert-error"><?= e($errors['login']) ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" value="<?= e($username) ?>" autofocus>
            <?php if (isset($errors['username'])): ?><small class="form-error"><?= e($errors['username']) ?></small><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" name="password" type="password">
            <?php if (isset($errors['password'])): ?><small class="form-error"><?= e($errors['password']) ?></small><?php endif; ?>
        </div>

        <button class="button button-primary" type="submit">Login</button>
    </form>

    <div class="demo-note">
        <strong>Catatan demo:</strong>
        Gunakan akun seed dari database. Jika password demo belum diketahui, jalankan script reset di folder <code>database</code>.
    </div>
</section>
<?php include BASE_PATH . '/layouts/guest_bottom.php'; ?>
