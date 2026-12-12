<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once "../../../proses/koneksi.php";
require_once "../../../proses/session.php";
require_once "../../../proses/helper.php";
checkAdminOnly();

$id = $_GET['id'] ?? 0;
$query = mysqli_query($koneksi, "SELECT * FROM pelapor WHERE idpelapor='$id'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pelapor - Apk Lapor Kebersihan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f0fdf4; color: #1e293b; }
        .main-content { margin-left: 260px; padding: 32px 36px; }
        @media (max-width: 768px) { .main-content { margin-left: 0; padding: 20px; } }
    </style>
</head>
<body>
    <?php ($_SESSION['role'] == 'admin') ? include '../../component/user/sidebaradmin.php' : include '../../component/user/sidebarpetugas.php'; ?>
    <div class="main-content">
        <?php include '../../component/user/navbar.php'; ?>
        
        <div class="card border-0 shadow-sm p-4 mx-auto" style="max-width: 600px; border-radius: 16px; border-top: 4px solid #059669;">
            <h4 class="fw-bold text-success mb-3"><i class="fa-solid fa-circle-info me-2"></i>Detail Pelapor</h4>
            <?php if($data): ?>
                <div class="text-center mb-3">
                    <img src="../../../assets/images/pelapor/<?= htmlspecialchars($data['foto']); ?>" width="100" height="100" class="rounded-circle shadow-sm" style="object-fit: cover;" onerror="this.src='https://via.placeholder.com/100?text=Siswa'">
                </div>
                <table class="table table-borderless">
                    <tr><th style="width: 35%;">ID Pelapor</th><td>: P-00<?= $data['idpelapor']; ?></td></tr>
                    <tr><th>Nama Pelapor</th><td>: <b><?= htmlspecialchars($data['namapelapor']); ?></b></td></tr>
                    <tr><th>Kelas</th><td>: <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2.5 py-1 rounded-pill"><?= htmlspecialchars($data['kelas']); ?></span></td></tr>
                </table>
                <a href="index.php" class="btn btn-outline-success rounded-pill px-4 fw-semibold mt-2">&larr; Kembali</a>
            <?php else: ?>
                <p class="text-danger">Data pelapor tidak ditemukan.</p>
            <?php endif; ?>
        </div>
        <?php include '../../component/user/footer.php'; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../../component/theme-toggle.php'; ?>
</body>
</html>