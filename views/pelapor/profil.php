<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['idpelapor'])) {
    header("Location: ../auth/loginpelapor.php");
    exit;
}

require_once __DIR__ . '/../../proses/koneksi.php';

$page_title = "Profil Saya - Pelapor";
$idpelapor = (int)$_SESSION['idpelapor'];

$query_pelapor = mysqli_query($koneksi, "SELECT * FROM pelapor WHERE idpelapor = $idpelapor");
$pelapor = mysqli_fetch_assoc($query_pelapor);

// Deteksi otomatis nama kolom foto di database ('foto' atau 'Foto')
$kolom_foto = array_key_exists('foto', $pelapor ?? []) ? 'foto' : 'Foto';

$pesan_sukses = '';
$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namapelapor = trim($_POST['namapelapor'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');

    if (empty($namapelapor) || empty($kelas)) {
        $pesan_error = "Nama dan kelas/jabatan wajib diisi!";
    } else {
        $namapelapor_esc = mysqli_real_escape_string($koneksi, $namapelapor);
        $kelas_esc = mysqli_real_escape_string($koneksi, $kelas);

        $foto_lama = $pelapor[$kolom_foto] ?? '';
        $nama_foto = $foto_lama;

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['foto']['tmp_name'];
            $file_name = $_FILES['foto']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($file_ext, $allowed_ext)) {
                $nama_foto = 'pelapor_' . time() . '_' . mt_rand(1000, 9999) . '.' . $file_ext;
                $upload_dir = __DIR__ . '/../../assets/images/pelapor/';

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                if (move_uploaded_file($file_tmp, $upload_dir . $nama_foto)) {
                    if (!empty($foto_lama) && file_exists($upload_dir . $foto_lama)) {
                        @unlink($upload_dir . $foto_lama);
                    }
                } else {
                    $pesan_error = "Gagal memindahkan file foto ke folder tujuan!";
                }
            } else {
                $pesan_error = "Format file tidak didukung (gunakan JPG, PNG, atau WEBP)!";
            }
        }

        if (empty($pesan_error)) {
            $update_query = "UPDATE pelapor SET namapelapor = '$namapelapor_esc', kelas = '$kelas_esc', $kolom_foto = '$nama_foto' WHERE idpelapor = $idpelapor";
            if (mysqli_query($koneksi, $update_query)) {
                $pesan_sukses = "Profil berhasil diperbarui!";

                // Perbarui SESSION agar perubahan langsung muncul
                $_SESSION['namapelapor'] = $namapelapor;
                $_SESSION['nama'] = $namapelapor;
                $_SESSION['kelas'] = $kelas;
                $_SESSION['foto'] = $nama_foto;

                $query_pelapor = mysqli_query($koneksi, "SELECT * FROM pelapor WHERE idpelapor = $idpelapor");
                $pelapor = mysqli_fetch_assoc($query_pelapor);
            } else {
                $pesan_error = "Gagal memperbarui profil: " . mysqli_error($koneksi);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title); ?></title>
    
    <!-- FONTS, BOOTSTRAP & FONT-AWESOME -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- STYLES EMERALD DARK GLASSMORPHISM -->
    <style>
        :root {
            --bg-dark: #022c22;
            --bg-card: rgba(6, 44, 34, 0.85);
            --emerald-accent: #10b981;
            --emerald-glow: #34d399;
            --glass-border: rgba(52, 211, 153, 0.25);
            --text-main: #ffffff;
            --text-sub: #cbd5e1;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
            display: flex;
            position: relative;
        }

        /* BACKGROUND LIGHTING ORBS */
        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(140px);
            z-index: -1;
            pointer-events: none;
        }

        body::before {
            width: 500px;
            height: 500px;
            background: rgba(16, 185, 129, 0.22);
            top: -100px;
            left: -100px;
        }

        body::after {
            width: 450px;
            height: 450px;
            background: rgba(5, 150, 105, 0.18);
            bottom: 50px;
            right: -100px;
        }

        /* SIDEBAR PELAPOR */
        .sidebar {
            width: 260px;
            background: rgba(2, 44, 34, 0.95);
            border-right: 1px solid var(--glass-border);
            min-height: 100vh;
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            position: fixed;
            z-index: 10;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            margin-bottom: 2rem;
            padding: 0 0.5rem;
        }

        .sidebar-brand i {
            font-size: 1.75rem;
            color: var(--emerald-glow);
        }

        .user-profile-box {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid var(--glass-border);
            border-radius: 1rem;
            padding: 0.85rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid var(--emerald-glow);
        }

        .nav-link-custom {
            color: var(--text-sub);
            padding: 0.8rem 1rem;
            border-radius: 0.85rem;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 0.4rem;
            transition: all 0.3s ease;
        }

        .nav-link-custom:hover, .nav-link-custom.active {
            background: rgba(16, 185, 129, 0.2);
            color: var(--emerald-glow);
            border: 1px solid rgba(52, 211, 153, 0.3);
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.15);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            flex-grow: 1;
            padding: 2.5rem;
        }

        @media (max-width: 992px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 1.5rem; }
        }

        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            position: relative;
            overflow: hidden;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--emerald-glow), transparent);
        }

        .profile-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--emerald-glow);
            box-shadow: 0 0 25px rgba(52, 211, 153, 0.4);
            margin-bottom: 1rem;
        }

        .badge-glow {
            background: rgba(16, 185, 129, 0.15);
            color: var(--emerald-glow);
            border: 1px solid rgba(52, 211, 153, 0.35);
            padding: 0.4rem 1.2rem;
            border-radius: 50rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .form-label {
            color: var(--text-sub);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid var(--glass-border) !important;
            color: #ffffff !important;
            border-radius: 0.85rem;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.12) !important;
            border-color: var(--emerald-glow) !important;
            box-shadow: 0 0 20px rgba(52, 211, 153, 0.35);
            color: #ffffff !important;
        }

        .btn-shimmer {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff !important;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 50rem;
            font-weight: 700;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            justify-content: center;
        }

        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: linear-gradient(60deg, transparent 30%, rgba(255, 255, 255, 0.4) 50%, transparent 70%);
            transform: rotate(30deg) translateX(-100%);
            transition: transform 0.8s ease-in-out;
        }

        .btn-shimmer:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(16, 185, 129, 0.6), 0 0 20px rgba(52, 211, 153, 0.5);
        }

        .btn-shimmer:hover::after {
            transform: rotate(30deg) translateX(100%);
        }
        /* Stabilkan sidebar agar tidak bergeser/getar saat hover atau scroll */
        *, *::before, *::after { box-sizing: border-box; }
        html, body { width: 100%; min-width: 0; }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            min-height: 100vh;
            overflow: hidden;
            isolation: isolate;
        }
        .nav-link-custom {
            width: 100%;
            border: 1px solid transparent;
            transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
            transform: none !important;
        }
        .main-content { width: calc(100% - 260px); min-width: 0; }
        @media (max-width: 992px) { .main-content { width: 100%; } }
    </style>
