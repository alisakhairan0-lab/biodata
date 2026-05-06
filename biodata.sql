-- ============================================
-- DATABASE: biodata
-- ============================================

CREATE DATABASE IF NOT EXISTS `biodata` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `biodata`;

-- ============================================
-- Tabel: users
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Password default: 'admin123' (hashed)
INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `role`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin'),
('user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'User Satu', 'user');

-- ============================================
-- Tabel: biodata
-- ============================================
CREATE TABLE IF NOT EXISTS `biodata` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `no_telepon` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Data contoh
INSERT INTO `biodata` (`nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_telepon`, `email`, `pekerjaan`) VALUES
('Budi Santoso', 'Laki-laki', 'Jakarta', '1995-03-15', 'Jl. Sudirman No. 10, Jakarta Pusat', '081234567890', 'budi@email.com', 'Programmer'),
('Sari Dewi', 'Perempuan', 'Bandung', '1998-07-22', 'Jl. Dago No. 45, Bandung', '082345678901', 'sari@email.com', 'Desainer'),
('Ahmad Fauzi', 'Laki-laki', 'Surabaya', '1993-11-08', 'Jl. Pemuda No. 88, Surabaya', '083456789012', 'ahmad@email.com', 'Wirausaha');
