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
    <title>Tambah User - Apk Lapor Kebersihan</title>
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
    <?php include '../../component/user/sidebaradmin.php'; ?>
    <div class="main-content">
        <?php include '../../component/user/navbar.php'; ?>
        
        <div class="card border-0 shadow-sm p-4 mx-auto" style="max-width: 650px; border-radius: 16px; border-top: 4px solid #059669;">
            <h4 class="fw-bold text-success mb-3"><i class="fa-solid fa-user-plus me-2"></i>Tambah User / Petugas Baru</h4>
            <?php if (!empty($_GET['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <form action="../../../proses/prosesuser.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="aksi" value="tambah">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Lengkap</label>
                    <input type="text" name="namauser" class="form-control" required placeholder="Contoh: Budi Santoso">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold small">Username</label>
                        <input type="text" name="username" class="form-control" required placeholder="username">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold small">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="******">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Role Akun</label>
                    <select name="role" class="form-select" required>
                        <option value="petugas" selected>Petugas</option>
                        <option value="admin">Admin</option>
                    </select>
                    <div class="form-text">Admin mengelola seluruh data; petugas hanya menangani laporan.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">No. HP / WhatsApp</label>
                    <input type="text" name="nohp" class="form-control" placeholder="08123456789">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Foto Profil</label>
                    <input type="file" name="foto" class="form-control">
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">&larr; Batal</a>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold shadow-sm" style="background-color: #059669; border: none;">Simpan User</button>
                </div>
            </form>
        </div>
        <?php include '../../component/user/footer.php'; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../../component/theme-toggle.php'; ?>
</body>
</html>