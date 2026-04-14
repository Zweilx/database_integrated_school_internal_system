# Panduan Pengguna Sistem Pendataan Sekolah

Dokumen ini menjelaskan cara mengakses dan menggunakan sistem untuk setiap peran:

- Kepala Sekolah
- Manajemen
- Guru
- Siswa

Panduan ini mengikuti implementasi aplikasi native PHP yang ada di proyek ini.

## 1. Cara Mengakses Sistem

### A. Menjalankan sistem secara lokal

1. Pastikan MySQL/MariaDB aktif.
2. Pastikan database `sistem_pendataan_sekolah` sudah di-import.
3. Jalankan aplikasi dari folder proyek:

```powershell
npm run serve
```

4. Buka browser dan akses salah satu link berikut:

- `http://localhost:8000/`
- `http://localhost:8000/auth/login.php`

Jika aplikasi dijalankan melalui Apache XAMPP dan folder proyek berada di `htdocs`, sistem juga bisa diakses melalui:

- `http://localhost/poin_siswa_final/`

### B. Akun demo

Jika password akun demo belum diketahui, reset terlebih dahulu:

```powershell
& "C:\xxampp\php\php.exe" .\database\reset_demo_passwords.php
```

Setelah reset, gunakan akun berikut:

- Kepala Sekolah: `kepsek` / `Sekolah123!`
- Manajemen: `manajemen` / `Sekolah123!`
- Guru: `guru1` / `Sekolah123!`
- Guru BK: `guru2` / `Sekolah123!`
- Siswa: `24001` / `Sekolah123!`
- Siswa: `24002` / `Sekolah123!`
- Siswa: `24003` / `Sekolah123!`

### C. Cara login

1. Buka halaman login.
2. Masukkan `username`.
3. Masukkan `password`.
4. Klik tombol `Login`.
5. Sistem akan mengarahkan pengguna ke dashboard sesuai perannya.

### D. Cara logout

1. Klik tombol `Logout` di kanan atas.
2. Sistem akan mengakhiri sesi login dan kembali ke halaman masuk.

## 2. Gambaran Tampilan Sistem

Setelah login, tampilan utama terdiri dari:

- Sidebar kiri: menu utama sesuai hak akses pengguna.
- Topbar atas: judul halaman, nama pengguna, role, dan tombol logout.
- Area konten: dashboard, tabel data, form input, atau detail data.

Elemen umum yang sering dipakai:

- `Dashboard`: ringkasan data utama.
- `Cari` atau `Filter`: untuk menyaring data.
- `Lihat`: membuka detail data.
- `Edit`: memperbarui data jika diizinkan.
- `Print`: mencetak surat.
- Badge status: menandai status seperti `draft`, `approved`, `final`, `printed`, `cancelled`, `proses`, atau `selesai`.

## 3. Panduan Per Role

## 3.1 Kepala Sekolah

### Hak akses

Kepala Sekolah memiliki akses penuh ke seluruh modul:

- Dashboard
- Akun
- Guru
- Siswa
- Akademik
- Pelanggaran Master
- Profil Sekolah
- Pelanggaran
- Tindak Lanjut
- Keputusan Siswa
- Surat
- Log Aktivitas

### Hal yang bisa dilakukan

- Membuat akun `manajemen`, `guru`, dan `siswa`
- Mengelola seluruh master data
- Melihat semua data siswa, pelanggaran, keputusan, surat, dan log
- Menyetujui, memfinalkan, mengubah, dan menghapus data yang diizinkan sistem

### Langkah penggunaan utama

#### A. Membuat akun pengguna

1. Masuk ke menu `Akun`.
2. Klik `Tambah` atau `Buat akun`.
3. Isi data akun.
4. Pilih role yang diizinkan.
5. Simpan data.

Catatan:

- Kepala Sekolah dapat membuat akun `manajemen`, `guru`, dan `siswa`.

#### B. Mengelola data guru dan siswa

1. Masuk ke menu `Guru` atau `Siswa`.
2. Gunakan tombol tambah untuk membuat data baru.
3. Gunakan `Lihat` atau `Edit` untuk memperbarui data.
4. Pastikan siswa sudah terhubung ke `kelas` dan `angkatan`.

#### C. Mengelola master akademik

1. Masuk ke menu `Akademik`.
2. Pilih entitas yang ingin dikelola:
   `tingkat`, `program_keahlian`, `tahun_ajaran`, `angkatan`, atau `kelas`.
3. Tambah atau edit data sesuai kebutuhan sekolah.

#### D. Mengelola master pelanggaran

1. Masuk ke menu `Pelanggaran Master`.
2. Kelola:
   `kategori_pelanggaran` dan `aturan_pelanggaran`.
