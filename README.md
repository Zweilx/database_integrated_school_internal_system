# Sistem Pendataan Sekolah

Web app administrasi sekolah berbasis native PHP 8+, PDO, dan MySQL/MariaDB. Implementasi mengikuti schema `sistem_pendataan_sekolah` yang sudah ada, termasuk role `kepala_sekolah`, `manajemen`, `guru`, dan `siswa`.

## Fitur utama

- Login, logout, session protection, dan RBAC
- Dashboard berbeda untuk setiap role
- Manajemen akun, guru, siswa, dan kontak wali
- Master data akademik dan master pelanggaran
- Modul pelanggaran, tindak lanjut, keputusan siswa, dan surat
- Print view untuk surat
- Audit log otomatis ke `log_aktivitas`

## Struktur folder

- `auth/`: login dan logout
- `config/`: bootstrap, koneksi DB
- `database/`: dump SQL dan helper setup
- `docs/`: panduan pengguna
- `includes/`: helper, auth, permissions, csrf, logger
- `layouts/`: layout guest dan app
- `pages/`: dashboard, forbidden, not found, surat print
- `modules/`: modul CRUD utama
- `assets/css/`: styling light theme
- `assets/js/`: script kecil untuk interaksi UI
- `uploads/`: dokumen tindak lanjut
- `logs/`: fallback error log

## Database

Konfigurasi saat ini memakai stack `C:\xxampp`:

- Host: `127.0.0.1`
- Port: `3306`
- Database: `sistem_pendataan_sekolah`
- Username: `root`
- Password: kosong

## Import SQL

1. Pastikan MySQL/MariaDB dari `C:\xxampp` berjalan.
2. Buat database jika belum ada:

```powershell
& "C:\xxampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS sistem_pendataan_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
```

3. Import dump:

```powershell
Get-Content .\database\sistem_pendataan_sekolah.sql | & "C:\xxampp\mysql\bin\mysql.exe" -u root sistem_pendataan_sekolah
```

## Demo credentials

Jika password seed belum diketahui, reset semuanya ke password yang sama:

```powershell
& "C:\xxampp\php\php.exe" .\database\reset_demo_passwords.php
```

Setelah reset, gunakan:

- `kepsek` / `Sekolah123!`
- `manajemen` / `Sekolah123!`
- `guru1` / `Sekolah123!`
- `guru2` / `Sekolah123!`
- `24001` / `Sekolah123!`
- `24002` / `Sekolah123!`
- `24003` / `Sekolah123!`

## Menjalankan aplikasi

```powershell
npm run serve
```

Lalu buka:

- `http://localhost:8000/` untuk built-in PHP server

## Panduan pengguna

Panduan penggunaan sistem per role tersedia di:

- `docs/panduan_pengguna.md`
## Catatan implementasi

- Semua query memakai PDO prepared statements
- Password memakai `password_hash()`
- Session di-regenerate saat login
- Akses `siswa` dibatasi ke data miliknya sendiri
- Upload dokumen tindak lanjut disimpan di `uploads/tindak_lanjut` dan diunduh lewat route terproteksi
