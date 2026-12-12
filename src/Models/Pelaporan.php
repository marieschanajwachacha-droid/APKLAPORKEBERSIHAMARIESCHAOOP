<?php
namespace App\Models;

class Pelaporan extends \PelaporanRepository
{
    public function allBetween(string $startDate, string $endDate): array
    {
        return $this->fetchAll(
            'SELECT p.*, pl.namapelapor, k.namakategori, l.namalokasi, u.namauser
             FROM pelaporan p
             LEFT JOIN pelapor pl ON pl.idpelapor = p.idpelapor
             LEFT JOIN kategori k ON k.idkategori = p.idkategori
             LEFT JOIN lokasi l ON l.idlokasi = p.idlokasi
             LEFT JOIN user u ON u.iduser = p.iduser
             WHERE p.tanggal >= ? AND p.tanggal < ?
             ORDER BY p.tanggal DESC',
            'ss',
            [$startDate, $endDate]
        );
    }
}