3. Pastikan poin pelanggaran diisi benar, karena total poin siswa diambil dari tabel aturan.

#### E. Meninjau pelanggaran dan tindak lanjut

1. Masuk ke menu `Pelanggaran`.
2. Gunakan filter atau pencarian bila perlu.
3. Buka detail data untuk melihat status dan isi catatan.
4. Masuk ke menu `Tindak Lanjut` untuk melihat atau memperbarui tindak lanjut.

#### F. Mengelola keputusan siswa

1. Masuk ke menu `Keputusan Siswa`.
2. Tambahkan keputusan baru atau ubah keputusan yang ada.
3. Gunakan status dengan hati-hati.

Catatan:

- Data dengan status `final` atau `locked` harus dianggap final.

#### G. Mengelola surat

1. Masuk ke menu `Surat`.
2. Klik `Buat surat`.
3. Pilih siswa, jenis surat, tanggal dibuat, tahun ajaran, profil sekolah, dan status.
4. Isi detail surat sesuai jenisnya.
5. Simpan.
6. Gunakan menu `Lihat` untuk membuka detail surat.
7. Gunakan tombol `Print` untuk tampilan cetak.

Catatan:

- Nomor surat dibuat otomatis oleh sistem saat surat disimpan.

#### H. Melihat log aktivitas

1. Masuk ke menu `Log Aktivitas`.
2. Tinjau aktivitas penting seperti login, pembuatan akun, pembuatan surat, dan perubahan data.

## 3.2 Manajemen

### Hak akses

Manajemen memiliki akses operasional hampir penuh ke modul:

- Dashboard
- Akun
- Guru
- Siswa
- Akademik
- Pelanggaran Master
- Profil Sekolah
- Pelanggaran
- Tindak Lanjut
- Keputusan Siswa
- Surat
- Log Aktivitas

### Batasan

- Tidak boleh membuat akun `kepala_sekolah`
- Tidak boleh membuat akun `manajemen`
- Tidak boleh menghapus keputusan siswa yang sudah `final` atau `locked`
- Tidak boleh menghapus data sensitif yang sudah final atau terkunci

### Langkah penggunaan utama

#### A. Membuat akun

1. Masuk ke menu `Akun`.
2. Tambahkan akun baru.
3. Pilih hanya role `guru` atau `siswa`.
4. Simpan data.

#### B. Mengelola data operasional

Manajemen dapat menggunakan menu berikut untuk pekerjaan harian:

- `Guru`
- `Siswa`
- `Akademik`
- `Pelanggaran Master`
- `Pelanggaran`
- `Tindak Lanjut`
- `Keputusan Siswa`
- `Surat`

#### C. Membuat surat

1. Masuk ke menu `Surat`.
2. Klik `Buat surat`.
3. Pilih jenis surat:
   `panggilan_ortu`, `peringatan`, atau `pindah`.
4. Isi detail sesuai form yang muncul.
5. Simpan.
6. Buka detail jika ingin cek hasil.
7. Klik `Print` jika surat ingin dicetak.

Catatan:

- Nomor surat dibuat otomatis.
- Status surat harus disesuaikan dengan proses kerja sekolah.

#### D. Mengelola keputusan siswa

1. Masuk ke menu `Keputusan Siswa`.
2. Buat atau edit keputusan yang masih boleh diubah.
3. Jangan hapus atau ubah data yang sudah `final` atau `locked`.

## 3.3 Guru

### Hak akses

Guru dapat mengakses:

- Dashboard
- Siswa
- Pelanggaran
- Tindak Lanjut
- Keputusan Siswa
- Surat

### Batasan

- Tidak dapat membuat akun
- Tidak dapat mengelola role pengguna
- Tidak dapat mengubah master data sensitif
- Tidak dapat menghapus keputusan final atau locked
- Tidak dapat mengubah surat milik orang lain
- Hanya dapat mengedit surat miliknya sendiri yang masih `draft`

### Langkah penggunaan utama

#### A. Mencatat pelanggaran siswa

1. Masuk ke menu `Pelanggaran`.
2. Klik tombol tambah data.
3. Pilih siswa.
4. Pilih aturan pelanggaran.
5. Isi detail kejadian.
6. Simpan.

Catatan:

- Poin pelanggaran tidak diisi manual.
- Total poin diambil dari `aturan_pelanggaran.poin`.

#### B. Membuat tindak lanjut

1. Masuk ke menu `Tindak Lanjut`.
2. Klik `Tambah tindak lanjut`.
3. Pilih pelanggaran terkait.
4. Pilih pihak dan status.
5. Isi tanggal dan catatan.
6. Jika perlu, unggah dokumen pendukung.
7. Simpan.

