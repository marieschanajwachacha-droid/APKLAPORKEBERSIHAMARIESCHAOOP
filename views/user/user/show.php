<?php
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}
require_once "../../../proses/koneksi.php";
require_once "../../../proses/session.php";
require_once "../../../proses/helper.php";

// Hanya admin yang bisa melihat detail user
checkAdminOnly();

$id = $_GET['id'] ?? 0;
$query = mysqli_query($koneksi, "SELECT * FROM user WHERE iduser='$id'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail User - Apk Lapor Kebersihan</title>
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
    <!-- SIDEBAR ADMIN -->
    <?php include '../../component/user/sidebaradmin.php'; ?>

    <div class="main-content">
        <!-- NAVBAR -->
        <?php include '../../component/user/navbar.php'; ?>
        
        <div class="card border-0 shadow-sm p-4 mx-auto" style="max-width: 600px; border-radius: 16px; border-top: 4px solid #059669;">
            <h4 class="fw-bold text-success mb-3"><i class="fa-solid fa-circle-info me-2"></i>Detail Data User</h4>
            
            <?php if ($data): ?>
                <div class="text-center mb-4">
                    <img src="../../../assets/images/user/<?= htmlspecialchars($data['foto']); ?>" width="110" height="110" class="rounded-circle shadow-sm" style="object-fit: cover;" onerror="this.src='https://via.placeholder.com/110?text=User'">
                </div>
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 35%;">ID User</th>
                        <td>: U-00<?= $data['iduser']; ?></td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>: <b><?= htmlspecialchars($data['namauser']); ?></b></td>
                    </tr>
                    <tr>
                        <th>Username</th>
                        <td>: <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2.5 py-1 rounded-pill"><?= htmlspecialchars($data['username']); ?></span></td>
                    </tr>
                    <tr>
                        <th>No. HP</th>
                        <td>: <?= htmlspecialchars($data['nohp']); ?></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>: <?= htmlspecialchars($data['alamat']); ?></td>
                    </tr>
                </table>
                <div class="d-flex justify-content-between mt-3">
                    <a href="index.php" class="btn btn-outline-success rounded-pill px-4 fw-semibold">&larr; Kembali</a>
                    <a href="edit.php?id=<?= $data['iduser']; ?>" class="btn btn-warning rounded-pill text-white px-4 fw-semibold"><i class="fa-solid fa-pen-to-square me-1"></i> Edit Data</a>
                </div>
            <?php else: ?>
                <p class="text-danger text-center">Data user tidak ditemukan.</p>
                <div class="text-center">
                    <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">&larr; Kembali</a>
                </div>
            <?php endif; ?>
        </div>

        <?php include '../../component/user/footer.php'; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../../component/theme-toggle.php'; ?>
</body>
</html>