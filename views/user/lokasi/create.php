<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once "../../../proses/koneksi.php";
require_once "../../../proses/session.php";
require_once "../../../proses/helper.php";
checkAdminOnly();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Lokasi - Apk Lapor Kebersihan</title>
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
            <h4 class="fw-bold text-success mb-3"><i class="fa-solid fa-plus-circle me-2"></i>Tambah Lokasi Baru</h4>
            <form action="../../../proses/proseslokasi.php" method="POST">
                <input type="hidden" name="aksi" value="tambah">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Lokasi</label>
                    <input type="text" name="namalokasi" class="form-control" placeholder="Contoh: Taman Depan Lapangan / Kantin Utama" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Alamat / Detail Gedung</label>
                    <input type="text" name="alamatlengkap" class="form-control" placeholder="Contoh: Gedung B Lantai 2" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Keterangan Tambahan</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Catatan tambahan lokasi..."></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">&larr; Batal</a>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold shadow-sm" style="background-color: #059669; border: none;">Simpan Lokasi</button>
                </div>
            </form>
        </div>
        <?php include '../../component/user/footer.php'; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../../component/theme-toggle.php'; ?>
</body>
</html>