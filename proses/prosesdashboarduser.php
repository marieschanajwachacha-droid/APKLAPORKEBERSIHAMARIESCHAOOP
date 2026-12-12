<?php
// Mulai sesi jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once "koneksi.php";
include_once "session.php";
include_once "helper.php";

checkAdminOnly();

/**
 * Mengambil total jumlah baris dari tabel tertentu secara aman
 */
function getTotalCount($koneksi, $tabel) {$tabel = mysqli_real_escape_string($koneksi,$tabel);
    $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM `$tabel`");
    if ($query) {
        $data = mysqli_fetch_assoc($query);
        return (int)$data['total'];
    }
    return 0;
}

/**
 * Mengambil statistik pelaporan per kategori masalah kebersihan
 */
function getStatistikKategori($koneksi) {$sql = "SELECT 
                k.idkategori,
                k.namakategori,
                COUNT(p.idpelaporan) AS total_laporan
            FROM kategori k
            LEFT JOIN pelaporan p ON k.idkategori = p.idkategori
            GROUP BY k.idkategori, k.namakategori
            ORDER BY total_laporan DESC";
    return mysqli_query($koneksi,$sql);
}

/**
 * Mengambil daftar pelaporan terbaru untuk widget dashboard
 */
function getPelaporanTerbaru($koneksi,$limit = 5) {
    $limit = (int)$limit;
    $sql = "SELECT 
                p.idpelaporan,
                p.deskripsilengkap,
                p.foto,
                pl.namapelapor,
                pl.kelas,
                k.namakategori,
                l.namalokasi,
                u.namauser
            FROM pelaporan p
            JOIN pelapor pl ON p.idpelapor = pl.idpelapor
            JOIN kategori k ON p.idkategori = k.idkategori
            JOIN lokasi l ON p.idlokasi = l.idlokasi
            JOIN user u ON p.iduser = u.iduser
            ORDER BY p.idpelaporan DESC
            LIMIT $limit";
    return mysqli_query($koneksi,$sql);
}

// Rekap Total Data Utama sesuai entitas Apk Lapor Kebersihan
$total_pelapor   = getTotalCount($koneksi, 'pelapor');
$total_lokasi    = getTotalCount($koneksi, 'lokasi');
$total_kategori  = getTotalCount($koneksi, 'kategori');
$total_pelaporan = getTotalCount($koneksi, 'pelaporan');
$total_user      = getTotalCount($koneksi, 'user');

// Data Tabel Ringkasan & Terbaru untuk Dashboard
$list_pelaporan_terbaru = getPelaporanTerbaru($koneksi, 5);
$list_statistik_kategori = getStatistikKategori($koneksi);
?>