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

$page_title = "Dashboard Pelapor - SMKN 1 Karang Baru";
$idpelapor = $_SESSION['idpelapor'];

// Ambil data pelapor yang sedang login
$query_pelapor = mysqli_query($koneksi, "SELECT * FROM pelapor WHERE idpelapor = $idpelapor");
$pelapor = mysqli_fetch_assoc($query_pelapor);

// Hitung Statistik Total Laporan Pelapor
$q_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelaporan WHERE idpelapor = $idpelapor");
$total_laporan = mysqli_fetch_assoc($q_total)['total'] ?? 0;

// Ambil 3 Aktivitas Laporan Terbaru
$q_recent = mysqli_query($koneksi, "SELECT * FROM pelaporan WHERE idpelapor = $idpelapor ORDER BY idpelaporan DESC LIMIT 3");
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

        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(140px);
            z-index: -1;
            pointer-events: none;
        }

        body::before { width: 500px; height: 500px; background: rgba(16, 185, 129, 0.22); top: -100px; left: -100px; }
        body::after { width: 450px; height: 450px; background: rgba(5, 150, 105, 0.18); bottom: 50px; right: -100px; }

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

        .sidebar-brand { display: flex; align-items: center; gap: 12px; color: #fff; text-decoration: none; margin-bottom: 2rem; padding: 0 0.5rem; }
        .sidebar-brand i { font-size: 1.75rem; color: var(--emerald-glow); }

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

        .user-avatar { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 1px solid var(--emerald-glow); }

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

        .main-content { margin-left: 260px; flex-grow: 1; padding: 2.5rem; }
        @media (max-width: 992px) { .sidebar { display: none; } .main-content { margin-left: 0; padding: 1.5rem; } }

        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .glass-card:hover {
            border-color: rgba(52, 211, 153, 0.5);
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--emerald-glow), transparent);
        }

        .stat-icon-box {
            width: 55px; height: 55px; border-radius: 1rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; background: rgba(16, 185, 129, 0.15);
            color: var(--emerald-glow); border: 1px solid rgba(52, 211, 153, 0.3);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
        }

        .btn-shimmer {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff !important; border: none; padding: 0.75rem 2rem;
            border-radius: 50rem; font-weight: 700; position: relative; overflow: hidden;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4); text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s ease;
        }
        .btn-shimmer:hover { transform: translateY(-2px); box-shadow: 0 12px 30px rgba(16, 185, 129, 0.6); }

        .custom-table {
            color: #fff !important;
            vertical-align: middle;
            margin-bottom: 0;
            background: transparent !important;
        }

        .custom-table thead th {
            background: rgba(16, 185, 129, 0.25) !important;
            color: var(--emerald-glow) !important;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.82rem;
            letter-spacing: 0.8px;
            padding: 1.2rem 1rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .custom-table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }

        .custom-table tbody tr:hover {
            background: rgba(16, 185, 129, 0.12) !important;
        }

        .custom-table td {
            padding: 1.15rem 1rem;
            color: #f8fafc !important;
            background: transparent !important;
        }

        .category-chip {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #f1f5f9;
            padding: 0.3rem 0.8rem;
            border-radius: 50rem;
            font-size: 0.8rem;
            font-weight: 500;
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
                $foto_avatar = !empty($pelapor['Foto']) ? '../../assets/images/pelapor/' . $pelapor['Foto'] : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80';
            ?>
            <img src="<?= htmlspecialchars($foto_avatar); ?>" alt="Avatar" class="user-avatar">
            <div class="overflow-hidden">
                <div class="fw-bold text-white text-truncate"><?= htmlspecialchars($pelapor['namapelapor']); ?></div>
                <div class="small text-success text-truncate"><?= htmlspecialchars($pelapor['kelas'] ?? 'Siswa / Warga'); ?></div>
            </div>
        </div>

        <div class="nav flex-column">
            <a href="dashboardpelapor.php" class="nav-link-custom active"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
            <a href="lapor.php" class="nav-link-custom"><i class="fa-solid fa-pen-to-square"></i> Buat Laporan</a>
            <a href="riwayatpelaporan.php" class="nav-link-custom"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Laporan</a>
            <a href="profil.php" class="nav-link-custom"><i class="fa-solid fa-user-gear"></i> Profil Saya</a>
        </div>

        <div class="mt-auto pt-3 border-top border-secondary border-opacity-25">
            <a href="../auth/logout.php" class="nav-link-custom text-danger"><i class="fa-solid fa-right-from-bracket"></i> Keluar / Logout</a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="mb-4">
            <h2 class="fw-bold text-white mb-1">Selamat Datang, <?= htmlspecialchars($pelapor['namapelapor']); ?>! 👋</h2>
            <p class="small mb-0" style="color: var(--text-sub);">Pantau statistik dan status pengaduan kebersihan lingkungan Anda secara <strong>real-time</strong>.</p>
        </div>

        <!-- STATS CARD -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="glass-card p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small text-uppercase fw-bold text-muted mb-1" style="font-size: 0.75rem; letter-spacing: 0.8px;">Total Laporan Saya</div>
                        <h2 class="fw-bold text-white mb-0 display-4"><?= $total_laporan; ?></h2>
                        <div class="small mt-1 text-success"><i class="fa-solid fa-paper-plane me-1"></i> Laporan telah terkirim</div>
                    </div>
                    <div class="stat-icon-box"><i class="fa-solid fa-clipboard-list"></i></div>
                </div>
            </div>
        </div>

        <!-- QUICK ACTION BANNER -->
        <div class="glass-card p-4 p-md-5 mb-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-success bg-opacity-25 border border-success text-success px-3 py-2 rounded-pill mb-3">
                        <i class="fa-solid fa-bullhorn me-1"></i> Layanan Pengaduan Cepat
                    </span>
                    <h3 class="fw-bold text-white mb-2">Temukan Masalah Kebersihan di Sekolah?</h3>
                    <p class="mb-0 text-white opacity-75">
                        Menemukan sampah liar, toilet kotor, genangan air, atau fasilitas yang membutuhkan penanganan kebersihan? Laporkan sekarang agar segera dibersihkan oleh petugas.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="lapor.php" class="btn-shimmer"><i class="fa-solid fa-plus"></i> Buat Laporan Baru</a>
                </div>
            </div>
        </div>

        <!-- RECENT ACTIVITY FEED -->
        <div class="glass-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold text-white mb-0"><i class="fa-solid fa-history me-2 text-success"></i> Aktivitas Laporan Terbaru</h5>
                <a href="riwayatpelaporan.php" class="small text-success text-decoration-none fw-bold">Lihat Semua <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
            
            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th class="py-3 ps-4" width="70">ID</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3">Lokasi</th>
                            <th class="py-3 pe-4">Deskripsi Singkat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($q_recent && mysqli_num_rows($q_recent) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($q_recent)): ?>
                                <tr>
                                    <td class="ps-4 fw-bold" style="color: var(--emerald-glow);">
                                        #<?= $row['idpelaporan']; ?>
                                    </td>
                                    <td>
                                        <span class="category-chip">
                                            <?= htmlspecialchars($row['kategori'] ?? 'Umum'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="text-white">
                                            <i class="fa-solid fa-location-dot me-1 text-danger small"></i>
                                            <?= htmlspecialchars($row['lokasi'] ?? '-'); ?>
                                        </div>
                                    </td>
                                    <td class="pe-4 text-sub small" style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?= htmlspecialchars($row['deskripsilengkap']); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted small">Belum ada laporan yang dikirimkan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php include __DIR__ . '/../component/theme-toggle.php'; ?>
</body>
</html>