Catatan:

- Dokumen pendukung yang diterima: PDF, JPG, atau PNG.

#### C. Membuat surat draft

1. Masuk ke menu `Surat`.
2. Klik `Buat surat`.
3. Pilih siswa dan jenis surat.
4. Isi form sesuai kebutuhan.
5. Simpan sebagai `draft`.

Catatan:

- Guru hanya boleh mengedit surat miliknya sendiri yang masih `draft`.
- Nomor surat dibuat otomatis oleh sistem saat surat disimpan.

#### D. Melihat data siswa

1. Masuk ke menu `Siswa`.
2. Cari siswa yang ingin dilihat.
3. Buka detail untuk melihat kelas, angkatan, kontak wali, dan ringkasan data terkait.

## 3.4 Siswa

### Hak akses

Siswa dapat mengakses:

- Dashboard
- Siswa
- Pelanggaran
- Tindak Lanjut
- Keputusan Siswa
- Surat

### Batasan

- Tidak dapat membuat akun
- Tidak dapat melihat data siswa lain
- Tidak dapat mengubah data disiplin
- Tidak dapat mengakses log aktivitas penuh
- Tidak dapat mengelola master data

### Langkah penggunaan utama

#### A. Melihat dashboard pribadi

Setelah login, siswa akan melihat ringkasan:

- Kelas
- Angkatan
- Total pelanggaran
- Total poin
- Tindak lanjut terbaru
- Keputusan terbaru
- Surat terbaru

#### B. Melihat profil dan data kelas

1. Masuk ke menu `Siswa`.
2. Lihat data profil sendiri.
3. Cek kelas, angkatan, dan data wali bila tersedia.

#### C. Melihat riwayat pelanggaran

1. Masuk ke menu `Pelanggaran`.
2. Sistem hanya menampilkan data milik siswa yang sedang login.
3. Buka detail bila ingin melihat informasi lebih lengkap.

#### D. Melihat tindak lanjut dan keputusan

1. Masuk ke menu `Tindak Lanjut` atau `Keputusan Siswa`.
2. Baca status terbaru yang berkaitan dengan akun sendiri.

#### E. Melihat surat

1. Masuk ke menu `Surat`.
2. Sistem hanya menampilkan surat yang terkait dengan akun sendiri.
3. Buka detail surat jika diperlukan.
4. Gunakan `Print` bila surat tersedia dan perlu dicetak.

## 4. Panduan Status Data

### A. Status surat

- `draft`: surat masih disiapkan
- `approved`: surat sudah disetujui
- `final`: surat final
- `printed`: surat sudah dicetak
- `cancelled`: surat dibatalkan

### B. Status pelanggaran

Status pelanggaran mengikuti data di sistem, misalnya:

- `draft`
- `submitted`
- `approved`
- `final`
- `locked`
- `cancelled`

### C. Status tindak lanjut

Status tindak lanjut mengikuti data pada tabel, misalnya:

- `draft`
- `proses`
- `selesai`

## 5. Tips Penggunaan

- Gunakan pencarian pada tabel untuk mempercepat pencarian data.
- Periksa status data sebelum melakukan edit atau delete.
- Gunakan tombol `Print` hanya saat isi surat sudah benar.
- Pastikan data siswa, kelas, dan tahun ajaran sudah benar sebelum membuat surat atau keputusan.
- Jangan membagikan akun dan password ke pengguna lain.

## 6. Solusi Jika Ada Masalah

### Tidak bisa login

- Pastikan username dan password benar.
- Pastikan akun masih aktif.
- Jika perlu, reset password demo dengan script `database/reset_demo_passwords.php`.

### Halaman tidak bisa diakses

- Kemungkinan role Anda tidak memiliki izin untuk modul tersebut.
- Login dengan akun yang sesuai.

### Data tidak muncul

- Periksa filter pencarian.
- Pastikan data memang sudah dibuat.
- Untuk siswa, sistem hanya menampilkan data milik akun sendiri.

### Surat tidak punya nomor manual

- Ini normal.
- Nomor surat dibuat otomatis oleh sistem saat surat disimpan.

## 7. Ringkasan Cepat Menu Per Role

### Kepala Sekolah

- Semua menu tersedia

### Manajemen

- Semua menu operasional tersedia
- Tidak bisa membuat akun kepala sekolah atau manajemen

### Guru

- Dashboard, Siswa, Pelanggaran, Tindak Lanjut, Keputusan Siswa, Surat

### Siswa

- Dashboard, Siswa, Pelanggaran, Tindak Lanjut, Keputusan Siswa, Surat
- Hanya untuk data sendiri
