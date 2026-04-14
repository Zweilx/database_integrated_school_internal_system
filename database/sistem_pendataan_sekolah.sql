-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: sistem_pendataan_sekolah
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `angkatan`
--

LOCK TABLES `angkatan` WRITE;
/*!40000 ALTER TABLE `angkatan` DISABLE KEYS */;
INSERT INTO `angkatan` VALUES (1,'2024',2024,2027,1),(2,'2025',2025,2028,1),(3,'2026',2026,2029,1);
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `aturan_pelanggaran`
--

LOCK TABLES `aturan_pelanggaran` WRITE;
/*!40000 ALTER TABLE `aturan_pelanggaran` DISABLE KEYS */;
INSERT INTO `aturan_pelanggaran` VALUES (1,1,'KD001','Terlambat datang ke sekolah',5,1,'2026-04-05 20:26:15','2026-04-05 20:26:15'),(2,1,'KD002','Tidak memakai atribut lengkap',10,1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(3,1,'KD003','Keluar kelas tanpa izin',15,1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(4,1,'KD004','Bolos saat jam pelajaran',20,1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(5,2,'BR001','Merokok di area sekolah',35,1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(6,2,'BR002','Membawa barang terlarang',50,1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(7,3,'ET001','Berkata tidak sopan kepada guru',15,1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(8,4,'AD001','Tidak menyerahkan surat izin ketidakhadiran',5,1,'2026-04-15 03:47:15','2026-04-15 03:47:15');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guru`
--

LOCK TABLES `guru` WRITE;
/*!40000 ALTER TABLE `guru` DISABLE KEYS */;
INSERT INTO `guru` VALUES (1,1,'GR001','Drs. Ahmad Wijaya','Kepala Sekolah','081200000001','2026-04-05 20:26:15','2026-04-05 20:26:15'),(2,2,'GR002','Siti Rahmawati, S.Pd','Wakasek Kesiswaan','081200000002','2026-04-05 20:26:15','2026-04-05 20:26:15'),(3,3,'GR003','Budi Santoso, S.Pd','Guru','081200000003','2026-04-05 20:26:15','2026-04-05 20:26:15'),(4,9,'GR004','Dian Pratama, S.Pd','Guru BK','081200000004','2026-04-15 03:47:15','2026-04-15 03:47:15'),(5,10,'GR005','Rahmat Hidayat, S.Kom','Wali Kelas','081200000005','2026-04-15 03:47:15','2026-04-15 03:47:15'),(6,11,'GR006','Laila Nuraini, S.Pd','Guru Kesiswaan','081200000006','2026-04-15 03:47:15','2026-04-15 03:47:15'),(7,16,'GR007','Maya Salsabila, S.Ds','Wali Kelas DKV','081200000007','2026-04-15 03:54:53','2026-04-15 03:54:53'),(8,17,'GR008','Feri Kurniawan, S.Sn','Wali Kelas Animasi','081200000008','2026-04-15 03:54:53','2026-04-15 03:54:53');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_pelanggaran`
--

LOCK TABLES `kategori_pelanggaran` WRITE;
/*!40000 ALTER TABLE `kategori_pelanggaran` DISABLE KEYS */;
INSERT INTO `kategori_pelanggaran` VALUES (1,'Kedisiplinan','Kategori pelanggaran terkait ketertiban dan disiplin',1),(2,'berat','sering membolos',1),(3,'Etika','Kategori pelanggaran terkait perilaku dan sopan santun di lingkungan sekolah',1),(4,'Administrasi','Kategori pelanggaran terkait dokumen dan kewajiban administrasi siswa',1);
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES (1,'XII RPL 4',1,1,4,3,1,'2026-04-05 20:26:15','2026-04-05 20:26:15'),(2,'XII RPL 5',1,1,5,3,1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(3,'XI RPL 2',2,1,2,4,1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(4,'X TKJ 1',3,2,1,5,1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(5,'XI AKL 1',2,3,1,6,1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(6,'XII RPL 6',1,1,6,3,1,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(7,'XI TKJ 2',2,2,2,5,1,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(8,'X DKV 1',3,4,1,7,1,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(9,'XI AN 1',2,5,1,8,1,'2026-04-15 03:54:53','2026-04-15 03:54:53');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keputusan_siswa`
--

LOCK TABLES `keputusan_siswa` WRITE;
/*!40000 ALTER TABLE `keputusan_siswa` DISABLE KEYS */;
INSERT INTO `keputusan_siswa` VALUES (1,1,1,'pemanggilan_ortu',5,'Siswa diputuskan untuk dilakukan pemanggilan orang tua.','final',2,1,'2026-04-02','2026-04-05 20:26:15','2026-04-05 20:26:15'),(2,3,3,'peringatan',10,'Siswa diberikan peringatan tertulis dan pemantauan atribut selama dua minggu.','approved',2,1,'2026-04-11','2026-04-15 03:47:15','2026-04-15 03:47:15'),(3,4,5,'pembinaan',15,'Siswa mengikuti program pembinaan sikap bersama guru BK dan wali kelas.','final',2,1,'2026-04-12','2026-04-15 03:47:15','2026-04-15 03:47:15'),(4,5,6,'lainnya',5,'Siswa diberi catatan administrasi dan diminta menyelesaikan berkas dalam waktu tiga hari.','draft',2,NULL,'2026-04-12','2026-04-15 03:47:15','2026-04-15 03:47:15'),(5,6,7,'skorsing',35,'Siswa dikenai skorsing terbatas dan wajib mengikuti rapat evaluasi bersama orang tua.','locked',2,1,'2026-04-13','2026-04-15 03:47:15','2026-04-15 03:47:15'),(6,7,11,'peringatan',10,'Siswa DKV diberikan peringatan atas ketidaklengkapan atribut sekolah.','approved',2,1,'2026-04-15','2026-04-15 03:54:53','2026-04-15 03:54:53'),(7,9,13,'pembinaan',15,'Siswa Animasi diwajibkan mengikuti pembinaan perilaku dan etika komunikasi.','final',2,1,'2026-04-15','2026-04-15 03:54:53','2026-04-15 03:54:53'),(8,11,15,'pemanggilan_ortu',15,'Siswa TKJ dipanggil bersama orang tua untuk evaluasi kedisiplinan laboratorium.','approved',2,1,'2026-04-15','2026-04-15 03:54:53','2026-04-15 03:54:53');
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
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kontak_wali`
--

LOCK TABLES `kontak_wali` WRITE;
/*!40000 ALTER TABLE `kontak_wali` DISABLE KEYS */;
INSERT INTO `kontak_wali` VALUES (1,1,'ayah','Rudi Hartono','Karyawan Swasta','081300000001','Jl. Melati No. 10, Jakarta',1,'2026-04-05 20:26:15','2026-04-05 20:26:15'),(2,1,'ibu','Dewi Lestari','Ibu Rumah Tangga','081300000002','Jl. Melati No. 10, Jakarta',0,'2026-04-05 20:26:15','2026-04-05 20:26:15'),(3,2,'ayah','Hartono','Penjahit','2305874985692','bebas',1,'2026-04-15 03:11:13','2026-04-15 03:11:13'),(4,2,'ibu','Anisa','Rumah Tangga','3298579824577','kosongkan',0,'2026-04-15 03:11:50','2026-04-15 03:11:50'),(5,3,'ayah','Agus Maulana','Teknisi','081300000003','Jl. Anggrek No. 12, Jakarta',1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(6,3,'ibu','Rina Maulana','Wiraswasta','081300000004','Jl. Anggrek No. 12, Jakarta',0,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(7,4,'ayah','Hasan Azzahra','Karyawan Swasta','081300000005','Jl. Kenanga No. 7, Jakarta',1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(8,4,'ibu','Nina Azzahra','Perawat','081300000006','Jl. Kenanga No. 7, Jakarta',0,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(9,5,'ayah','Teguh Nugroho','Pegawai BUMN','081300000007','Jl. Cempaka No. 21, Jakarta',1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(10,5,'ibu','Sari Nugroho','Wiraswasta','081300000008','Jl. Cempaka No. 21, Jakarta',0,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(11,6,'wali','Dewi Kurniasih','Wali Siswa','081300000009','Jl. Dahlia No. 9, Jakarta',1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(12,6,'ibu','Nila Lestari','Ibu Rumah Tangga','081300000010','Jl. Dahlia No. 9, Jakarta',0,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(13,7,'ayah','Bima Maharani','Desainer Grafis','081300000011','Jl. Studio Warna No. 4, Jakarta',1,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(14,7,'ibu','Rosa Maharani','Fotografer','081300000012','Jl. Studio Warna No. 4, Jakarta',0,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(15,8,'ayah','Ari Prakoso','Karyawan Swasta','081300000013','Jl. Studio Warna No. 8, Jakarta',1,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(16,8,'ibu','Siska Prakoso','Wiraswasta','081300000014','Jl. Studio Warna No. 8, Jakarta',0,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(17,9,'ayah','Rudi Ramadhan','Animator','081300000015','Jl. Animasi Raya No. 3, Jakarta',1,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(18,9,'ibu','Mila Ramadhan','Editor Video','081300000016','Jl. Animasi Raya No. 3, Jakarta',0,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(19,10,'ayah','Indra Permata','Ilustrator','081300000017','Jl. Animasi Raya No. 9, Jakarta',1,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(20,10,'ibu','Yuni Permata','Ibu Rumah Tangga','081300000018','Jl. Animasi Raya No. 9, Jakarta',0,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(21,11,'ayah','Tono Aditya','Teknisi Jaringan','081300000019','Jl. Router No. 10, Jakarta',1,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(22,11,'ibu','Lina Aditya','Admin Server','081300000020','Jl. Router No. 10, Jakarta',0,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(23,12,'ayah','Hari Puspita','Programmer','081300000021','Jl. Kode No. 11, Jakarta',1,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(24,12,'ibu','Mega Puspita','UI Designer','081300000022','Jl. Kode No. 11, Jakarta',0,'2026-04-15 03:54:53','2026-04-15 03:54:53');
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
) ENGINE=InnoDB AUTO_INCREMENT=95 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_aktivitas`
--

LOCK TABLES `log_aktivitas` WRITE;
/*!40000 ALTER TABLE `log_aktivitas` DISABLE KEYS */;
INSERT INTO `log_aktivitas` VALUES (1,1,1,'create_account','users','users',2,'Kepala sekolah membuat akun manajemen.','127.0.0.1','Seeder','2026-04-05 20:26:15'),(2,2,2,'create_account','users','users',3,'Manajemen membuat akun guru.','127.0.0.1','Seeder','2026-04-05 20:26:15'),(3,2,2,'create_account','users','users',4,'Manajemen membuat akun siswa.','127.0.0.1','Seeder','2026-04-05 20:26:15'),(4,3,3,'create','pelanggaran','pelanggaran',1,'Guru membuat data pelanggaran siswa.','127.0.0.1','Seeder','2026-04-05 20:26:15'),(5,2,2,'create','surat','surat',1,'Manajemen membuat surat panggilan orang tua.','127.0.0.1','Seeder','2026-04-05 20:26:15'),(6,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:54:37'),(7,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:55:20'),(8,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:55:20'),(9,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:56:33'),(10,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:56:47'),(11,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:56:47'),(12,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:56:47'),(13,4,NULL,'login','auth','users',4,'Anisa Putri login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:56:47'),(14,4,NULL,'login','auth','users',4,'Anisa Putri login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:56:48'),(15,4,NULL,'login','auth','users',4,'Anisa Putri login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:56:48'),(16,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:57:17'),(17,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:57:17'),(18,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:57:17'),(19,4,NULL,'login','auth','users',4,'Anisa Putri login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:57:17'),(20,4,NULL,'login','auth','users',4,'Anisa Putri login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:57:17'),(21,4,NULL,'login','auth','users',4,'Anisa Putri login ke sistem.','127.0.0.1','Native PHP App','2026-04-06 06:57:17'),(22,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 07:02:30'),(23,1,1,'print_surat','surat','surat',2,'Drs. Ahmad Wijaya mencetak surat 421.5/SMK-CN/IV/2026/002.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 07:03:56'),(24,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 07:06:56'),(25,2,2,'login','auth','users',2,'Siti Rahmawati, S.Pd login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 07:15:13'),(26,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 07:22:21'),(27,1,1,'print_surat','surat','surat',1,'Drs. Ahmad Wijaya mencetak surat 421.5/SMK-CN/IV/2026/001.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 07:23:16'),(28,1,1,'create_account','users','users',5,'Drs. Ahmad Wijaya membuat akun saddam.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 07:27:50'),(29,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 08:07:08'),(30,1,1,'create_pelanggaran','pelanggaran','pelanggaran',2,'Drs. Ahmad Wijaya membuat data pelanggaran baru.','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 08:08:17'),(31,1,1,'update_pelanggaran','pelanggaran','pelanggaran',2,'Drs. Ahmad Wijaya memperbarui data pelanggaran.','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 08:10:28'),(32,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 08:10:37'),(33,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 08:10:49'),(34,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 08:32:12'),(35,2,2,'login','auth','users',2,'Siti Rahmawati, S.Pd login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 08:32:24'),(36,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 13:15:36'),(37,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 13:16:33'),(38,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 13:47:40'),(39,2,2,'login','auth','users',2,'Siti Rahmawati, S.Pd login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 13:49:16'),(40,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 17:43:19'),(41,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 17:49:00'),(42,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 17:49:11'),(43,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 17:52:30'),(44,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 17:53:22'),(45,1,1,'create_surat','surat','surat',1,'Drs. Ahmad Wijaya membuat surat 421.5/SMK-CN/IV/2026/001.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-06 17:58:58'),(46,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-07 04:23:21'),(47,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-07 06:22:16'),(48,2,2,'login','auth','users',2,'Siti Rahmawati, S.Pd login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-07 06:22:36'),(49,2,2,'logout','auth','users',2,'Siti Rahmawati, S.Pd logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-07 06:27:38'),(50,3,3,'login','auth','users',3,'Budi Santoso, S.Pd login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-07 06:28:26'),(51,3,3,'logout','auth','users',3,'Budi Santoso, S.Pd logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-07 06:36:57'),(52,4,NULL,'login','auth','users',4,'Anisa Putri login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-07 06:37:14'),(53,4,NULL,'logout','auth','users',4,'Anisa Putri logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-07 06:38:22'),(54,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-12 20:13:49'),(55,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-13 14:44:07'),(56,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-13 15:39:00'),(57,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-13 16:28:21'),(58,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-14 13:52:40'),(59,1,1,'print_surat','surat','surat',1,'Drs. Ahmad Wijaya mencetak surat 421.5/SMK-CN/IV/2026/001.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-04-14 13:55:28'),(60,1,1,'print_surat','surat','surat',1,'Drs. Ahmad Wijaya mencetak surat 421.5/SMK-CN/IV/2026/001.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-14 17:05:34'),(61,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-14 18:25:47'),(62,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-14 20:02:52'),(63,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-14 21:07:20'),(64,2,2,'login','auth','users',2,'Siti Rahmawati, S.Pd login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-14 21:08:21'),(65,2,2,'create_account','users','users',6,'Siti Rahmawati, S.Pd membuat akun abel.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-14 21:12:24'),(66,2,2,'update_account','users','users',6,'Siti Rahmawati, S.Pd memperbarui akun abel.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-14 21:12:33'),(67,2,2,'create_account','users','users',7,'Siti Rahmawati, S.Pd membuat akun Andra.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-14 21:16:00'),(68,2,2,'logout','auth','users',2,'Siti Rahmawati, S.Pd logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-14 21:36:01'),(69,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-14 21:40:26'),(70,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-15 03:07:02'),(71,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-15 03:07:26'),(72,1,1,'create_account','users','users',8,'Drs. Ahmad Wijaya membuat akun Ariel.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-15 03:08:24'),(73,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-15 03:12:00'),(74,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-15 03:12:16'),(75,1,1,'logout','auth','users',1,'Drs. Ahmad Wijaya logout dari sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-15 03:17:45'),(76,1,1,'login','auth','users',1,'Drs. Ahmad Wijaya login ke sistem.','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36','2026-04-15 03:39:26'),(77,2,2,'create_account','users','users',9,'Manajemen menambahkan akun guru2 untuk kebutuhan data demo.','127.0.0.1','Seeder Extended','2026-04-10 06:45:00'),(78,2,2,'create_account','users','users',12,'Manajemen menambahkan akun siswa 24002.','127.0.0.1','Seeder Extended','2026-04-10 06:46:00'),(79,2,2,'create','guru','guru',4,'Manajemen menambahkan data guru Dian Pratama, S.Pd.','127.0.0.1','Seeder Extended','2026-04-10 06:47:00'),(80,2,2,'create','kelas','kelas',3,'Manajemen menambahkan kelas XI RPL 2.','127.0.0.1','Seeder Extended','2026-04-10 06:48:00'),(81,9,4,'create','pelanggaran','pelanggaran',3,'Guru BK mencatat pelanggaran atribut untuk Rizky Maulana.','127.0.0.1','Seeder Extended','2026-04-10 07:25:00'),(82,10,5,'create','pelanggaran','pelanggaran',5,'Wali kelas mencatat pelanggaran etika untuk Bella Azzahra.','127.0.0.1','Seeder Extended','2026-04-11 08:20:00'),(83,2,2,'create','keputusan_siswa','keputusan_siswa',5,'Manajemen membuat keputusan skorsing terbatas untuk Citra Lestari.','127.0.0.1','Seeder Extended','2026-04-13 08:30:00'),(84,2,2,'create','surat','surat',2,'Manajemen membuat surat peringatan untuk Rizky Maulana.','127.0.0.1','Seeder Extended','2026-04-11 11:00:00'),(85,2,2,'create','surat','surat',5,'Manajemen membuat surat pindah untuk Citra Lestari.','127.0.0.1','Seeder Extended','2026-04-14 09:15:00'),(86,9,4,'create','tindak_lanjut','tindak_lanjut',5,'Guru BK menambahkan tindak lanjut rapat orang tua untuk pelanggaran berat.','127.0.0.1','Seeder Extended','2026-04-13 09:05:00'),(87,2,2,'create_account','users','users',16,'Manajemen menambahkan akun guru untuk program DKV.','127.0.0.1','Seeder Program','2026-04-15 06:40:00'),(88,2,2,'create_account','users','users',17,'Manajemen menambahkan akun guru untuk program Animasi.','127.0.0.1','Seeder Program','2026-04-15 06:41:00'),(89,2,2,'create','kelas','kelas',8,'Manajemen menambahkan kelas X DKV 1.','127.0.0.1','Seeder Program','2026-04-15 06:50:00'),(90,2,2,'create','kelas','kelas',9,'Manajemen menambahkan kelas XI AN 1.','127.0.0.1','Seeder Program','2026-04-15 06:51:00'),(91,16,7,'create','pelanggaran','pelanggaran',11,'Wali kelas DKV mencatat pelanggaran atribut untuk Sinta Maharani.','127.0.0.1','Seeder Program','2026-04-15 07:20:00'),(92,17,8,'create','pelanggaran','pelanggaran',13,'Wali kelas Animasi mencatat pelanggaran etika untuk Naufal Ramadhan.','127.0.0.1','Seeder Program','2026-04-15 09:15:00'),(93,2,2,'create','keputusan_siswa','keputusan_siswa',8,'Manajemen membuat keputusan pemanggilan orang tua untuk Kevin Aditya.','127.0.0.1','Seeder Program','2026-04-15 12:30:00'),(94,2,2,'create','surat','surat',8,'Manajemen membuat surat panggilan orang tua untuk siswa TKJ.','127.0.0.1','Seeder Program','2026-04-15 12:45:00');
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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelanggaran`
--

LOCK TABLES `pelanggaran` WRITE;
/*!40000 ALTER TABLE `pelanggaran` DISABLE KEYS */;
INSERT INTO `pelanggaran` VALUES (1,1,1,3,'2026-04-01 07:15:00','Siswa datang terlambat 15 menit','approved','2026-04-05 20:26:15','2026-04-05 20:26:15'),(2,1,1,1,'2026-04-06 08:07:00','hampir membolos','final','2026-04-06 08:08:17','2026-04-06 08:10:28'),(3,3,2,4,'2026-04-10 07:20:00','Seragam tidak lengkap saat apel pagi.','approved','2026-04-15 03:47:15','2026-04-15 03:47:15'),(4,3,4,4,'2026-04-11 09:40:00','Meninggalkan kelas pada jam pelajaran berlangsung tanpa izin.','submitted','2026-04-15 03:47:15','2026-04-15 03:47:15'),(5,4,7,5,'2026-04-11 08:10:00','Mengucapkan kata tidak sopan saat ditegur guru piket.','final','2026-04-15 03:47:15','2026-04-15 03:47:15'),(6,5,8,6,'2026-04-12 10:00:00','Tidak menyerahkan surat izin setelah tiga hari ketidakhadiran.','approved','2026-04-15 03:47:15','2026-04-15 03:47:15'),(7,6,5,4,'2026-04-12 11:25:00','Kedapatan merokok di area parkir belakang sekolah.','locked','2026-04-15 03:47:15','2026-04-15 03:47:15'),(8,2,1,3,'2026-04-13 07:05:00','Datang terlambat karena kendaraan mogok di perjalanan.','approved','2026-04-15 03:47:15','2026-04-15 03:47:15'),(9,4,2,5,'2026-04-14 07:15:00','Tidak memakai badge identitas siswa saat pemeriksaan pagi.','draft','2026-04-15 03:47:15','2026-04-15 03:47:15'),(10,5,6,6,'2026-04-14 12:30:00','Membawa korek api di dalam tas dan telah diamankan petugas.','cancelled','2026-04-15 03:47:15','2026-04-15 03:47:15'),(11,7,2,7,'2026-04-15 07:18:00','Tidak membawa badge identitas saat briefing kelas DKV.','approved','2026-04-15 03:54:53','2026-04-15 03:54:53'),(12,8,1,7,'2026-04-15 07:25:00','Datang terlambat setelah jam apel dimulai.','submitted','2026-04-15 03:54:53','2026-04-15 03:54:53'),(13,9,7,8,'2026-04-15 09:10:00','Berbicara tidak sopan saat sesi review animasi.','final','2026-04-15 03:54:53','2026-04-15 03:54:53'),(14,10,8,8,'2026-04-15 10:45:00','Belum menyerahkan surat izin ketidakhadiran ke wali kelas.','approved','2026-04-15 03:54:53','2026-04-15 03:54:53'),(15,11,3,5,'2026-04-15 11:20:00','Keluar laboratorium jaringan tanpa izin saat praktikum.','approved','2026-04-15 03:54:53','2026-04-15 03:54:53'),(16,12,4,3,'2026-04-15 12:05:00','Tidak hadir di sesi praktik proyek tanpa konfirmasi.','draft','2026-04-15 03:54:53','2026-04-15 03:54:53');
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
INSERT INTO `profil_sekolah` VALUES (1,'SMK Contoh sjsk','Jl. Pendidikan No. 1','Jakarta','0215550001','info@smkcontoh.sch.id','2026-04-05 20:26:15','2026-04-07 04:41:57'),(2,'SMK Contoh SJSK - Kampus Selatan','Jl. Pendidikan No. 2, Jakarta Selatan','Jakarta','0215550002','selatan@smkcontoh.sch.id','2026-04-15 03:47:15','2026-04-15 03:47:15'),(3,'SMK Contoh SJSK - Teaching Factory','Jl. Industri Edukasi No. 5, Jakarta Timur','Jakarta','0215550003','tefa@smkcontoh.sch.id','2026-04-15 03:47:15','2026-04-15 03:47:15');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_keahlian`
--

LOCK TABLES `program_keahlian` WRITE;
/*!40000 ALTER TABLE `program_keahlian` DISABLE KEYS */;
INSERT INTO `program_keahlian` VALUES (1,'RPL','Rekayasa Perangkat Lunak'),(2,'TKJ','Teknik Komputer dan Jaringan'),(3,'AKL','Akuntansi dan Keuangan Lembaga'),(4,'DKV','Desain Komunikasi Visual'),(5,'AN','Animasi');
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `siswa`
--

LOCK TABLES `siswa` WRITE;
/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
INSERT INTO `siswa` VALUES (1,4,'24001','Anisa Putri','P','Jl. Melati No. 10, Jakarta','aktif',1,1,'2026-04-05 20:26:15','2026-04-05 20:26:15'),(2,8,'9234','Ariel Hartono','P','Kosongkan','aktif',1,1,'2026-04-15 03:09:35','2026-04-15 03:09:35'),(3,12,'24002','Rizky Maulana','L','Jl. Anggrek No. 12, Jakarta','aktif',3,2,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(4,13,'24003','Bella Azzahra','P','Jl. Kenanga No. 7, Jakarta','aktif',4,3,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(5,14,'24004','Fajar Nugroho','L','Jl. Cempaka No. 21, Jakarta','aktif',5,2,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(6,15,'24005','Citra Lestari','P','Jl. Dahlia No. 9, Jakarta','pindah',2,1,'2026-04-15 03:47:15','2026-04-15 03:47:15'),(7,18,'24006','Sinta Maharani','P','Jl. Studio Warna No. 4, Jakarta','aktif',8,3,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(8,19,'24007','Dimas Prakoso','L','Jl. Studio Warna No. 8, Jakarta','aktif',8,3,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(9,20,'24008','Naufal Ramadhan','L','Jl. Animasi Raya No. 3, Jakarta','aktif',9,2,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(10,21,'24009','Salsa Permata','P','Jl. Animasi Raya No. 9, Jakarta','aktif',9,2,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(11,22,'24010','Kevin Aditya','L','Jl. Router No. 10, Jakarta','aktif',7,2,'2026-04-15 03:54:53','2026-04-15 03:54:53'),(12,23,'24011','Ghea Puspita','P','Jl. Kode No. 11, Jakarta','aktif',6,1,'2026-04-15 03:54:53','2026-04-15 03:54:53');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surat`
--

LOCK TABLES `surat` WRITE;
/*!40000 ALTER TABLE `surat` DISABLE KEYS */;
INSERT INTO `surat` VALUES (1,1,'panggilan_ortu','421.5/SMK-CN/IV/2026/001','2026-04-08',1,1,1,'draft','2026-04-06 17:58:58','2026-04-06 17:58:58'),(2,3,'peringatan','421.5/SMK-SJSK/IV/2026/002','2026-04-11',1,1,2,'approved','2026-04-15 03:47:15','2026-04-15 03:47:15'),(3,4,'peringatan','421.5/SMK-SJSK/IV/2026/003','2026-04-12',1,1,2,'printed','2026-04-15 03:47:15','2026-04-15 03:47:15'),(4,6,'panggilan_ortu','421.5/SMK-SJSK/IV/2026/004','2026-04-13',1,1,2,'final','2026-04-15 03:47:15','2026-04-15 03:47:15'),(5,6,'pindah','421.5/SMK-SJSK-KS/IV/2026/001','2026-04-14',1,2,2,'printed','2026-04-15 03:47:15','2026-04-15 03:47:15'),(6,7,'peringatan','421.5/SMK-SJSK/IV/2026/007','2026-04-15',1,1,2,'approved','2026-04-15 03:54:53','2026-04-15 03:54:53'),(7,9,'peringatan','421.5/SMK-SJSK/IV/2026/008','2026-04-15',1,1,2,'final','2026-04-15 03:54:53','2026-04-15 03:54:53'),(8,11,'panggilan_ortu','421.5/SMK-SJSK/IV/2026/009','2026-04-15',1,1,2,'approved','2026-04-15 03:54:53','2026-04-15 03:54:53');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surat_panggilan_ortu`
--

LOCK TABLES `surat_panggilan_ortu` WRITE;
/*!40000 ALTER TABLE `surat_panggilan_ortu` DISABLE KEYS */;
INSERT INTO `surat_panggilan_ortu` VALUES (1,1,2,1,'2026-04-05','17:59:00','SMK TEI','Bolos','Pembolos ulung, DO aja langsung'),(2,4,7,5,'2026-04-15','09:30:00','Ruang BK','Pembahasan pelanggaran berat dan rencana pembinaan siswa.','Orang tua diminta membawa buku identitas siswa dan hadir tepat waktu.'),(3,8,15,8,'2026-04-17','10:00:00','Ruang Laboratorium Jaringan','Evaluasi kedisiplinan siswa TKJ saat praktikum.','Orang tua diminta hadir bersama siswa dan membawa buku penghubung.');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `surat_peringatan`
--

LOCK TABLES `surat_peringatan` WRITE;
/*!40000 ALTER TABLE `surat_peringatan` DISABLE KEYS */;
INSERT INTO `surat_peringatan` VALUES (1,2,2,'SP1',10,'Peringatan tertulis atas pelanggaran atribut dan disiplin pagi.','Pemantauan kepatuhan atribut selama dua minggu.'),(2,3,3,'SP1',15,'Pembinaan sikap dan komunikasi setelah pelanggaran etika terhadap guru.','Siswa mengikuti konseling rutin bersama guru BK dan wali kelas.'),(3,6,6,'SP1',10,'Peringatan tertulis untuk siswa DKV terkait kelengkapan atribut sekolah.','Pemantauan atribut harian oleh wali kelas selama dua minggu.'),(4,7,7,'SP1',15,'Peringatan dan pembinaan perilaku untuk siswa program Animasi.','Pendampingan perilaku bersama guru BK dan wali kelas.');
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
INSERT INTO `surat_pindah` VALUES (1,5,'SMK Negeri 5 Jakarta','Mengikuti perpindahan domisili orang tua.','2026-04-20','Berkas administrasi siswa telah dinyatakan lengkap oleh tata usaha.');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tahun_ajaran`
--

LOCK TABLES `tahun_ajaran` WRITE;
/*!40000 ALTER TABLE `tahun_ajaran` DISABLE KEYS */;
INSERT INTO `tahun_ajaran` VALUES (1,'2025/2026','2025-07-14','2026-06-30',1),(2,'2024/2025','2024-07-15','2025-06-30',0),(3,'2026/2027','2026-07-13','2027-06-30',0);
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tindak_lanjut`
--

LOCK TABLES `tindak_lanjut` WRITE;
/*!40000 ALTER TABLE `tindak_lanjut` DISABLE KEYS */;
INSERT INTO `tindak_lanjut` VALUES (1,2,1,'siswa','draft',NULL,'Pembolos ulung','2026-04-08 17:55:00','2026-04-06 17:55:53','2026-04-06 17:55:53'),(2,3,4,'siswa','proses',NULL,'Siswa diminta melengkapi atribut dan melapor ke wali kelas sebelum pulang.','2026-04-10 10:30:00','2026-04-15 03:47:15','2026-04-15 03:47:15'),(3,5,5,'orang_tua','selesai',NULL,'Orang tua hadir dan menyetujui pembinaan komunikasi selama dua minggu.','2026-04-11 14:00:00','2026-04-15 03:47:15','2026-04-15 03:47:15'),(4,6,6,'siswa','dibatalkan',NULL,'Tindak lanjut dibatalkan setelah surat izin lengkap diterima oleh tata usaha.','2026-04-12 15:00:00','2026-04-15 03:47:15','2026-04-15 03:47:15'),(5,7,4,'orang_tua','proses',NULL,'Orang tua diminta hadir untuk rapat pembinaan dan evaluasi pelanggaran berat.','2026-04-13 09:00:00','2026-04-15 03:47:15','2026-04-15 03:47:15'),(6,11,7,'siswa','selesai',NULL,'Siswa telah melengkapi badge identitas dan membuat catatan refleksi singkat.','2026-04-15 13:00:00','2026-04-15 03:54:53','2026-04-15 03:54:53'),(7,13,8,'orang_tua','proses',NULL,'Orang tua dijadwalkan hadir untuk sesi pembinaan perilaku siswa.','2026-04-15 14:00:00','2026-04-15 03:54:53','2026-04-15 03:54:53'),(8,15,5,'siswa','proses',NULL,'Siswa diminta mengikuti pembinaan ketertiban laboratorium selama satu minggu.','2026-04-15 15:00:00','2026-04-15 03:54:53','2026-04-15 03:54:53');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tingkat`
--

LOCK TABLES `tingkat` WRITE;
/*!40000 ALTER TABLE `tingkat` DISABLE KEYS */;
INSERT INTO `tingkat` VALUES (3,'X'),(2,'XI'),(1,'XII');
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
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'kepsek','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Drs. Ahmad Wijaya',1,NULL,'2026-04-05 20:26:15','2026-04-15 03:55:01'),(2,2,'manajemen','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Siti Rahmawati, S.Pd',1,1,'2026-04-05 20:26:15','2026-04-15 03:55:01'),(3,3,'guru1','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Budi Santoso, S.Pd',1,2,'2026-04-05 20:26:15','2026-04-15 03:55:01'),(4,4,'24001','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Anisa Putri',1,2,'2026-04-05 20:26:15','2026-04-15 03:55:01'),(5,3,'saddam','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Antarticak',1,1,'2026-04-06 07:27:50','2026-04-15 03:55:01'),(6,3,'abel','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','abel',0,2,'2026-04-14 21:12:24','2026-04-15 03:55:01'),(7,3,'Andra','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Andra',0,2,'2026-04-14 21:16:00','2026-04-15 03:55:01'),(8,4,'Ariel','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Ariel Hartono',1,1,'2026-04-15 03:08:24','2026-04-15 03:55:01'),(9,3,'guru2','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Dian Pratama, S.Pd',1,2,'2026-04-15 03:47:15','2026-04-15 03:55:01'),(10,3,'guru3','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Rahmat Hidayat, S.Kom',1,2,'2026-04-15 03:47:15','2026-04-15 03:55:01'),(11,3,'guru4','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Laila Nuraini, S.Pd',1,2,'2026-04-15 03:47:15','2026-04-15 03:55:01'),(12,4,'24002','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Rizky Maulana',1,2,'2026-04-15 03:47:15','2026-04-15 03:55:01'),(13,4,'24003','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Bella Azzahra',1,2,'2026-04-15 03:47:15','2026-04-15 03:55:01'),(14,4,'24004','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Fajar Nugroho',1,2,'2026-04-15 03:47:15','2026-04-15 03:55:01'),(15,4,'24005','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Citra Lestari',1,2,'2026-04-15 03:47:15','2026-04-15 03:55:01'),(16,3,'guru5','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Maya Salsabila, S.Ds',1,2,'2026-04-15 03:54:53','2026-04-15 03:55:01'),(17,3,'guru6','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Feri Kurniawan, S.Sn',1,2,'2026-04-15 03:54:53','2026-04-15 03:55:01'),(18,4,'24006','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Sinta Maharani',1,2,'2026-04-15 03:54:53','2026-04-15 03:55:01'),(19,4,'24007','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Dimas Prakoso',1,2,'2026-04-15 03:54:53','2026-04-15 03:55:01'),(20,4,'24008','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Naufal Ramadhan',1,2,'2026-04-15 03:54:53','2026-04-15 03:55:01'),(21,4,'24009','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Salsa Permata',1,2,'2026-04-15 03:54:53','2026-04-15 03:55:01'),(22,4,'24010','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Kevin Aditya',1,2,'2026-04-15 03:54:53','2026-04-15 03:55:01'),(23,4,'24011','$2y$10$EozRpa2QMYPFlZBOQ0ZA.OYblmuZ2wGSLpMhtxiirllPi7lDZBesW','Ghea Puspita',1,2,'2026-04-15 03:54:53','2026-04-15 03:55:01');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-15  3:55:06
