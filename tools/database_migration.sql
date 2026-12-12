USE `apklaporkebersihanmariescha`;

ALTER TABLE `user`
  MODIFY COLUMN `role` enum('pelapor','user','admin','petugas') NOT NULL DEFAULT 'pelapor';

ALTER TABLE `pelapor`
  CHANGE COLUMN `Foto` `foto` varchar(50) NOT NULL DEFAULT '';

ALTER TABLE `pelaporan`
  ADD COLUMN `idkategori` int DEFAULT NULL AFTER `idpelapor`,
  ADD COLUMN `idlokasi` int DEFAULT NULL AFTER `idkategori`,
  ADD COLUMN `keterangan` varchar(255) DEFAULT NULL AFTER `deskripsilengkap`;

ALTER TABLE `pelaporan`
  MODIFY COLUMN `idpelapor` int NOT NULL,
  MODIFY COLUMN `deskripsilengkap` varchar(255) NOT NULL,
  MODIFY COLUMN `foto` varchar(50) NOT NULL DEFAULT '',
  MODIFY COLUMN `status` varchar(50) NOT NULL DEFAULT 'Pending',
  MODIFY COLUMN `tanggapan` text,
  MODIFY COLUMN `tanggal` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP;

UPDATE `pelaporan` p
LEFT JOIN `kategori` k ON k.namakategori = p.kategori
SET p.idkategori = k.idkategori
WHERE p.idkategori IS NULL;

UPDATE `pelaporan` p
LEFT JOIN `lokasi` l ON l.namalokasi = p.lokasi
SET p.idlokasi = l.idlokasi
WHERE p.idlokasi IS NULL;

UPDATE `pelaporan` p
JOIN `kategori` k ON k.namakategori LIKE CONCAT('%', LEFT(p.kategori, 20), '%')
SET p.idkategori = k.idkategori
WHERE p.idkategori IS NULL AND p.kategori IS NOT NULL;

UPDATE `pelaporan` p
JOIN `lokasi` l ON l.namalokasi LIKE CONCAT('%', LEFT(p.lokasi, 20), '%')
SET p.idlokasi = l.idlokasi
WHERE p.idlokasi IS NULL AND p.lokasi IS NOT NULL;

ALTER TABLE `pelaporan`
  ADD INDEX `idx_pelaporan_pelapor` (`idpelapor`),
  ADD INDEX `idx_pelaporan_kategori` (`idkategori`),
  ADD INDEX `idx_pelaporan_lokasi` (`idlokasi`),
  ADD INDEX `idx_pelaporan_user` (`iduser`);
