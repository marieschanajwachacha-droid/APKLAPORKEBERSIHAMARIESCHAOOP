<?php
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

require_once "../../../proses/koneksi.php";
require_once "../../../proses/session.php";
require_once "../../../proses/helper.php";

checkAdminOnly();

// Tangkap bulan & tahun (default: bulan dan tahun berjalan)
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

$nama_bulan = array(
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
);

$sql = "SELECT p.idpelaporan, p.tglpelaporan, p.deskripsilengkap, pl.namapelapor, k.namakategori, l.namalokasi 
        FROM pelaporan p 
        LEFT JOIN pelapor pl ON p.idpelapor = pl.idpelapor 
        LEFT JOIN kategori k ON p.idkategori = k.idkategori 
        LEFT JOIN lokasi l ON p.idlokasi = l.idlokasi 
        WHERE MONTH(p.tglpelaporan) = '$bulan' AND YEAR(p.tglpelaporan) = '$tahun'
        ORDER BY p.idpelaporan DESC";

$result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Bulanan - <?php echo $nama_bulan[$bulan] . ' ' . $tahun; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #1e293b; }
        .header-print { border-bottom: 3px double #022c22; padding-bottom: 15px; margin-bottom: 25px; }
        .table-custom { border: 1px solid #cbd5e1; }
        .table-custom thead { background-color: #022c22 !important; color: #ffffff !important; -webkit-print-color-adjust: exact; }
        .no-print { background-color: #f0fdf4; border-bottom: 1px solid #10b981; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>

    <div class="no-print p-3 mb-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <a href="laporanbulanan.php" class="btn btn-outline-success rounded-pill fw-semibold btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i>Kembali
            </a>
            <span class="fw-bold text-success fs-6">Pratinjau Laporan Kebersihan Bulanan</span>
        </div>
        <button onclick="window.print()" class="btn btn-success rounded-pill px-4 fw-semibold btn-sm shadow-sm">
            <i class="fa-solid fa-print me-2"></i>Cetak Dokumen
        </button>
    </div>

    <div class="container my-3">
        <div class="d-flex align-items-center justify-content-between header-print">
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 text-white" style="width: 50px; height: 50px; background-color: #022c22;">
                    <i class="fa-solid fa-broom-ball fs-3" style="color: #34d399;"></i>
                </div>
                <div>
                    <h4 class="fw-bold m-0 text-uppercase" style="color: #022c22;">APKLAPORKEBERSIHAN</h4>
                    <small class="text-muted fw-semibold">Portal Kebersihan Lingkungan & Pengaduan Fasilitas</small>
                </div>
            </div>
            <div class="text-end">
                <h6 class="fw-bold text-success m-0">LAPORAN REKAPITULASI BULANAN</h6>
                <small class="text-muted">Periode: <strong><?php echo $nama_bulan[$bulan] . ' ' . $tahun; ?></strong></small>
            </div>
        </div>

        <div class="table-responsive mt-4">
            <table class="table table-bordered table-custom align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th style="width: 110px;">Tanggal</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Deskripsi Pengaduan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if($result && mysqli_num_rows($result) > 0): 
                        while($row = mysqli_fetch_assoc($result)): 
                    ?>
                        <tr>
                            <td class="text-center fw-semibold"><?php echo $no++; ?></td>
                            <td><small class="fw-semibold"><?php echo date('d-m-Y', strtotime($row['tglpelaporan'])); ?></small></td>
                            <td><?php echo htmlspecialchars($row['namapelapor'] ? $row['namapelapor'] : 'Masyarakat'); ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['namakategori'] ? $row['namakategori'] : 'Umum'); ?></span></td>
                            <td><?php echo htmlspecialchars($row['namalokasi'] ? $row['namalokasi'] : '-'); ?></td>
                            <td><small><?php echo htmlspecialchars($row['deskripsilengkap']); ?></small></td>
                        </tr>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada data laporan masuk pada bulan ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="row mt-5 pt-4">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <small class="text-muted d-block mb-1">Dicetak pada: <?php echo date('d-m-Y H:i'); ?></small>
                <p class="fw-semibold mb-5">Pengelola Kebersihan,</p>
                <br>
                <p class="fw-bold text-decoration-underline m-0"><?php echo htmlspecialchars($_SESSION['namauser'] ?? 'Admin Pengelola'); ?></p>
                <small class="text-muted">Petugas/Admin Kebersihan</small>
            </div>
        </div>
    </div>

</body>
</html>