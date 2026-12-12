<?php
require_once __DIR__ . '/../../../app/bootstrap.php';
require_once __DIR__ . '/../../../proses/helper.php';

checkAdminOnly();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$repository = new UserRepository();
$user = $id && $id > 0 ? $repository->find($id) : null;
if (!$user) {
    http_response_code(404);
    exit('Akun tidak ditemukan.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Akun - APKLAPOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { min-height: 100vh; background: #f0fdf4; color: #1e293b; }
        .main-content { margin-left: 260px; padding: 32px 36px; }
        @media (max-width: 768px) { .main-content { margin-left: 0; padding: 20px; } }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../../component/user/sidebaradmin.php'; ?>
    <main class="main-content">
        <?php include __DIR__ . '/../../component/user/navbar.php'; ?>
        <section class="card border-0 shadow-sm p-4 mx-auto" style="max-width: 700px; border-radius: 16px; border-top: 4px solid #059669;">
            <h1 class="h4 fw-bold text-success mb-4"><i class="fa-solid fa-user-pen me-2"></i>Edit Akun Admin / Petugas</h1>
            <?php if (!empty($_GET['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <form action="../../../proses/prosesuser.php" method="POST">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="iduser" value="<?= (int)$user['iduser']; ?>">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama lengkap</label>
                    <input type="text" name="namauser" class="form-control" value="<?= htmlspecialchars($user['namauser'] ?? ''); ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                            <option value="petugas" <?= ($user['role'] ?? '') === 'petugas' ? 'selected' : ''; ?>>Petugas</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">No. HP / WhatsApp</label>
                    <input type="text" name="nohp" class="form-control" value="<?= htmlspecialchars($user['nohp'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($user['alamat'] ?? ''); ?></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Password baru <span class="text-muted fw-normal">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password">
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
                    <button type="submit" class="btn btn-success rounded-pill px-4"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Perubahan</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
