-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               5.7.33 - MySQL Community Server (GPL)
-- Server OS:                    Win64
-- HeidiSQL Version:             12.10.0.7000
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_hrd
CREATE DATABASE IF NOT EXISTS `db_hrd` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `db_hrd`;

-- Dumping structure for table db_hrd.tb_karyawan
CREATE TABLE IF NOT EXISTS `tb_karyawan` (
  `id_karyawan` int(11) NOT NULL AUTO_INCREMENT,
  `nik` char(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `nama_karyawan` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `kode_departemen` char(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kota` mediumint(3) NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telp` char(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `status_kerja` tinyint(1) NOT NULL,
  PRIMARY KEY (`id_karyawan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_hrd.tb_karyawan: ~0 rows (approximately)

-- Dumping structure for table db_hrd.tb_departemen
CREATE TABLE IF NOT EXISTS `tb_departemen` (
  `kode_departemen` char(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_departemen` char(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`kode_departemen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_hrd.tb_departemen: ~9 rows (approximately)
INSERT INTO `tb_departemen` (`kode_departemen`, `nama_departemen`) VALUES
	('ARS', 'Arsitek'),
	('BD', 'Bisnis Digital'),
	('DI', 'Desain Interior'),
	('DKV', 'Desain Komunikasi Visual'),
	('DM', 'Desain Mode'),
	('MBD', 'Magister Bisnis Digital'),
	('MDS', 'Magister Desain'),
	('MR', 'Manajemen Ritel'),
	('STI', 'Sistem dan Teknologi Informasi');

-- Dumping structure for table db_hrd.tb_kota
CREATE TABLE IF NOT EXISTS `tb_kota` (
  `id_id_kota` smallint(3) NOT NULL AUTO_INCREMENT,
  `nama_id_kota` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_id_kota`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_hrd.tb_kota: ~6 rows (approximately)
INSERT INTO `tb_kota` (`id_id_kota`, `nama_id_kota`) VALUES
	(1, 'Bali'),
	(2, 'Nusa Tenggara Timur'),
	(3, 'Nusa Tenggara Barat'),
	(4, 'Jawa Timur'),
	(5, 'Jawa Tengah'),
	(6, 'Jawa Barat');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
