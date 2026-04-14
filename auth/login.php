<?php

// Mengaktifkan mode pengetikan ketat agar validasi tipe lebih konsisten.
declare(strict_types=1);

// Memuat bootstrap utama aplikasi sebelum logika halaman login dijalankan.
require_once __DIR__ . '/../config/bootstrap.php';

// Memastikan halaman ini hanya dapat dibuka oleh pengunjung yang belum login.
require_guest();

// Menetapkan judul halaman login.
$pageTitle = 'Login';
// Menyediakan wadah error validasi form.
$errors = [];
// Menyimpan nilai username agar bisa dikembalikan ke form jika validasi gagal.
$username = '';

// Menjalankan logika autentikasi hanya saat form dikirim dengan metode POST.
if (is_post()) {
    // Memastikan request POST membawa token CSRF yang valid.
    require_csrf();

    // Mengambil username dari request lalu memastikannya berupa string.
    $username = (string) request_string('username', '');
    // Mengambil password dari request lalu memastikannya berupa string.
    $password = (string) request_string('password', '');

    // Menambahkan error jika field username kosong.
    if ($username === '') {
        $errors['username'] = 'Username wajib diisi.';
    }

    // Menambahkan error jika field password kosong.
    if ($password === '') {
        $errors['password'] = 'Password wajib diisi.';
    }

    // Jika validasi lolos tetapi autentikasi gagal, tambahkan error login umum.
    if ($errors === [] && !attempt_login($username, $password)) {
        $errors['login'] = 'Username atau password tidak valid.';
    }

    // Jika tidak ada error sama sekali, simpan flash sukses dan arahkan ke dashboard.
    if ($errors === []) {
        flash('success', 'Login berhasil.');
        redirect_to(route_url('dashboard'));
    }
}

// Memuat bagian atas layout tamu sebelum isi form login dirender.
include BASE_PATH . '/layouts/guest_top.php';
?>
<section class="login-card">
    <!-- Menampilkan identitas singkat aplikasi pada kartu login. -->
    <div class="login-header">
        <div class="brand-mark large">SP</div>
        <div>
            <h1>Login Sistem</h1>
            <p>Masuk ke panel administrasi sekolah sesuai peran Anda.</p>
        </div>
    </div>

    <!-- Menampilkan pesan error login umum jika username atau password salah. -->
    <?php if (isset($errors['login'])): ?>
        <div class="alert alert-error"><?= e($errors['login']) ?></div>
    <?php endif; ?>

    <!-- Form login utama yang mengirim data melalui POST. -->
    <form method="post" class="form-grid">
        <!-- Menyisipkan token CSRF tersembunyi untuk melindungi form. -->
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

    <!-- Menampilkan catatan penggunaan akun demo untuk kebutuhan pengujian lokal. -->
    <div class="demo-note">
        <strong>Catatan demo:</strong>
        Gunakan akun seed dari database. Jika password demo belum diketahui, jalankan script reset di folder <code>database</code>.
    </div>
</section>
<?php // Menutup layout tamu setelah seluruh isi halaman login selesai dirender. ?>
<?php include BASE_PATH . '/layouts/guest_bottom.php'; ?>
