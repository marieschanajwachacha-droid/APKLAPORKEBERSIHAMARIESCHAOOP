<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek autentikasi pelapor
if (!isset($_SESSION['idpelapor'])) {
    header("Location: ../auth/loginpelapor.php");
    exit;
}

require_once __DIR__ . '/../../proses/koneksi.php';

$page_title = "Buat Laporan Kebersihan - Pelapor";
$idpelapor = $_SESSION['idpelapor'];

// Ambil data pelapor yang sedang login
$query_pelapor = mysqli_query($koneksi, "SELECT * FROM pelapor WHERE idpelapor = $idpelapor");
$pelapor = mysqli_fetch_assoc($query_pelapor);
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
            padding: 0.75rem 2.2rem;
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
        }

        .btn-shimmer:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(16, 185, 129, 0.6), 0 0 20px rgba(52, 211, 153, 0.5);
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
            <?php 
                $foto_profil = !empty($pelapor['Foto']) ? '../../assets/images/pelapor/' . $pelapor['Foto'] : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80';
            ?>
            <img src="<?= htmlspecialchars($foto_profil); ?>" alt="Avatar" class="user-avatar">
            <div class="overflow-hidden">
                <div class="fw-bold text-white text-truncate"><?= htmlspecialchars($pelapor['namapelapor']); ?></div>
                <div class="small text-success text-truncate"><?= htmlspecialchars($pelapor['kelas'] ?? 'Siswa / Warga'); ?></div>
            </div>
        </div>

        <div class="nav flex-column">
            <a href="dashboardpelapor.php" class="nav-link-custom">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
            <a href="lapor.php" class="nav-link-custom active">
                <i class="fa-solid fa-pen-to-square"></i> Buat Laporan
            </a>
            <a href="riwayatpelaporan.php" class="nav-link-custom">
                <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Laporan
            </a>
            <a href="profil.php" class="nav-link-custom">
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
            <h2 class="fw-bold text-white mb-1"><i class="fa-solid fa-pen-to-square me-2" style="color: var(--emerald-glow);"></i> Buat Laporan Kebersihan</h2>
            <p class="small mb-0" style="color: var(--text-sub);">Isi formulir di bawah ini dengan jelas untuk melaporkan masalah kebersihan lingkungan sekolah.</p>
        </div>

        <div class="glass-card p-4 p-md-5">
            <form action="../../proses/prosespelaporan.php?aksi=tambah_pelapor" method="POST" enctype="multipart/form-data">            
            
                <div class="row g-4 mb-3">
                    <!-- KATEGORI KEBERSIHAN (DIKETIK BEBAS) -->
                    <div class="col-md-6">
                        <label for="kategori" class="form-label">Kategori Kebersihan</label>
                        <input type="text" name="kategori" id="kategori" class="form-control" placeholder="Contoh: Sampah Berserakan / Saluran Air Tersumbat" required autofocus>
                    </div>

                    <!-- LOKASI KEJADIAN (DIKETIK BEBAS) -->
                    <div class="col-md-6">
                        <label for="lokasi" class="form-label">Lokasi Kejadian</label>
                        <input type="text" name="lokasi" id="lokasi" class="form-control" placeholder="Contoh: Depan Lab RPL 2 / Toilet Siswa Lantai 2" required>
                    </div>
                </div>

                <!-- DESKRIPSI LAPORAN -->
                <div class="mb-4">
                    <label for="deskripsilengkap" class="form-label">Deskripsi Laporan / Keluhan</label>
                    <textarea name="deskripsilengkap" id="deskripsilengkap" rows="4" class="form-control" placeholder="Jelaskan secara detail kondisi kebersihan di lapangan..." required></textarea>
                </div>

                <!-- BUKTI FOTO -->
                <div class="mb-4">
                    <label for="foto" class="form-label">Bukti Foto / Lampiran (Opsional)</label>
                    <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                    <small class="d-block mt-1" style="font-size: 0.78rem; color: var(--text-sub);">Upload foto kondisi agar petugas dapat segera melakukan penanganan.</small>
                </div>

                <!-- TOMBOL KIRIM -->
                <div class="d-flex justify-content-end pt-3 border-top border-secondary border-opacity-25">
                    <button type="submit" class="btn-shimmer">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Laporan
                    </button>
                </div>

            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../component/theme-toggle.php'; ?>
</body>
</html>