SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_elektronika_lab` (Sanitized Demo Version)
--

CREATE TABLE `activity_logs` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `created_at`) VALUES
(1, 1, 'LOGIN', 'User melakukan login ke sistem.', '127.0.0.1', '2026-01-15 08:00:00');

CREATE TABLE `bank_soal` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `bab_pertemuan` int(2) NOT NULL,
  `mata_kuliah` varchar(50) DEFAULT NULL,
  `pertanyaan` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `opsi_a` text NOT NULL,
  `gambar_a` varchar(255) DEFAULT NULL,
  `opsi_b` text NOT NULL,
  `gambar_b` varchar(255) DEFAULT NULL,
  `opsi_c` text NOT NULL,
  `gambar_c` varchar(255) DEFAULT NULL,
  `opsi_d` text NOT NULL,
  `gambar_d` varchar(255) DEFAULT NULL,
  `kunci_jawaban` enum('A','B','C','D') NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `bank_soal` (`id`, `bab_pertemuan`, `mata_kuliah`, `pertanyaan`, `gambar`, `opsi_a`, `gambar_a`, `opsi_b`, `gambar_b`, `opsi_c`, `gambar_c`, `opsi_d`, `gambar_d`, `kunci_jawaban`, `created_at`, `updated_at`) VALUES
(1, 1, 'Elektronika 1', 'Satuan internasional untuk besaran resistansi listrik pada resistor adalah...', NULL, 'Volt', NULL, 'Ohm', NULL, 'Ampere', NULL, 'Watt', NULL, 'B', '2026-01-20 08:00:00', '2026-01-20 08:00:00'),
(2, 1, 'Elektronika 1', 'Komponen elektronika pasif yang berfungsi menyimpan muatan listrik sementara adalah...', NULL, 'Resistor', NULL, 'Induktor', NULL, 'Kapasitor', NULL, 'Dioda', NULL, 'C', '2026-01-20 08:00:00', '2026-01-20 08:00:00'),
(3, 1, 'Elektronika 2', 'IC Operational Amplifier (Op-Amp) standar yang umum digunakan pada praktikum dasar adalah...', NULL, 'LM741', NULL, 'LM7805', NULL, 'NE555', NULL, 'ADC0804', NULL, 'A', '2026-01-20 08:00:00', '2026-01-20 08:00:00');

CREATE TABLE `master_kelompok` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kelompok` varchar(50) NOT NULL,
  `keterangan` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_kelompok` (`id`, `nama_kelompok`, `keterangan`) VALUES
(1, 'Kelompok A (Rabu Sesi 1)', 'Praktikum Sesi Pagi'),
(2, 'Kelompok B (Rabu Sesi 2)', 'Praktikum Sesi Siang'),
(3, 'Kelompok C (Kamis Sesi 1)', 'Praktikum Elektronika 2');

CREATE TABLE `master_pertemuan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pertemuan` varchar(100) NOT NULL,
  `urutan` int(11) DEFAULT 0,
  `is_graded` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_pertemuan` (`id`, `nama_pertemuan`, `urutan`, `is_graded`, `created_at`, `updated_at`) VALUES
(1, 'Persiapan Lab', 1, 0, '2026-01-15 16:27:37', '2026-01-15 16:27:37'),
(2, 'Kuliah Umum', 2, 0, '2026-01-15 16:27:37', '2026-01-15 16:27:37'),
(3, 'Pengenalan Komponen', 3, 0, '2026-01-15 16:27:37', '2026-01-15 16:27:37'),
(4, 'Pengenalan Aplikasi', 4, 0, '2026-01-15 16:27:37', '2026-01-15 16:27:37'),
(5, 'Pertemuan 1', 5, 1, '2026-01-15 16:27:37', '2026-01-15 16:27:37'),
(6, 'Pertemuan 2', 6, 1, '2026-01-15 16:27:37', '2026-01-15 16:27:37'),
(7, 'Pertemuan 3', 7, 1, '2026-01-15 16:27:37', '2026-01-15 16:27:37'),
(8, 'Pertemuan 4', 8, 1, '2026-01-15 16:27:37', '2026-01-15 16:27:37'),
(9, 'Pertemuan 5', 9, 1, '2026-01-15 16:27:37', '2026-01-15 16:27:37'),
(10, 'Pertemuan 6', 10, 1, '2026-01-15 16:27:37', '2026-01-15 16:27:37'),
(11, 'Pertemuan 7', 11, 1, '2026-01-15 16:27:37', '2026-01-15 16:27:37'),
(12, 'Pertemuan 8', 12, 1, '2026-01-15 16:27:37', '2026-01-15 16:27:37');

