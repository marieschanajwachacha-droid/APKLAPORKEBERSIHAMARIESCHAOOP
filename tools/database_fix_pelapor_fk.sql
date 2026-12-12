-- Allow pelapor primary-key updates to cascade to their reports.
-- Deleting a pelapor with existing reports remains restricted.
USE `Laporkebersihan-oop`;

ALTER TABLE `pelaporan`
  DROP FOREIGN KEY `idsiswa`,
  ADD CONSTRAINT `fk_pelaporan_pelapor`
    FOREIGN KEY (`idpelapor`) REFERENCES `pelapor` (`idpelapor`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT;
