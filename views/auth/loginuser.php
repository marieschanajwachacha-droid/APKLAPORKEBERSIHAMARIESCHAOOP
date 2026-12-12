<?php
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../src/Controllers/AuthController.php';
$error = '';
if (isset($_POST['login'])) {
    $authController = new \App\Controllers\AuthController();
    $role = $_POST['role'] ?? '';
    if ($authController->loginUser($_POST['username'] ?? '', $_POST['password'] ?? '', $role)) {
        $dashboard = $_SESSION['role'] === 'admin' ? 'dashboardadmin.php' : 'dashboardpetugas.php';
        header('Location: /7PHPLAPORKEBERSIHA-OOP/views/user/dashboard/' . $dashboard);
        exit;
    }
    $error = 'Username, password, atau role akun tidak sesuai!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin / Petugas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body { background:#f0fdf4; min-height:100vh; display:flex; align-items:center; justify-content:center; }
.card-login { border:none; border-radius:20px; border-top:5px solid #10b981; max-width:400px; width:100%; }
.password-wrapper { position: relative; }
.toggle-password { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6b7280; z-index: 5; }
</style>
</head>
<body>
<div class="card card-login p-4 shadow">
    <div class="text-center mb-4">
        <h4 class="fw-bold">Login Admin / Petugas</h4>
        <small class="text-muted">Sistem Kendali Lapor Kebersihan SMKN 1 Karang Baru</small>
    </div>
    <?php if($error): ?><div class="alert alert-danger py-2 small"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-semibold">Masuk sebagai</label>
            <div class="btn-group w-100" role="group" aria-label="Pilih role login">
                <input type="radio" class="btn-check" name="role" id="roleAdmin" value="admin" required <?= ($_POST['role'] ?? 'admin') === 'admin' ? 'checked' : ''; ?>>
                <label class="btn btn-outline-success" for="roleAdmin"><i class="bi bi-shield-lock me-1"></i>Admin</label>
                <input type="radio" class="btn-check" name="role" id="rolePetugas" value="petugas" required <?= ($_POST['role'] ?? '') === 'petugas' ? 'checked' : ''; ?>>
                <label class="btn btn-outline-success" for="rolePetugas"><i class="bi bi-person-workspace me-1"></i>Petugas</label>
            </div>
        </div>
        <div class="mb-3">
            <label class="small fw-semibold">Username</label>
            <input type="text" name="username" class="form-control" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        </div>
        <div class="mb-4">
            <label class="small fw-semibold">Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" class="form-control" required style="padding-right: 40px;">
                <i class="bi bi-eye-fill toggle-password" id="toggleIcon" onclick="togglePassword()"></i>
            </div>
        </div>
        <button type="submit" name="login" class="btn btn-success w-100 rounded-pill">Masuk</button>
    </form>
    <div class="text-center mt-3"><a href="landing/home.php" class="small text-success text-decoration-none">&larr; Kembali ke Beranda</a></div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye-fill');
        icon.classList.add('bi-eye-slash-fill');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash-fill');
        icon.classList.add('bi-eye-fill');
    }
}
</script>
<?php include __DIR__ . '/../component/theme-toggle.php'; ?>
</body>
</html>