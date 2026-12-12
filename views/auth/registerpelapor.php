<?php
require_once __DIR__ . '/../../app/bootstrap.php';

$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$viewsPosition = strpos($scriptPath, '/views/');
$appBasePath = $viewsPosition === false
    ? rtrim(dirname($scriptPath), '/')
    : substr($scriptPath, 0, $viewsPosition);

$pesan = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $namapelapor = trim($_POST['namapelapor'] ?? '');
        $kelas = trim($_POST['kelas'] ?? '');
        $fotoName = Upload::image($_FILES['foto'] ?? [], __DIR__ . '/../../assets/images/pelapor/', 'pelapor');
        $repository = new PelaporRepository();
        $idBaru = $repository->create($namapelapor, $kelas, $fotoName ?? '');

        $session = new Session();
        $session->set('login_pelapor', true);
        $session->set('idpelapor', $idBaru);
        $session->set('namapelapor', $namapelapor);
        $session->set('kelas', $kelas);
        $session->set('foto', $fotoName ?? '');
        $session->set('role', 'pelapor');

        header('Location: ' . $appBasePath . '/views/pelapor/dashboardpelapor.php');
        exit;
    } catch (Throwable $exception) {
        $status = 'danger';
        $pesan = 'Gagal menyimpan data: ' . $exception->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pelapor - APK LAPOR KEBERSIHAN</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #071e17;
            --card-bg: rgba(13, 40, 32, 0.85);
            --emerald-accent: #10b981;
            --emerald-hover: #059669;
            --text-light: #ecfdf5;
            --text-muted: #9ca3af;
            --input-bg: rgba(6, 78, 59, 0.35);
            --border-color: rgba(16, 185, 129, 0.25);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #04120e 0%, #0a2e23 50%, #061f18 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
            color: var(--text-light);
        }

        .register-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5), 0 0 30px rgba(16, 185, 129, 0.1);
            max-width: 460px;
            width: 100%;
            padding: 40px 32px;
            position: relative;
            overflow: hidden;
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981, #34d399, #059669);
        }

        .brand-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #ffffff;
            margin: 0 auto 20px auto;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }

        .form-label {
            color: #d1fae5;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            margin-bottom: 6px;
        }

        .input-group {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .input-group:focus-within {
            border-color: var(--emerald-accent);
            box-shadow: 0 0 12px rgba(16, 185, 129, 0.3);
        }

        .input-group-text {
            background-color: var(--input-bg);
            border: none;
            color: #34d399;
            padding-left: 16px;
            padding-right: 12px;
        }

        .form-control {
            background-color: var(--input-bg);
            border: none;
            color: #ffffff;
            padding: 12px 16px;
            font-size: 0.95rem;
        }

        .form-control:focus {
            background-color: rgba(6, 78, 59, 0.5);
            color: #ffffff;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #6ee7b7;
            opacity: 0.4;
        }

        .form-control[type="file"] {
            padding: 9px 12px;
        }

        .form-control[type="file"]::-webkit-file-upload-button {
            background-color: var(--emerald-accent);
            color: #ffffff;
            border: none;
            border-radius: 6px;
            padding: 4px 12px;
            margin-right: 10px;
            font-weight: 600;
            font-size: 0.8rem;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .btn-submit {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 13px;
            border-radius: 12px;
            border: none;
            letter-spacing: 0.5px;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
            transform: translateY(-2px);
            color: #ffffff;
        }

        .login-link {
            color: #34d399;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link:hover {
            color: #a7f3d0;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="brand-icon">
        <i class="fa-solid fa-user-plus"></i>
    </div>

    <h4 class="text-center fw-bold mb-1" style="color: #ffffff;">Daftar Akun Pelapor</h4>
    <p class="text-center small mb-4" style="color: var(--text-muted);">Lengkapi data di bawah ini untuk mendaftar</p>

    <?php if(!empty($pesan)): ?>
        <div class="alert alert-<?= $status ?> alert-dismissible fade show text-center py-2 mb-3" role="alert" style="font-size: 0.85rem;">
            <?= $pesan ?>
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" autocomplete="off">
        
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-regular fa-id-card"></i></span>
                <input type="text" name="namapelapor" class="form-control" placeholder="Contoh: Mariescha najwa" autocomplete="off" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas / Jabatan</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-graduation-cap"></i></span>
                <input type="text" name="kelas" class="form-control" placeholder="Contoh: XI RPL 2 / Guru" autocomplete="off" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Foto Profil <span class="fw-normal" style="color: var(--text-muted);">(Opsional)</span></label>
            <input class="form-control" type="file" name="foto" id="foto" accept="image/*">
            <div class="form-text small mt-1" style="color: var(--text-muted); font-size: 0.75rem;">
                Format: JPG, PNG, WEBP (Maksimal 2MB).
            </div>
        </div>

        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-submit">
                <i class="fa-solid fa-paper-plane me-2"></i>Daftar Sekarang
            </button>
        </div>

        <div class="text-center mt-3">
            <span class="small" style="color: var(--text-muted);">Sudah memiliki akun? </span>
            <a href="<?= htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8'); ?>/loginpelapor.php" class="small login-link">Login di sini</a>
        </div>

    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../component/theme-toggle.php'; ?>
</body>
</html>