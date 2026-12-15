-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for webdailyjournal
CREATE DATABASE IF NOT EXISTS `webdailyjournal` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `webdailyjournal`;

-- Dumping structure for table webdailyjournal.article
CREATE TABLE IF NOT EXISTS `article` (
  `id` int NOT NULL AUTO_INCREMENT,
  `judul` text NOT NULL,
  `isi` text NOT NULL,
  `gambar` text NOT NULL,
  `tanggal` datetime NOT NULL,
  `username` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table webdailyjournal.article: ~4 rows (approximately)
INSERT INTO `article` (`id`, `judul`, `isi`, `gambar`, `tanggal`, `username`) VALUES
	(1, 'Perpustakaan Kampus', 'Hari ini saya mempelajari cara menghubungkan halaman web berbasis Bootstrap 5 dengan database MySQL menggunakan Laragon. Prosesnya dimulai dari membuat database webdailyjournal, menyusun tabel artikel, hingga menampilkan datanya secara dinamis ke halaman depan menggunakan PHP. Dengan memahami alur koneksi dan query SELECT, pengelolaan konten website menjadi jauh lebih praktis dibandingkan menulis HTML secara manual satu per satu.', 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=500&q=80', '2026-12-01 08:30:00', 'admin'),
	(2, 'Ruang Kelas', 'Pada pertemuan mata kuliah Basis Data minggu ini, pembahasan difokuskan pada normalisasi tabel dan penggunaan Primary Key serta Auto Increment. Struktur tabel yang rapi sangat penting agar data tidak berulang dan mudah dipanggil kembali saat membangun sistem informasi. Latihan langsung membuat struktur tabel di phpMyAdmin membantu memperjelas bagaimana tipe data seperti VARCHAR, TEXT, dan DATETIME bekerja di balik layar.', 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=500&q=80', '2026-12-02 10:15:00', 'admin'),
	(3, 'Kelompok Belajar', 'Di sela-sela jadwal perkuliahan Teknik Informatika yang cukup padat, minggu ini kami menyempatkan waktu untuk latihan rutin menjelang acara panggung kampus. Mulai dari menyelaraskan tempo drum dengan gitar hingga mengatur soundcheck di panggung terbuka, kerja sama tim menjadi kunci utama agar penampilan berjalan lancar. Momen tampil di hadapan ribuan penonton menjadi pengalaman berkesan yang menyegarkan pikiran dari rutinitas tugas koding.\n', 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=500&q=80', '2026-12-03 14:00:00', 'admin'),
	(4, 'Laboratorium Komputer', 'Memasuki akhir semester, berbagai tugas proyek dari mata kuliah Rekayasa Perangkat Lunak, Sistem Operasi, dan Pemrograman Berbasis Web mulai berdatangan bersamaan. Membuat jadwal harian yang terstruktur membantu membagi prioritas antara waktu kuliah di kelas, pengerjaan kode program, dan istirahat. Dengan mencicil pengerjaan modul setiap hari, setiap fitur website dapat diuji coba secara bertahap tanpa terburu-buru menjelang tenggat waktu.\n', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=500&q=80', '2026-12-04 09:00:00', 'admin');

-- Dumping structure for table webdailyjournal.gallery
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` int NOT NULL AUTO_INCREMENT,
  `gambar` text NOT NULL,
  `tanggal` datetime NOT NULL,
  `username` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table webdailyjournal.gallery: ~0 rows (approximately)

-- Dumping structure for table webdailyjournal.orang
CREATE TABLE IF NOT EXISTS `orang` (
  `username` varchar(50) NOT NULL,
  `password` text NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table webdailyjournal.orang: ~0 rows (approximately)
INSERT INTO `orang` (`username`, `password`) VALUES
	('admin', '202cb962ac59075b964b07152d234b70');

-- Dumping structure for table webdailyjournal.user
CREATE TABLE IF NOT EXISTS `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` text NOT NULL,
  `foto` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table webdailyjournal.user: ~0 rows (approximately)
INSERT INTO `user` (`id`, `username`, `password`, `foto`) VALUES
	(1, 'admin', 'e10adc3949ba59abbe56e057f20f883e', '');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
