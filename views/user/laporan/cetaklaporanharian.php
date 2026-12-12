<?php
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

require_once "../../../proses/koneksi.php";
require_once "../../../proses/session.php";
require_once "../../../proses/helper.php";

checkAdminOnly();

$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

// Query data laporan harian
$sql = "SELECT p.*, 
               pl.namapelapor AS nama_pelapor 
        FROM pelaporan p 
        LEFT JOIN pelapor pl ON p.idpelapor = pl.idpelapor 
        ORDER BY p.idpelaporan DESC";

$result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Harian - APKLAPOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #ffffff; color: #000000; font-family: Arial, sans-serif; }
        @media print {
            .no-print { display: none !important; }
        }
        .signature-area {
            float: right;
            width: 280px;
            text-align: center;
            margin-top: 40px;
        }
        .signature-img {
            width: 130px;
            height: auto;
            margin: 5px auto;
            display: block;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="container my-4">
        <!-- Tombol Kembali / Cetak Manual -->
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <a href="laporanharian.php" class="btn btn-secondary btn-sm">&larr; Kembali</a>
            <button onclick="window.print()" class="btn btn-success btn-sm">Cetak Ulang</button>
        </div>

       <!-- Header Laporan Sekolah -->
<div class="text-center border-bottom pb-3 mb-4">
    <h5 class="fw-bold text-uppercase m-0">DINAS PENDIDIKAN DAN KEBUDAYAAN</h5>
    <h3 class="fw-bold text-uppercase m-0">SMKN 1 KARANG BARU</h3>
    <h4 class="fw-bold m-0">LAPORAN REKAPITULASI HARIAN KEBERSIHAN LINGKUNGAN SEKOLAH</h4>
    <p class="text-muted small m-0">Tanggal: <?php echo date('d-m-Y', strtotime($tanggal)); ?></p>
</div>

        <!-- Tabel Data -->
        <table class="table table-bordered align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th width="5%">ID</th>
                    <th width="20%">Pelapor</th>
                    <th width="20%">Kategori</th>
                    <th width="25%">Lokasi</th>
                    <th width="30%">Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result && mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="text-center fw-bold">#<?php echo $row['idpelaporan']; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_pelapor'] ?? 'Masyarakat'); ?></td>
                            <td><?php echo htmlspecialchars($row['kategori'] ?? 'Umum'); ?></td>
                            <td><?php echo htmlspecialchars($row['lokasi'] ?? '-'); ?></td>
                            <td><small><?php echo htmlspecialchars($row['deskripsilengkap'] ?? $row['isi_laporan'] ?? '-'); ?></small></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Tidak ada data laporan untuk periode ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

       <!-- Area Tanda Tangan -->
        <div class="clearfix">
            <div class="signature-area">
                <p class="mb-1">Karang Baru, <?php echo date('d-m-Y'); ?><br><strong>Petugas Kebersihan Sekolah</strong></p>
                <img src="../../../assets/images/user/ttd.png" alt="Tanda Tangan" class="signature-img" onerror="this.style.display='none'">
                <p class="mt-1 mb-0"><strong>( <u>mariescha najwa</u> )</strong></p>
            </div>
        </div>
</body>
</html>