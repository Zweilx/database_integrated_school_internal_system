<?php

// Mengaktifkan mode pengetikan ketat untuk konfigurasi master data.
declare(strict_types=1);

// Mengembalikan konfigurasi seluruh entitas master yang dipakai modul administrasi akademik.
function master_entity_configs(): array
{
    return [
        // Konfigurasi master tingkat kelas.
        'tingkat' => [
            'label' => 'Tingkat',
            'table' => 'tingkat',
            'key' => 'id',
            'fields' => [
                ['name' => 'nama', 'label' => 'Nama Tingkat', 'type' => 'text', 'required' => true],
            ],
            'list_columns' => ['nama' => 'Nama'],
            'order_by' => 'nama ASC',
        ],
        // Konfigurasi master program keahlian.
        'program_keahlian' => [
            'label' => 'Program Keahlian',
            'table' => 'program_keahlian',
            'key' => 'id',
            'fields' => [
                ['name' => 'kode', 'label' => 'Kode', 'type' => 'text', 'required' => true],
                ['name' => 'nama', 'label' => 'Nama Program', 'type' => 'text', 'required' => true],
            ],
            'list_columns' => ['kode' => 'Kode', 'nama' => 'Nama'],
            'order_by' => 'nama ASC',
        ],
        // Konfigurasi master tahun ajaran.
        'tahun_ajaran' => [
            'label' => 'Tahun Ajaran',
            'table' => 'tahun_ajaran',
            'key' => 'id',
            'fields' => [
                ['name' => 'nama', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                ['name' => 'tanggal_mulai', 'label' => 'Tanggal Mulai', 'type' => 'date'],
                ['name' => 'tanggal_selesai', 'label' => 'Tanggal Selesai', 'type' => 'date'],
                ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
            ],
            'list_columns' => ['nama' => 'Nama', 'tanggal_mulai' => 'Mulai', 'tanggal_selesai' => 'Selesai', 'is_active' => 'Aktif'],
            'order_by' => 'tanggal_mulai DESC, nama DESC',
        ],
        // Konfigurasi master angkatan siswa.
        'angkatan' => [
            'label' => 'Angkatan',
            'table' => 'angkatan',
            'key' => 'id',
            'fields' => [
                ['name' => 'nama', 'label' => 'Nama Angkatan', 'type' => 'text', 'required' => true],
                ['name' => 'tahun_masuk', 'label' => 'Tahun Masuk', 'type' => 'number', 'required' => true],
                ['name' => 'tahun_lulus_perkiraan', 'label' => 'Perkiraan Lulus', 'type' => 'number'],
                ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
            ],
            'list_columns' => ['nama' => 'Nama', 'tahun_masuk' => 'Masuk', 'tahun_lulus_perkiraan' => 'Perkiraan Lulus', 'is_active' => 'Aktif'],
            'order_by' => 'tahun_masuk DESC, nama DESC',
        ],
        // Konfigurasi master kelas lengkap dengan relasi tingkat, program, wali, dan tahun ajaran.
        'kelas' => [
            'label' => 'Kelas',
            'table' => 'kelas',
            'key' => 'id',
            'fields' => [
                ['name' => 'nama_kelas', 'label' => 'Nama Kelas', 'type' => 'text', 'required' => true],
                ['name' => 'tingkat_id', 'label' => 'Tingkat', 'type' => 'select', 'required' => true, 'options_sql' => 'SELECT id, nama AS label FROM tingkat ORDER BY nama'],
                ['name' => 'program_keahlian_id', 'label' => 'Program Keahlian', 'type' => 'select', 'required' => true, 'options_sql' => 'SELECT id, CONCAT(kode, " - ", nama) AS label FROM program_keahlian ORDER BY nama'],
                ['name' => 'rombel', 'label' => 'Rombel', 'type' => 'number', 'required' => true],
                ['name' => 'wali_guru_id', 'label' => 'Wali Kelas', 'type' => 'select', 'options_sql' => 'SELECT id, CONCAT(kode_guru, " - ", nama) AS label FROM guru ORDER BY nama'],
                ['name' => 'tahun_ajaran_id', 'label' => 'Tahun Ajaran', 'type' => 'select', 'required' => true, 'options_sql' => 'SELECT id, nama AS label FROM tahun_ajaran ORDER BY tanggal_mulai DESC, nama DESC'],
            ],
            'list_sql' => 'SELECT kelas.*, tingkat.nama AS tingkat_nama, program_keahlian.nama AS program_nama, tahun_ajaran.nama AS tahun_ajaran_nama, guru.nama AS wali_nama
                           FROM kelas
                           JOIN tingkat ON tingkat.id = kelas.tingkat_id
                           JOIN program_keahlian ON program_keahlian.id = kelas.program_keahlian_id
                           JOIN tahun_ajaran ON tahun_ajaran.id = kelas.tahun_ajaran_id
                           LEFT JOIN guru ON guru.id = kelas.wali_guru_id',
            'list_columns' => ['nama_kelas' => 'Kelas', 'tingkat_nama' => 'Tingkat', 'program_nama' => 'Program', 'rombel' => 'Rombel', 'wali_nama' => 'Wali', 'tahun_ajaran_nama' => 'Tahun Ajaran'],
            'order_by' => 'kelas.nama_kelas ASC',
        ],
        // Konfigurasi master kategori pelanggaran.
        'kategori_pelanggaran' => [
            'label' => 'Kategori Pelanggaran',
            'table' => 'kategori_pelanggaran',
            'key' => 'id',
            'fields' => [
                ['name' => 'nama', 'label' => 'Nama Kategori', 'type' => 'text', 'required' => true],
                ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea'],
                ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
            ],
            'list_columns' => ['nama' => 'Nama', 'deskripsi' => 'Deskripsi', 'is_active' => 'Aktif'],
            'order_by' => 'nama ASC',
        ],
        // Konfigurasi master aturan pelanggaran yang menyimpan kode dan poin.
        'aturan_pelanggaran' => [
            'label' => 'Aturan Pelanggaran',
            'table' => 'aturan_pelanggaran',
            'key' => 'id',
            'fields' => [
                ['name' => 'kategori_id', 'label' => 'Kategori', 'type' => 'select', 'required' => true, 'options_sql' => 'SELECT id, nama AS label FROM kategori_pelanggaran ORDER BY nama'],
                ['name' => 'kode', 'label' => 'Kode', 'type' => 'text', 'required' => true],
                ['name' => 'nama', 'label' => 'Nama Aturan', 'type' => 'text', 'required' => true],
                ['name' => 'poin', 'label' => 'Poin', 'type' => 'number', 'required' => true],
                ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
            ],
            'list_sql' => 'SELECT aturan_pelanggaran.*, kategori_pelanggaran.nama AS kategori_nama
                           FROM aturan_pelanggaran
                           JOIN kategori_pelanggaran ON kategori_pelanggaran.id = aturan_pelanggaran.kategori_id',
            'list_columns' => ['kode' => 'Kode', 'nama' => 'Nama', 'kategori_nama' => 'Kategori', 'poin' => 'Poin', 'is_active' => 'Aktif'],
            'order_by' => 'aturan_pelanggaran.kode ASC',
        ],
        // Konfigurasi master profil sekolah yang diperlakukan sebagai single record.
        'profil_sekolah' => [
            'label' => 'Profil Sekolah',
            'table' => 'profil_sekolah',
            'key' => 'id',
            'single_record' => true,
            'fixed_id' => 1,
            'fields' => [
                ['name' => 'id', 'label' => 'ID', 'type' => 'hidden', 'default' => 1],
                ['name' => 'nama_sekolah', 'label' => 'Nama Sekolah', 'type' => 'text', 'required' => true],
                ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'required' => true],
                ['name' => 'kota', 'label' => 'Kota', 'type' => 'text', 'required' => true],
                ['name' => 'telp', 'label' => 'Telepon', 'type' => 'text'],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
            ],
            'list_columns' => ['nama_sekolah' => 'Nama', 'kota' => 'Kota', 'telp' => 'Telepon', 'email' => 'Email'],
            'order_by' => 'id ASC',
        ],
    ];
}

// Mengembalikan label tab navigasi untuk setiap entitas master yang tersedia.
function master_entity_tabs(): array
{
    return [
        // Tab untuk master tingkat.
        'tingkat' => 'Tingkat',
        // Tab untuk master program keahlian.
        'program_keahlian' => 'Program Keahlian',
        // Tab untuk master tahun ajaran.
        'tahun_ajaran' => 'Tahun Ajaran',
        // Tab untuk master angkatan.
        'angkatan' => 'Angkatan',
        // Tab untuk master kelas.
        'kelas' => 'Kelas',
        // Tab untuk master kategori pelanggaran.
        'kategori_pelanggaran' => 'Kategori',
        // Tab untuk master aturan pelanggaran.
        'aturan_pelanggaran' => 'Aturan',
        // Tab untuk master profil sekolah.
        'profil_sekolah' => 'Profil Sekolah',
    ];
}
