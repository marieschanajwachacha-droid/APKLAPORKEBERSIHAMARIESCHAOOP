<?php
// Mulai sesi jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hubungkan ke database dan file session
require_once "koneksi.php";
require_once "session.php";

// Pastikan yang mengakses adalah pelapor yang sudah login
checkLoginPelapor();

$idpelapor = $_SESSION['idpelapor'];
$namapelapor = $_SESSION['namapelapor'] ?? 'Pelapor';

/**
 * Mengambil total laporan berdasarkan ID pelapor yang sedang login
 */
function getTotalLaporanPelapor($koneksi, $idpelapor) {
    $idpelapor = mysqli_real_escape_string($koneksi, $idpelapor);
    $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pelaporan WHERE idpelapor = '$idpelapor'");
    if ($query) {
        $data = mysqli_fetch_assoc($query);
        return (int)$data['total'];
    }
    return 0;
}

/**
 * Mengambil daftar riwayat pelaporan terbaru milik pelapor yang sedang login
 */
function getRiwayatPelaporanPelapor($koneksi, $idpelapor, $limit = 5) {
    $idpelapor = mysqli_real_escape_string($koneksi, $idpelapor);
    $limit = (int)$limit;
    
    $sql = "SELECT p.*, k.namakategori, l.namalokasi, u.namauser 
            FROM pelaporan p 
            JOIN kategori k ON p.idkategori = k.idkategori 
            JOIN lokasi l ON p.idlokasi = l.idlokasi 
            JOIN user u ON p.iduser = u.iduser 
            WHERE p.idpelapor = '$idpelapor' 
            ORDER BY p.idpelaporan DESC 
            LIMIT $limit";
    return mysqli_query($koneksi, $sql);
}

// Rekap data untuk ditampilkan di dashboardpelapor.php
$total_laporan_saya = getTotalLaporanPelapor($koneksi, $idpelapor);

// Hitung total master data umum untuk referensi pelapor
$q_lokasi = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM lokasi");
$total_lokasi = $q_lokasi ? mysqli_fetch_assoc($q_lokasi)['total'] : 0;

$q_kategori = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori");
$total_kategori = $q_kategori ? mysqli_fetch_assoc($q_kategori)['total'] : 0;

// Ambil riwayat laporan terbaru milik pelapor
$list_riwayat_terbaru = getRiwayatPelaporanPelapor($koneksi, $idpelapor, 5);
?>