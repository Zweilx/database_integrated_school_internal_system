-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: sistem_pendataan_sekolah
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `angkatan`
--

DROP TABLE IF EXISTS `angkatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `angkatan` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(20) NOT NULL,
  `tahun_masuk` year(4) NOT NULL,
  `tahun_lulus_perkiraan` year(4) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `angkatan`
--

LOCK TABLES `angkatan` WRITE;
/*!40000 ALTER TABLE `angkatan` DISABLE KEYS */;
INSERT INTO `angkatan` VALUES (1,'2024',2024,2027,1);
/*!40000 ALTER TABLE `angkatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `aturan_pelanggaran`
--

DROP TABLE IF EXISTS `aturan_pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `aturan_pelanggaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kategori_id` int(10) unsigned NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `poin` int(10) unsigned NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`),
  KEY `fk_aturan_kategori` (`kategori_id`),
  CONSTRAINT `fk_aturan_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_pelanggaran` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `aturan_pelanggaran`
--

LOCK TABLES `aturan_pelanggaran` WRITE;
/*!40000 ALTER TABLE `aturan_pelanggaran` DISABLE KEYS */;
INSERT INTO `aturan_pelanggaran` VALUES (1,1,'KD001','Terlambat datang ke sekolah',5,1,'2026-04-05 20:26:15','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `aturan_pelanggaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `guru`
--

DROP TABLE IF EXISTS `guru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `guru` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `kode_guru` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `telp` varchar(20) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `kode_guru` (`kode_guru`),
  CONSTRAINT `fk_guru_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guru`
--

LOCK TABLES `guru` WRITE;
/*!40000 ALTER TABLE `guru` DISABLE KEYS */;
INSERT INTO `guru` VALUES (1,1,'GR001','Drs. Ahmad Wijaya','Kepala Sekolah','081200000001','2026-04-05 20:26:15','2026-04-05 20:26:15'),(2,2,'GR002','Siti Rahmawati, S.Pd','Wakasek Kesiswaan','081200000002','2026-04-05 20:26:15','2026-04-05 20:26:15'),(3,3,'GR003','Budi Santoso, S.Pd','Guru','081200000003','2026-04-05 20:26:15','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `guru` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori_pelanggaran`
--

DROP TABLE IF EXISTS `kategori_pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori_pelanggaran` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_pelanggaran`
--

LOCK TABLES `kategori_pelanggaran` WRITE;
/*!40000 ALTER TABLE `kategori_pelanggaran` DISABLE KEYS */;
INSERT INTO `kategori_pelanggaran` VALUES (1,'Kedisiplinan','Kategori pelanggaran terkait ketertiban dan disiplin',1);
/*!40000 ALTER TABLE `kategori_pelanggaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kelas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(30) NOT NULL,
  `tingkat_id` tinyint(3) unsigned NOT NULL,
  `program_keahlian_id` smallint(5) unsigned NOT NULL,
  `rombel` smallint(5) unsigned NOT NULL,
  `wali_guru_id` bigint(20) unsigned DEFAULT NULL,
  `tahun_ajaran_id` smallint(5) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_kelas` (`nama_kelas`),
  UNIQUE KEY `uq_kelas` (`tingkat_id`,`program_keahlian_id`,`rombel`,`tahun_ajaran_id`),
  KEY `fk_kelas_program` (`program_keahlian_id`),
  KEY `fk_kelas_wali` (`wali_guru_id`),
  KEY `fk_kelas_tahun` (`tahun_ajaran_id`),
  CONSTRAINT `fk_kelas_program` FOREIGN KEY (`program_keahlian_id`) REFERENCES `program_keahlian` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_kelas_tahun` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_kelas_tingkat` FOREIGN KEY (`tingkat_id`) REFERENCES `tingkat` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_kelas_wali` FOREIGN KEY (`wali_guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES (1,'XII RPL 4',1,1,4,3,1,'2026-04-05 20:26:15','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `keputusan_siswa`
--

DROP TABLE IF EXISTS `keputusan_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `keputusan_siswa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `dibuat_berdasarkan_pelanggaran_id` bigint(20) unsigned DEFAULT NULL,
  `jenis_keputusan` enum('peringatan','pembinaan','pemanggilan_ortu','skorsing','lainnya') NOT NULL,
  `total_poin_snapshot` int(10) unsigned NOT NULL DEFAULT 0,
  `deskripsi` text NOT NULL,
  `status` enum('draft','approved','final','locked','cancelled') NOT NULL DEFAULT 'draft',
  `dibuat_oleh_guru_id` bigint(20) unsigned NOT NULL,
  `disetujui_oleh_guru_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal_keputusan` date NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_keputusan_pelanggaran` (`dibuat_berdasarkan_pelanggaran_id`),
  KEY `fk_keputusan_dibuat_guru` (`dibuat_oleh_guru_id`),
  KEY `fk_keputusan_disetujui_guru` (`disetujui_oleh_guru_id`),
  KEY `idx_keputusan_siswa` (`siswa_id`),
  KEY `idx_keputusan_status` (`status`),
  CONSTRAINT `fk_keputusan_dibuat_guru` FOREIGN KEY (`dibuat_oleh_guru_id`) REFERENCES `guru` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_keputusan_disetujui_guru` FOREIGN KEY (`disetujui_oleh_guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_keputusan_pelanggaran` FOREIGN KEY (`dibuat_berdasarkan_pelanggaran_id`) REFERENCES `pelanggaran` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_keputusan_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keputusan_siswa`
--

LOCK TABLES `keputusan_siswa` WRITE;
/*!40000 ALTER TABLE `keputusan_siswa` DISABLE KEYS */;
INSERT INTO `keputusan_siswa` VALUES (1,1,1,'pemanggilan_ortu',5,'Siswa diputuskan untuk dilakukan pemanggilan orang tua.','final',2,1,'2026-04-02','2026-04-05 20:26:15','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `keputusan_siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kontak_wali`
--

DROP TABLE IF EXISTS `kontak_wali`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kontak_wali` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `hubungan` enum('ayah','ibu','wali') NOT NULL,
  `nama` varchar(100) NOT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `telp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kontak_wali` (`siswa_id`,`hubungan`),
  CONSTRAINT `fk_kontak_wali_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kontak_wali`
--

LOCK TABLES `kontak_wali` WRITE;
/*!40000 ALTER TABLE `kontak_wali` DISABLE KEYS */;
INSERT INTO `kontak_wali` VALUES (1,1,'ayah','Rudi Hartono','Karyawan Swasta','081300000001','Jl. Melati No. 10, Jakarta',1,'2026-04-05 20:26:15','2026-04-05 20:26:15'),(2,1,'ibu','Dewi Lestari','Ibu Rumah Tangga','081300000002','Jl. Melati No. 10, Jakarta',0,'2026-04-05 20:26:15','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `kontak_wali` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_aktivitas`
--

DROP TABLE IF EXISTS `log_aktivitas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `log_aktivitas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `guru_id` bigint(20) unsigned DEFAULT NULL,
  `aksi` varchar(30) NOT NULL,
  `modul` varchar(50) NOT NULL,
  `referensi_tabel` varchar(50) DEFAULT NULL,
  `referensi_id` bigint(20) unsigned DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_log_guru` (`guru_id`),
  KEY `idx_log_user` (`user_id`),
  KEY `idx_log_modul` (`modul`),
  KEY `idx_log_created_at` (`created_at`),
  CONSTRAINT `fk_log_guru` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_aktivitas`
--

LOCK TABLES `log_aktivitas` WRITE;
/*!40000 ALTER TABLE `log_aktivitas` DISABLE KEYS */;
INSERT INTO `log_aktivitas` VALUES (1,1,1,'create_account','users','users',2,'Kepala sekolah membuat akun manajemen.','127.0.0.1','Seeder','2026-04-05 20:26:15'),(2,2,2,'create_account','users','users',3,'Manajemen membuat akun guru.','127.0.0.1','Seeder','2026-04-05 20:26:15'),(3,2,2,'create_account','users','users',4,'Manajemen membuat akun siswa.','127.0.0.1','Seeder','2026-04-05 20:26:15'),(4,3,3,'create','pelanggaran','pelanggaran',1,'Guru membuat data pelanggaran siswa.','127.0.0.1','Seeder','2026-04-05 20:26:15'),(5,2,2,'create','surat','surat',1,'Manajemen membuat surat panggilan orang tua.','127.0.0.1','Seeder','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `log_aktivitas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pelanggaran`
--

DROP TABLE IF EXISTS `pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pelanggaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `aturan_id` bigint(20) unsigned NOT NULL,
  `dicatat_oleh_guru_id` bigint(20) unsigned NOT NULL,
  `tanggal_kejadian` datetime NOT NULL DEFAULT current_timestamp(),
  `keterangan` text DEFAULT NULL,
  `status` enum('draft','submitted','approved','final','locked','cancelled') NOT NULL DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_pelanggaran_aturan` (`aturan_id`),
  KEY `idx_pelanggaran_siswa` (`siswa_id`),
  KEY `idx_pelanggaran_guru` (`dicatat_oleh_guru_id`),
  KEY `idx_pelanggaran_status` (`status`),
  KEY `idx_pelanggaran_tanggal` (`tanggal_kejadian`),
  CONSTRAINT `fk_pelanggaran_aturan` FOREIGN KEY (`aturan_id`) REFERENCES `aturan_pelanggaran` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pelanggaran_guru` FOREIGN KEY (`dicatat_oleh_guru_id`) REFERENCES `guru` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pelanggaran_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelanggaran`
--

LOCK TABLES `pelanggaran` WRITE;
/*!40000 ALTER TABLE `pelanggaran` DISABLE KEYS */;
INSERT INTO `pelanggaran` VALUES (1,1,1,3,'2026-04-01 07:15:00','Siswa datang terlambat 15 menit','approved','2026-04-05 20:26:15','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `pelanggaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profil_sekolah`
--

DROP TABLE IF EXISTS `profil_sekolah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profil_sekolah` (
  `id` tinyint(3) unsigned NOT NULL,
  `nama_sekolah` varchar(120) NOT NULL,
  `alamat` text NOT NULL,
  `kota` varchar(80) NOT NULL,
  `telp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profil_sekolah`
--

LOCK TABLES `profil_sekolah` WRITE;
/*!40000 ALTER TABLE `profil_sekolah` DISABLE KEYS */;
INSERT INTO `profil_sekolah` VALUES (1,'SMK Contoh Nusantara','Jl. Pendidikan No. 1','Jakarta','0215550001','info@smkcontoh.sch.id','2026-04-05 20:26:15','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `profil_sekolah` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_keahlian`
--

DROP TABLE IF EXISTS `program_keahlian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_keahlian` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_keahlian`
--

LOCK TABLES `program_keahlian` WRITE;
/*!40000 ALTER TABLE `program_keahlian` DISABLE KEYS */;
INSERT INTO `program_keahlian` VALUES (1,'RPL','Rekayasa Perangkat Lunak');
/*!40000 ALTER TABLE `program_keahlian` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` tinyint(3) unsigned NOT NULL,
  `kode` varchar(30) NOT NULL,
  `nama` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'kepala_sekolah','Kepala Sekolah'),(2,'manajemen','Manajemen'),(3,'guru','Guru'),(4,'siswa','Siswa');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `siswa`
--

DROP TABLE IF EXISTS `siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `siswa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `nis` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` text DEFAULT NULL,
  `status` enum('aktif','tidak_aktif','lulus','pindah') NOT NULL DEFAULT 'aktif',
  `kelas_id` bigint(20) unsigned NOT NULL,
  `angkatan_id` smallint(5) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nis` (`nis`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `idx_siswa_kelas` (`kelas_id`),
  KEY `idx_siswa_angkatan` (`angkatan_id`),
  CONSTRAINT `fk_siswa_angkatan` FOREIGN KEY (`angkatan_id`) REFERENCES `angkatan` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_siswa_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_siswa_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `siswa`
--

LOCK TABLES `siswa` WRITE;
/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
INSERT INTO `siswa` VALUES (1,4,'24001','Anisa Putri','P','Jl. Melati No. 10, Jakarta','aktif',1,1,'2026-04-05 20:26:15','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `surat`
--

DROP TABLE IF EXISTS `surat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `surat` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `jenis_surat` enum('panggilan_ortu','peringatan','pindah') NOT NULL,
  `nomor_surat` varchar(50) NOT NULL,
  `tanggal_dibuat` date NOT NULL,
  `tahun_ajaran_id` smallint(5) unsigned NOT NULL,
  `profil_sekolah_id` tinyint(3) unsigned NOT NULL,
  `dibuat_oleh_guru_id` bigint(20) unsigned NOT NULL,
  `status_surat` enum('draft','approved','final','printed','cancelled') NOT NULL DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomor_surat` (`nomor_surat`),
  KEY `fk_surat_tahun` (`tahun_ajaran_id`),
  KEY `fk_surat_profil` (`profil_sekolah_id`),
  KEY `fk_surat_guru` (`dibuat_oleh_guru_id`),
  KEY `idx_surat_siswa` (`siswa_id`),
  KEY `idx_surat_jenis` (`jenis_surat`),
  KEY `idx_surat_status` (`status_surat`),
  CONSTRAINT `fk_surat_guru` FOREIGN KEY (`dibuat_oleh_guru_id`) REFERENCES `guru` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_surat_profil` FOREIGN KEY (`profil_sekolah_id`) REFERENCES `profil_sekolah` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_surat_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_surat_tahun` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surat`
--

LOCK TABLES `surat` WRITE;
/*!40000 ALTER TABLE `surat` DISABLE KEYS */;
INSERT INTO `surat` VALUES (1,1,'panggilan_ortu','421.5/SMK-CN/IV/2026/001','2026-04-02',1,1,2,'final','2026-04-05 20:26:15','2026-04-05 20:26:15'),(2,1,'peringatan','421.5/SMK-CN/IV/2026/002','2026-04-03',1,1,2,'final','2026-04-05 20:26:15','2026-04-05 20:26:15'),(3,1,'pindah','421.5/SMK-CN/IV/2026/003','2026-04-04',1,1,1,'draft','2026-04-05 20:26:15','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `surat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `surat_panggilan_ortu`
--

DROP TABLE IF EXISTS `surat_panggilan_ortu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `surat_panggilan_ortu` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surat_id` bigint(20) unsigned NOT NULL,
  `pelanggaran_id` bigint(20) unsigned DEFAULT NULL,
  `keputusan_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal_panggilan` date NOT NULL,
  `jam_panggilan` time NOT NULL,
  `tempat` varchar(150) NOT NULL,
  `alasan` text NOT NULL,
  `catatan` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `surat_id` (`surat_id`),
  KEY `fk_spo_pelanggaran` (`pelanggaran_id`),
  KEY `fk_spo_keputusan` (`keputusan_id`),
  CONSTRAINT `fk_spo_keputusan` FOREIGN KEY (`keputusan_id`) REFERENCES `keputusan_siswa` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_spo_pelanggaran` FOREIGN KEY (`pelanggaran_id`) REFERENCES `pelanggaran` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_spo_surat` FOREIGN KEY (`surat_id`) REFERENCES `surat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surat_panggilan_ortu`
--

LOCK TABLES `surat_panggilan_ortu` WRITE;
/*!40000 ALTER TABLE `surat_panggilan_ortu` DISABLE KEYS */;
INSERT INTO `surat_panggilan_ortu` VALUES (1,1,1,1,'2026-04-08','08:00:00','Ruang BK','Pemanggilan orang tua terkait pelanggaran kedisiplinan','Harap hadir tepat waktu.');
/*!40000 ALTER TABLE `surat_panggilan_ortu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `surat_peringatan`
--

DROP TABLE IF EXISTS `surat_peringatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `surat_peringatan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surat_id` bigint(20) unsigned NOT NULL,
  `keputusan_id` bigint(20) unsigned DEFAULT NULL,
  `tingkat_peringatan` enum('SP1','SP2','SP3') NOT NULL,
  `total_poin_snapshot` int(10) unsigned NOT NULL DEFAULT 0,
  `isi_peringatan` text NOT NULL,
  `tindak_lanjut` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `surat_id` (`surat_id`),
  KEY `fk_spr_keputusan` (`keputusan_id`),
  CONSTRAINT `fk_spr_keputusan` FOREIGN KEY (`keputusan_id`) REFERENCES `keputusan_siswa` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_spr_surat` FOREIGN KEY (`surat_id`) REFERENCES `surat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surat_peringatan`
--

LOCK TABLES `surat_peringatan` WRITE;
/*!40000 ALTER TABLE `surat_peringatan` DISABLE KEYS */;
INSERT INTO `surat_peringatan` VALUES (1,2,1,'SP1',5,'Sekolah memberikan Surat Peringatan 1 kepada siswa.','Siswa wajib mengikuti pembinaan lanjutan.');
/*!40000 ALTER TABLE `surat_peringatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `surat_pindah`
--

DROP TABLE IF EXISTS `surat_pindah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `surat_pindah` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surat_id` bigint(20) unsigned NOT NULL,
  `sekolah_tujuan` varchar(150) NOT NULL,
  `alasan_pindah` text NOT NULL,
  `tanggal_pindah` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `surat_id` (`surat_id`),
  CONSTRAINT `fk_sp_surat` FOREIGN KEY (`surat_id`) REFERENCES `surat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surat_pindah`
--

LOCK TABLES `surat_pindah` WRITE;
/*!40000 ALTER TABLE `surat_pindah` DISABLE KEYS */;
INSERT INTO `surat_pindah` VALUES (1,3,'SMK Negeri 2 Jakarta','Mengikuti domisili orang tua',NULL,'Masih berupa draft pengajuan.');
/*!40000 ALTER TABLE `surat_pindah` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tahun_ajaran`
--

DROP TABLE IF EXISTS `tahun_ajaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tahun_ajaran` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(20) NOT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tahun_ajaran`
--

LOCK TABLES `tahun_ajaran` WRITE;
/*!40000 ALTER TABLE `tahun_ajaran` DISABLE KEYS */;
INSERT INTO `tahun_ajaran` VALUES (1,'2025/2026','2025-07-14','2026-06-30',1);
/*!40000 ALTER TABLE `tahun_ajaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tindak_lanjut`
--

DROP TABLE IF EXISTS `tindak_lanjut`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tindak_lanjut` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pelanggaran_id` bigint(20) unsigned NOT NULL,
  `dibuat_oleh_guru_id` bigint(20) unsigned NOT NULL,
  `pihak` enum('siswa','orang_tua') NOT NULL,
  `status` enum('draft','proses','selesai','dibatalkan') NOT NULL DEFAULT 'draft',
  `file_dokumen` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_tindak_lanjut_pelanggaran` (`pelanggaran_id`),
  KEY `fk_tindak_lanjut_guru` (`dibuat_oleh_guru_id`),
  CONSTRAINT `fk_tindak_lanjut_guru` FOREIGN KEY (`dibuat_oleh_guru_id`) REFERENCES `guru` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_tindak_lanjut_pelanggaran` FOREIGN KEY (`pelanggaran_id`) REFERENCES `pelanggaran` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tindak_lanjut`
--

LOCK TABLES `tindak_lanjut` WRITE;
/*!40000 ALTER TABLE `tindak_lanjut` DISABLE KEYS */;
INSERT INTO `tindak_lanjut` VALUES (1,1,3,'siswa','proses',NULL,'Siswa diberi pembinaan awal oleh guru piket','2026-04-01 08:00:00','2026-04-05 20:26:15','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `tindak_lanjut` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tingkat`
--

DROP TABLE IF EXISTS `tingkat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tingkat` (
  `id` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(10) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tingkat`
--

LOCK TABLES `tingkat` WRITE;
/*!40000 ALTER TABLE `tingkat` DISABLE KEYS */;
INSERT INTO `tingkat` VALUES (1,'XII');
/*!40000 ALTER TABLE `tingkat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` tinyint(3) unsigned NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nama_tampil` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_oleh_user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `fk_users_role` (`role_id`),
  KEY `fk_users_created_by` (`dibuat_oleh_user_id`),
  CONSTRAINT `fk_users_created_by` FOREIGN KEY (`dibuat_oleh_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'kepsek','$2y$12$P49juvvnXIKNsji426.uZ.j19SNNEPbrBkXl1U8ysPohZZOUymxLa','Drs. Ahmad Wijaya',1,NULL,'2026-04-05 20:26:15','2026-04-05 20:26:15'),(2,2,'manajemen','$2y$12$4/79H.Ilpve9Xz9XwpOUzuB0EFR56pJeawNJ2GfTWhsHNP1gFlhPe','Siti Rahmawati, S.Pd',1,1,'2026-04-05 20:26:15','2026-04-05 20:26:15'),(3,3,'guru1','$2y$12$YtZhxu8pYNB.zerueufGyurla.0kBnAyZieHzaAcVshtKdrX3a9VC','Budi Santoso, S.Pd',1,2,'2026-04-05 20:26:15','2026-04-05 20:26:15'),(4,4,'24001','$2y$12$GUOkK8ps5ZMrXJdxcWLSCexuqwMwi0gZF9GWJ.37Iht5hQYaQn.LG','Anisa Putri',1,2,'2026-04-05 20:26:15','2026-04-05 20:26:15');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'sistem_pendataan_sekolah'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-06  6:53:56
