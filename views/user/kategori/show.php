<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once "../../../proses/koneksi.php";
require_once "../../../proses/session.php";
require_once "../../../proses/helper.php";
checkAdminOnly();

$id = $_GET['id'] ?? 0;
$query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE idkategori='$id'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kategori - Apk Lapor Kebersihan</title>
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
            <h4 class="fw-bold text-success mb-3"><i class="fa-solid fa-circle-info me-2"></i>Detail Kategori</h4>
            <?php if($data): ?>
                <table class="table table-borderless">
                    <tr><th style="width: 35%;">ID Kategori</th><td>: K-00<?= $data['idkategori']; ?></td></tr>
                    <tr><th>Nama Kategori</th><td>: <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2.5 py-1.5 rounded-pill fw-bold"><?= htmlspecialchars($data['namakategori']); ?></span></td></tr>
                    <tr><th>Deskripsi</th><td>: <?= htmlspecialchars($data['deskripsi']); ?></td></tr>
                </table>
                <a href="index.php" class="btn btn-outline-success rounded-pill px-4 fw-semibold mt-2">&larr; Kembali</a>
            <?php else: ?>
                <p class="text-danger">Data kategori tidak ditemukan.</p>
            <?php endif; ?>
        </div>
        <?php include '../../component/user/footer.php'; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../../component/theme-toggle.php'; ?>
</body>
</html>