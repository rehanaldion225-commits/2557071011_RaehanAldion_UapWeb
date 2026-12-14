CREATE DATABASE IF NOT EXISTS `db_uap_simlab` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_uap_simlab`;

CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`nama`, `email`, `password`) VALUES
('Asisten Lab', 'asisten@unila.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

CREATE TABLE `peminjaman` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `kode_alat` VARCHAR(20) NOT NULL,
  `nama_alat` VARCHAR(100) NOT NULL,
  `kategori` VARCHAR(50) NOT NULL,
  `jumlah` INT(11) NOT NULL,
  `kondisi` VARCHAR(30) NOT NULL,
  `perlengkapan` VARCHAR(150) NOT NULL,
  `tanggal_pinjam` DATE NOT NULL,
  `jam_pinjam` TIME NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `peminjaman` (`kode_alat`, `nama_alat`, `kategori`, `jumlah`, `kondisi`, `perlengkapan`, `tanggal_pinjam`, `jam_pinjam`) VALUES
('LAB-PRJ-01', 'Proyektor Epson EB-X500', 'Multimedia', 2, 'Baik', 'Kabel Power, Tas/Case, Manual Book', '2026-12-14', '08:30:00'),
('LAB-RTR-02', 'Router MikroTik RB941-2nD', 'Jaringan', 5, 'Baik', 'Kabel Power, Manual Book', '2026-12-14', '10:00:00'),
('LAB-MLT-04', 'Digital Multimeter Sanwa CD800a', 'Elektronika', 3, 'Perlu Kalibrasi', 'Tas/Case, Manual Book', '2026-12-14', '13:15:00');
