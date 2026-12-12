-- Database setup for APK Lapor Kebersihan
-- Compatible with MySQL 8.0 / MariaDB 10+

CREATE DATABASE IF NOT EXISTS `apklaporkebersihanmariescha`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `apklaporkebersihanmariescha`;

SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `kategori` (
  `idkategori` int NOT NULL AUTO_INCREMENT,
  `namakategori` varchar(50) NOT NULL,
  `deskripsi` varchar(150) NOT NULL,
  PRIMARY KEY (`idkategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `lokasi` (
  `idlokasi` int NOT NULL AUTO_INCREMENT,
  `namalokasi` varchar(50) NOT NULL,
  `deskripsi` varchar(150) NOT NULL,
  `alamatlengkap` text NOT NULL,
  PRIMARY KEY (`idlokasi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pelapor` (
  `idpelapor` int NOT NULL AUTO_INCREMENT,
  `namapelapor` varchar(100) NOT NULL,
  `kelas` varchar(15) NOT NULL,
  `foto` varchar(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`idpelapor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `user` (
  `iduser` int NOT NULL AUTO_INCREMENT,
  `namauser` varchar(30) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `nohp` varchar(15) NOT NULL,
  `alamat` varchar(150) NOT NULL,
  `role` enum('pelapor','user','admin','petugas') NOT NULL DEFAULT 'pelapor',
  `foto` varchar(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`iduser`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pelaporan` (
  `idpelaporan` int NOT NULL AUTO_INCREMENT,
  `idpelapor` int NOT NULL,
  `idkategori` int DEFAULT NULL,
  `idlokasi` int DEFAULT NULL,
  `iduser` int DEFAULT NULL,
  `deskripsilengkap` varchar(255) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `foto` varchar(50) NOT NULL DEFAULT '',
  `kategori` varchar(255) DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `tanggapan` text,
  `tanggal` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idpelaporan`),
  KEY `idx_pelaporan_pelapor` (`idpelapor`),
  KEY `idx_pelaporan_kategori` (`idkategori`),
  KEY `idx_pelaporan_lokasi` (`idlokasi`),
  KEY `idx_pelaporan_user` (`iduser`),
  CONSTRAINT `fk_pelaporan_pelapor`
    FOREIGN KEY (`idpelapor`) REFERENCES `pelapor` (`idpelapor`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Keep existing installations compatible with the complete schema.
SET @sql := (SELECT IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA='apklaporkebersihanmariescha' AND TABLE_NAME='pelapor' AND COLUMN_NAME='foto')=0,
  'ALTER TABLE pelapor ADD COLUMN foto varchar(50) NOT NULL DEFAULT ''''',
  'SELECT 1'
));
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

ALTER TABLE pelapor MODIFY COLUMN namapelapor varchar(100) NOT NULL;
ALTER TABLE pelapor MODIFY COLUMN kelas varchar(15) NOT NULL;

INSERT INTO kategori (idkategori, namakategori, deskripsi) VALUES
  (1, 'Sampah Berserakan', 'Baunya menyebar dan mengganggu kegiatan belajar'),
  (2, 'Genangan Air Hujan', 'Saluran selokan mampet sehingga air menggenang'),
  (3, 'Toilet Kotor', 'Kloset tersumbat dan menimbulkan bau tidak sedap')
ON DUPLICATE KEY UPDATE namakategori=VALUES(namakategori), deskripsi=VALUES(deskripsi);

INSERT INTO lokasi (idlokasi, namalokasi, deskripsi, alamatlengkap) VALUES
  (1, 'Toilet Sekolah', 'Toilet siswa', '-'),
  (2, 'Selokan Depan Kelas', 'Selokan dekat depan kelas', '-'),
  (3, 'Halaman Sekolah', 'Area halaman sekolah', '-')
ON DUPLICATE KEY UPDATE namalokasi=VALUES(namalokasi), deskripsi=VALUES(deskripsi), alamatlengkap=VALUES(alamatlengkap);

INSERT INTO user (iduser, namauser, username, password, nohp, alamat, role, foto) VALUES
  (1, 'Mariescha', 'memer', '123', '085177587751', 'Kebun Tengah', 'admin', 'memer.png'),
  (2, 'Petugas Kebersihan', 'petugas', '123', '081234567890', 'Sekolah', 'petugas', '')
ON DUPLICATE KEY UPDATE namauser=VALUES(namauser), password=VALUES(password), nohp=VALUES(nohp), alamat=VALUES(alamat), role=VALUES(role), foto=VALUES(foto);

SET FOREIGN_KEY_CHECKS = 1;