CREATE TABLE `pengaturan` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_setting` varchar(50) NOT NULL,
  `nilai` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pengaturan` (`id`, `nama_setting`, `nilai`) VALUES
(1, 'rfid_activation', '0');

CREATE TABLE `sesi_praktikum` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `pertemuan_ke` int(2) NOT NULL,
  `mata_kuliah` varchar(50) DEFAULT NULL,
  `waktu_pengerjaan` int(3) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pertemuan_ke` (`pertemuan_ke`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `sesi_praktikum` (`id`, `pertemuan_ke`, `mata_kuliah`, `waktu_pengerjaan`, `is_active`, `tanggal_mulai`) VALUES
(1, 1, 'Elektronika 1', 10, 1, '2026-01-20'),
(2, 2, 'Elektronika 1', 10, 0, NULL),
(3, 3, 'Elektronika 2', 10, 0, NULL),
(4, 4, 'Elektronika 1', 10, 0, NULL),
(5, 5, 'Elektronika 1', 10, 0, NULL),
(6, 6, 'Elektronika 1', 10, 0, NULL),
(7, 7, 'Elektronika 1', 10, 0, NULL),
(8, 8, 'Elektronika 1', 10, 0, NULL);

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `role` enum('admin','asisten','mahasiswa') NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mata_kuliah` varchar(50) DEFAULT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `kelompok_id` int(11) DEFAULT NULL,
  `rfid_uid` varchar(50) DEFAULT NULL,
  `status_akun` enum('pending','aktif','nonaktif') NOT NULL,
  `nilai_uts` float DEFAULT 0,
  `nilai_uas` float DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `nim` (`nim`),
  UNIQUE KEY `rfid_uid` (`rfid_uid`),
  UNIQUE KEY `email` (`email`),
  KEY `kelompok_id` (`kelompok_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Default Password untuk semua akun demo di bawah: password
INSERT INTO `users` (`id`, `role`, `username`, `password`, `nama_lengkap`, `email`, `mata_kuliah`, `nim`, `kelompok_id`, `rfid_uid`, `status_akun`, `nilai_uts`, `nilai_uas`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Admin Lab', 'admin@example.com', NULL, NULL, NULL, NULL, 'aktif', 0, 0, '2026-01-15 08:00:00', '2026-01-15 08:00:00'),
(2, 'asisten', 'asisten', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Asisten Laboratorium', 'asisten@example.com', NULL, NULL, NULL, NULL, 'aktif', 0, 0, '2026-01-15 08:00:00', '2026-01-15 08:00:00'),
(3, 'mahasiswa', NULL, NULL, 'Mahasiswa Demo 1', 'mhs1@example.com', 'Elektronika 1', '10225001', 1, NULL, 'aktif', 85, 88, '2026-01-15 08:00:00', '2026-01-15 08:00:00'),
(4, 'mahasiswa', NULL, NULL, 'Mahasiswa Demo 2', 'mhs2@example.com', 'Elektronika 2', '10825001', 3, NULL, 'aktif', 80, 84, '2026-01-15 08:00:00', '2026-01-15 08:00:00');

CREATE TABLE `nilai_mingguan` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) UNSIGNED NOT NULL,
  `pertemuan_ke` int(2) NOT NULL,
  `nilai_pretest` float NOT NULL DEFAULT 0,
  `nilai_pendahuluan` float NOT NULL DEFAULT 0,
  `hadir` tinyint(1) NOT NULL DEFAULT 0,
  `waktu_submit` datetime DEFAULT NULL,
  `percobaan` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `fk_user_id` (`user_id`),
  CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `nilai_mingguan` (`id`, `user_id`, `pertemuan_ke`, `nilai_pretest`, `nilai_pendahuluan`, `hadir`, `waktu_submit`, `percobaan`) VALUES
(1, 3, 5, 90, 85, 1, '2026-01-20 08:15:00', 1);

COMMIT;