</head>
<body>
<?php 
    $nama_file_foto = $pelapor['foto'] ?? ($pelapor['Foto'] ?? '');
    $foto_avatar = !empty($nama_file_foto) 
        ? '../../assets/images/pelapor/' . $nama_file_foto 
        : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80';
?>

    <!-- SIDEBAR PELAPOR -->
    <div class="sidebar">
        <a href="#" class="sidebar-brand">
            <i class="fa-solid fa-broom-ball"></i>
            <div>
                <div class="fw-bold leading-none">APKLAPOR</div>
                <div class="small opacity-50" style="font-size: 0.7rem;">Portal Pelapor</div>
            </div>
        </a>

        <div class="user-profile-box">
   


            <img src="<?= htmlspecialchars($foto_avatar); ?>" alt="Avatar" class="user-avatar">
            <div class="overflow-hidden">
                <div class="fw-bold text-white text-truncate"><?= htmlspecialchars($pelapor['namapelapor']); ?></div>
                <div class="small text-success text-truncate"><?= htmlspecialchars($pelapor['kelas'] ?? 'Siswa / Warga'); ?></div>
            </div>
        </div>

        <div class="nav flex-column">
            <a href="dashboardpelapor.php" class="nav-link-custom">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
            <a href="lapor.php" class="nav-link-custom">
                <i class="fa-solid fa-pen-to-square"></i> Buat Laporan
            </a>
            <a href="riwayatpelaporan.php" class="nav-link-custom">
                <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Laporan
            </a>
            <a href="profil.php" class="nav-link-custom active">
                <i class="fa-solid fa-user-gear"></i> Profil Saya
            </a>
        </div>

        <div class="mt-auto pt-3 border-top border-secondary border-opacity-25">
            <a href="../auth/logout.php" class="nav-link-custom text-danger">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar / Logout
            </a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        
        <div class="mb-4">
            <h2 class="fw-bold text-white mb-1"><i class="fa-solid fa-user-gear me-2" style="color: var(--emerald-glow);"></i> Profil Saya</h2>
            <p class="small mb-0" style="color: var(--text-sub);">Kelola informasi akun dan foto profil Anda di sini.</p>
        </div>

        <?php if (!empty($pesan_sukses)): ?>
            <div class="alert alert-success bg-success bg-opacity-25 border border-success text-success rounded-4 p-3 mb-4">
                <i class="fa-solid fa-circle-check me-2"></i> <?= $pesan_sukses; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($pesan_error)): ?>
            <div class="alert alert-danger bg-danger bg-opacity-25 border border-danger text-danger rounded-4 p-3 mb-4">
                <i class="fa-solid fa-circle-exclamation me-2"></i> <?= $pesan_error; ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- KARTU INFORMASI PROFIL -->
            <div class="col-lg-4">
                <div class="glass-card p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                    <img src="<?= htmlspecialchars($foto_avatar); ?>" alt="Foto Profil" class="profile-avatar-large">
                    <h4 class="fw-bold text-white mb-1"><?= htmlspecialchars($pelapor['namapelapor']); ?></h4>
                    <div class="mb-3">
                        <span class="badge-glow">
                            <i class="fa-solid fa-graduation-cap"></i> <?= htmlspecialchars($pelapor['kelas'] ?? 'Siswa / Warga'); ?>
                        </span>
                    </div>
                    <div class="w-100 pt-3 border-top border-secondary border-opacity-25 text-start small" style="color: var(--text-sub);">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status Hak Akses:</span>
                            <span class="fw-bold text-white">Pelapor</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>ID Pelapor:</span>
                            <span class="fw-bold" style="color: var(--emerald-glow);">#<?= htmlspecialchars($pelapor['idpelapor']); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KARTU FORM EDIT PROFIL -->
            <div class="col-lg-8">
                <div class="glass-card p-4 p-md-5">
                    <h4 class="fw-bold text-white mb-4">
                        <i class="fa-solid fa-pen-to-square me-2 text-success"></i> Edit Informasi Akun
                    </h4>

                   <form method="POST" enctype="multipart/form-data">
                        <!-- NAMA LENGKAP -->
                        <div class="mb-3">
                            <label for="namapelapor" class="form-label">Nama Lengkap Pelapor</label>
                            <input type="text" name="namapelapor" id="namapelapor" class="form-control" value="<?= htmlspecialchars($pelapor['namapelapor']); ?>" required>
                        </div>

                        <!-- KELAS / JABATAN -->
                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas / Jabatan</label>
                            <input type="text" name="kelas" id="kelas" class="form-control" value="<?= htmlspecialchars($pelapor['kelas']); ?>" required>
                        </div>

                        <!-- GANTI FOTO PROFIL -->
                        <div class="mb-4">
                            <label for="foto" class="form-label">Ganti Foto Profil</label>
                            <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                            <small class="d-block mt-1" style="font-size: 0.78rem; color: var(--text-sub);">Kosongkan jika tidak ingin mengubah foto profil.</small>
                        </div>

                        <!-- TOMBOL SIMPAN -->
                        <div class="pt-2">
                            <button type="submit" class="btn-shimmer">
                                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../component/theme-toggle.php'; ?>
</body>
</html>