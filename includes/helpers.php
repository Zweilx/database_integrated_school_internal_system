<?php

// Mengaktifkan mode pengetikan ketat untuk seluruh helper umum aplikasi.
declare(strict_types=1);

// Melakukan escaping HTML agar output aman ditampilkan di browser.
function e(?string $value): string
{
    // Mengubah karakter spesial menjadi entitas HTML sekaligus memaksa nilai menjadi string.
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Memeriksa apakah request saat ini menggunakan metode POST.
function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

// Membentuk URL aplikasi secara konsisten dari base URL dan path tambahan.
function app_url(string $path = '', array $params = []): string
{
    // Mengambil base URL aplikasi yang sudah dihitung saat bootstrap.
    $base = APP_BASE_URL;
    // Menghapus slash depan agar penggabungan URL tetap rapi.
    $path = ltrim($path, '/');

    // Jika path kosong, gunakan base URL apa adanya atau root slash sebagai fallback.
    if ($path === '') {
        $url = $base !== '' ? $base : '/';
    } else {
        // Jika path ada, gabungkan dengan base URL menggunakan satu slash yang konsisten.
        $url = ($base !== '' ? $base : '') . '/' . $path;
    }

    // Jika ada query parameter, tambahkan ke URL dalam format query string.
    if ($params !== []) {
        $url .= '?' . http_build_query($params);
    }

    // Mengembalikan URL final yang siap dipakai di view atau redirect.
    return $url;
}

// Membentuk URL menuju entry point index.php dengan parameter halaman tertentu.
function route_url(string $page, array $params = []): string
{
    return app_url('index.php', array_merge(['page' => $page], $params));
}

// Mengarahkan browser ke URL tertentu lalu menghentikan eksekusi script.
function redirect_to(string $url): never
{
    // Mengirim header lokasi tujuan redirect ke browser.
    header('Location: ' . $url);
    // Menghentikan script agar tidak ada output tambahan setelah redirect.
    exit;
}

// Menentukan URL kembali dengan prioritas ke halaman referer, lalu fallback tertentu.
function back_url(string $fallback = 'dashboard'): string
{
    // Mengambil URL referer dari request jika browser menyediakannya.
    $referrer = $_SERVER['HTTP_REFERER'] ?? '';

    // Jika referer tersedia, gunakan itu sebagai tujuan kembali.
    if ($referrer !== '') {
        return $referrer;
    }

    // Jika fallback yang diminta adalah login, kembalikan URL khusus ke halaman login.
    if ($fallback === 'login') {
        return app_url('auth/login.php');
    }

    // Selain itu, arahkan kembali ke halaman fallback melalui routing aplikasi.
    return route_url($fallback);
}

// Menjalankan query SELECT yang mengembalikan banyak baris data.
function db_all(string $sql, array $params = []): array
{
    // Menyiapkan statement agar query aman dari SQL injection.
    $statement = db()->prepare($sql);
    // Mengeksekusi query dengan parameter terikat.
    $statement->execute($params);

    // Mengambil seluruh hasil query sebagai array asosiatif.
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

// Menjalankan query SELECT yang diharapkan hanya menghasilkan satu baris data.
function db_one(string $sql, array $params = []): ?array
{
    // Menyiapkan statement query.
    $statement = db()->prepare($sql);
    // Mengeksekusi statement dengan parameter yang diberikan.
    $statement->execute($params);
    // Mengambil satu baris hasil query.
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    // Mengembalikan null bila tidak ada hasil, atau array data jika record ditemukan.
    return $result === false ? null : $result;
}

// Menjalankan query yang hanya membutuhkan satu nilai kolom pertama.
function db_value(string $sql, array $params = [])
{
    // Menyiapkan statement query.
    $statement = db()->prepare($sql);
    // Mengeksekusi query dengan parameter.
    $statement->execute($params);

    // Mengambil satu nilai scalar dari hasil query.
    return $statement->fetchColumn();
}

// Menjalankan query non-SELECT seperti INSERT, UPDATE, atau DELETE.
function db_execute(string $sql, array $params = []): bool
{
    // Menyiapkan statement agar parameter dapat diikat dengan aman.
    $statement = db()->prepare($sql);

    // Mengeksekusi statement dan mengembalikan status berhasil atau gagal.
    return $statement->execute($params);
}

// Menjalankan callback di dalam transaksi database dengan commit atau rollback otomatis.
function db_transaction(callable $callback)
{
    // Mengambil objek PDO aktif yang akan mengelola transaksi.
    $pdo = db();
    // Memulai transaksi database.
    $pdo->beginTransaction();

    // Mencoba menjalankan callback sampai selesai tanpa error.
    try {
        // Menjalankan callback dan menyimpan hasilnya.
        $result = $callback($pdo);
        // Jika callback sukses, simpan seluruh perubahan ke database.
        $pdo->commit();

        // Mengembalikan hasil callback ke pemanggil.
        return $result;
    // Jika terjadi error di dalam transaksi, batalkan semua perubahan.
    } catch (Throwable $exception) {
        // Rollback hanya dilakukan bila transaksi masih aktif.
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        // Lempar ulang exception agar penanganan error dilakukan oleh pemanggil.
        throw $exception;
    }
}

// Mengambil input request sebagai string dari POST atau GET dengan fallback opsional.
function request_string(string $key, ?string $default = null): ?string
{
    // Mengambil nilai dari POST, lalu GET, lalu default jika keduanya tidak ada.
    $value = $_POST[$key] ?? $_GET[$key] ?? $default;

    // Jika nilai memang tidak tersedia, kembalikan null apa adanya.
    if ($value === null) {
        return null;
    }

    // Memangkas spasi depan dan belakang lalu mengembalikan sebagai string.
    return trim((string) $value);
}

// Mengambil input request sebagai integer dari POST atau GET.
function request_int(string $key, ?int $default = null): ?int
{
    // Mengambil nilai mentah dari request atau default yang diberikan.
    $value = $_POST[$key] ?? $_GET[$key] ?? $default;

    // Jika nilai kosong atau tidak tersedia, kembalikan null.
    if ($value === null || $value === '') {
        return null;
    }

    // Memaksa nilai menjadi integer.
    return (int) $value;
}

// Mengambil nilai checkbox atau boolean sederhana dari request POST.
function request_bool(string $key): bool
{
    // Menganggap checkbox bernilai true jika field ada dan nilainya 1 atau on.
    return isset($_POST[$key]) && ($_POST[$key] === '1' || $_POST[$key] === 'on');
}

// Mengambil ID guru yang terkait dengan user aktif, jika ada.
function current_guru_id(): ?int
{
    // Mengambil nilai guru_id dari session user aktif.
    $id = current_user()['guru_id'] ?? null;

    // Mengembalikan integer jika tersedia, atau null bila tidak ada relasi guru.
    return $id !== null ? (int) $id : null;
}

// Mengambil ID siswa yang terkait dengan user aktif, jika ada.
function current_siswa_id(): ?int
{
    // Mengambil nilai siswa_id dari session user aktif.
    $id = current_user()['siswa_id'] ?? null;

    // Mengembalikan integer jika tersedia, atau null bila tidak ada relasi siswa.
    return $id !== null ? (int) $id : null;
}

// Mengambil data opsi dari query database untuk dipakai pada select input.
function fetch_options(string $sql, array $params = []): array
{
    return db_all($sql, $params);
}

// Mencari ID role berdasarkan kode role string.
function find_role_id(string $roleCode): ?int
{
    // Mengambil ID role dari tabel roles sesuai kode yang diberikan.
    $roleId = db_value('SELECT id FROM roles WHERE kode = ?', [$roleCode]);

    // Mengembalikan integer jika role ditemukan, atau null bila tidak ada hasil.
    return $roleId !== false && $roleId !== null ? (int) $roleId : null;
}

// Menyinkronkan nama tampil pada tabel users dengan nama entitas terkait.
function sync_user_display_name(?int $userId, string $name): void
{
    // Jika user_id tidak ada, tidak ada data user yang dapat diperbarui.
    if ($userId === null) {
        return;
    }

    // Memperbarui kolom nama_tampil pada akun user terkait.
    db_execute('UPDATE users SET nama_tampil = ? WHERE id = ?', [$name, $userId]);
}

// Menentukan kelas CSS badge berdasarkan nilai status yang diberikan.
function badge_class(string $status): string
{
    return match ($status) {
        // Status aktif, approved, selesai, dan printed memakai warna sukses.
        'active', 'aktif', 'approved', 'selesai', 'printed' => 'badge badge-success',
        // Status draft memakai badge netral.
        'draft' => 'badge badge-neutral',
        // Status submitted dan proses memakai badge informasi.
        'submitted', 'proses' => 'badge badge-info',
        // Status final memakai badge primer.
        'final' => 'badge badge-primary',
        // Status locked memakai badge peringatan.
        'locked' => 'badge badge-warning',
        // Status batal, nonaktif, atau pindah memakai badge bahaya.
        'cancelled', 'dibatalkan', 'tidak_aktif', 'pindah' => 'badge badge-danger',
        // Status lulus juga dianggap sukses.
        'lulus' => 'badge badge-success',
        // Status tak dikenal memakai badge netral sebagai fallback aman.
        default => 'badge badge-neutral',
    };
}

// Memformat tanggal database menjadi format Indonesia sederhana.
function format_date(?string $value): string
{
    // Jika nilai kosong, tampilkan tanda strip sebagai placeholder.
    if ($value === null || $value === '') {
        return '-';
    }

    // Mengubah string tanggal menjadi format hari bulan tahun.
    return date('d M Y', strtotime($value));
}

// Memformat tanggal dan waktu database menjadi format tampilan singkat.
function format_datetime(?string $value): string
{
    // Jika nilai kosong, tampilkan placeholder.
    if ($value === null || $value === '') {
        return '-';
    }

    // Mengubah string datetime menjadi format hari bulan tahun jam menit.
    return date('d M Y H:i', strtotime($value));
}

// Mengubah kode role internal menjadi nama role yang lebih ramah ditampilkan.
function format_role_name(string $roleCode): string
{
    return match ($roleCode) {
        // Mengubah kode kepala_sekolah menjadi label formal.
        'kepala_sekolah' => 'Kepala Sekolah',
        // Mengubah kode manajemen menjadi label formal.
        'manajemen' => 'Manajemen',
        // Mengubah kode guru menjadi label formal.
        'guru' => 'Guru',
        // Mengubah kode siswa menjadi label formal.
        'siswa' => 'Siswa',
        // Untuk kode lain, ubah underscore menjadi spasi lalu kapitalisasi tiap kata.
        default => ucwords(str_replace('_', ' ', $roleCode)),
    };
}

// Membaca daftar nilai ENUM dari kolom database agar opsi status selalu sinkron.
function parse_db_enum(string $table, string $column): array
{
    // Menyimpan cache statis supaya pembacaan metadata kolom tidak berulang dalam satu request.
    static $cache = [];
    // Menyusun key cache dari kombinasi tabel dan kolom.
    $key = $table . '.' . $column;

    // Jika enum untuk kolom ini sudah pernah dibaca, kembalikan dari cache.
    if (isset($cache[$key])) {
        return $cache[$key];
    }

    // Mengambil definisi COLUMN_TYPE dari information_schema untuk kolom target.
    $row = db_one(
        "SELECT COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?",
        [$table, $column]
    );

    // Jika metadata kolom tidak ditemukan, kembalikan array kosong.
    if ($row === null) {
        return [];
    }

    // Mengambil seluruh nilai enum yang berada di dalam tanda petik tunggal.
    preg_match_all("/'([^']+)'/", (string) $row['COLUMN_TYPE'], $matches);
    // Menyimpan hasil parsing ke cache agar pemanggilan berikutnya lebih cepat.
    $cache[$key] = $matches[1] ?? [];

    // Mengembalikan daftar nilai enum final.
    return $cache[$key];
}

// Memvalidasi bahwa field-field tertentu wajib memiliki nilai.
function validate_required(array $data, array $fields): array
{
    // Menyediakan wadah pesan error yang akan diisi selama iterasi.
    $errors = [];

    // Memeriksa setiap field yang ditandai wajib beserta label tampilnya.
    foreach ($fields as $field => $label) {
        // Mengambil nilai field dari data input.
        $value = $data[$field] ?? null;
        // Jika nilainya kosong, buat pesan error yang ramah pengguna.
        if ($value === null || $value === '') {
            $errors[$field] = $label . ' wajib diisi.';
        }
    }

    // Mengembalikan seluruh error validasi yang ditemukan.
    return $errors;
}

// Memastikan folder upload dan log yang diperlukan aplikasi sudah tersedia.
function ensure_upload_directories(): void
{
    // Memeriksa semua folder penting satu per satu.
    foreach ([UPLOAD_PATH, TINDAK_LANJUT_UPLOAD_PATH, LOG_PATH] as $path) {
        // Jika folder belum ada, buat folder beserta parent directory yang diperlukan.
        if (!is_dir($path)) {
            mkdir($path, 0775, true);
        }
    }
}

// Memproses file upload tindak lanjut dan mengembalikan nama file hasil simpan.
function upload_tindak_lanjut_file(array $file): ?string
{
    // Jika user tidak memilih file, anggap tidak ada upload dan kembalikan null.
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    // Jika terjadi error upload selain tidak ada file, lempar exception yang bisa ditampilkan ke user.
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload dokumen gagal diproses.');
    }

    // Mendefinisikan MIME type yang diizinkan beserta ekstensi file akhirnya.
    $allowedMime = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    // Membuka resource finfo untuk mendeteksi MIME type file asli.
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    // Membaca MIME type dari file sementara hasil upload.
    $mime = finfo_file($finfo, $file['tmp_name']);
    // Menutup resource finfo setelah pemeriksaan selesai.
    finfo_close($finfo);

    // Jika MIME type tidak ada di daftar yang diizinkan, tolak upload.
    if (!isset($allowedMime[$mime])) {
        throw new RuntimeException('Jenis file tidak didukung. Gunakan PDF, JPG, atau PNG.');
    }

    // Memastikan folder upload sudah tersedia sebelum file dipindahkan.
    ensure_upload_directories();

    // Membuat nama file acak agar aman dari benturan nama dan sulit ditebak.
    $filename = bin2hex(random_bytes(16)) . '.' . $allowedMime[$mime];
    // Menentukan lokasi tujuan penyimpanan file upload.
    $destination = TINDAK_LANJUT_UPLOAD_PATH . '/' . $filename;

    // Memindahkan file upload dari lokasi sementara ke folder permanen.
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('File gagal disimpan.');
    }

    // Mengembalikan nama file yang tersimpan untuk disimpan ke database.
    return $filename;
}

// Menghapus file upload tindak lanjut berdasarkan nama filenya.
function delete_uploaded_file(?string $filename): void
{
    // Jika nama file kosong, tidak ada file yang perlu dihapus.
    if ($filename === null || $filename === '') {
        return;
    }

    // Menyusun path file dengan basename agar terhindar dari manipulasi path.
    $path = TINDAK_LANJUT_UPLOAD_PATH . '/' . basename($filename);

    // Hapus file hanya jika path tersebut benar-benar merujuk ke file yang ada.
    if (is_file($path)) {
        unlink($path);
    }
}

// Menentukan class CSS menu aktif berdasarkan key menu saat ini.
function active_menu(string $key, string $active): string
{
    return $key === $active ? 'is-active' : '';
}
