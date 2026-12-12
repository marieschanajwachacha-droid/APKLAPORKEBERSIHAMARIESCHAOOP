<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../../../proses/koneksi.php";
require_once "../../../proses/session.php";
require_once "../../../proses/helper.php";

if (($_SESSION['role'] ?? '') === 'petugas') {
    header('Location: dashboardpetugas.php');
    exit;
}

checkAdminOnly();

$nama_admin = $_SESSION['nama'] ?? 'mariescha';

// Hitung total statistik untuk dashboard
$total_pelaporan = (int)(mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelaporan"))['total'] ?? 0);
$total_pelapor = (int)(mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelapor"))['total'] ?? 0);
$total_user = (int)(mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM user"))['total'] ?? 0);
$total_lokasi = (int)(mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM lokasi"))['total'] ?? 0);

// Ringkasan status laporan
$status_counts = ['pending' => 0, 'diproses' => 0, 'selesai' => 0];
$result_status = mysqli_query($koneksi, "SELECT LOWER(status) AS status_key, COUNT(*) AS total FROM pelaporan GROUP BY LOWER(status)");
if ($result_status) {
    while ($status_row = mysqli_fetch_assoc($result_status)) {
        $key = strtolower(trim((string)$status_row['status_key']));
        if ($key === 'proses') $key = 'diproses';
        if (isset($status_counts[$key])) {
            $status_counts[$key] = (int)$status_row['total'];
        } else if ($key !== '') {
            $status_counts['pending'] += (int)$status_row['total'];
        }
    }
}

// Tren laporan berdasarkan bulan pada tahun berjalan
$chart_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$chart_values = array_fill(0, 12, 0);
$current_year = (int)date('Y');
$result_bulanan = mysqli_query($koneksi, "SELECT MONTH(tanggal) AS bulan, COUNT(*) AS total FROM pelaporan WHERE YEAR(tanggal) = $current_year GROUP BY MONTH(tanggal)");
if ($result_bulanan) {
    while ($bulan_row = mysqli_fetch_assoc($result_bulanan)) {
        $index = (int)$bulan_row['bulan'] - 1;
        if ($index >= 0 && $index < 12) $chart_values[$index] = (int)$bulan_row['total'];
    }
}

// Ambil data pelaporan terbaru
$sql_terbaru = "SELECT p.idpelaporan, p.deskripsilengkap, p.kategori, p.lokasi, p.status, pl.namapelapor,
                       k.namakategori, l.namalokasi
                FROM pelaporan p
                LEFT JOIN pelapor pl ON p.idpelapor = pl.idpelapor
                LEFT JOIN kategori k ON p.idkategori = k.idkategori
                LEFT JOIN lokasi l ON p.idlokasi = l.idlokasi
                ORDER BY p.idpelaporan DESC LIMIT 5";
$result_terbaru = mysqli_query($koneksi, $sql_terbaru);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Pro - APKLAPOR</title>
    
    <!-- FONTS, BOOTSTRAP, FONT-AWESOME & CHART.JS -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- STYLES EMERALD DARK GLASSMORPHISM & NEON GLOW -->
    <style>
        :root {
            --bg-dark: #011e17;
            --bg-card: rgba(4, 34, 26, 0.85);
            --emerald-accent: #10b981;
            --emerald-glow: #34d399;
            --glass-border: rgba(52, 211, 153, 0.2);
            --text-main: #ffffff;
            --text-sub: #94a3b8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            margin: 0;
        }

        /* SIDEBAR MODERN ULTRA GLOWING */
        .sidebar {
            width: 260px;
            background: rgba(2, 38, 29, 0.98);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-right: 1px solid var(--glass-border);
            height: 100vh;
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            overflow-y: auto;
            transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(52, 211, 153, 0.3);
            border-radius: 10px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            margin-bottom: 1.5rem;
            padding: 0 0.5rem;
        }

        .nav-section-title {
            color: var(--emerald-glow);
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 0.8rem 1rem 0.4rem 1rem;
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
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link-custom:hover {
            background: rgba(16, 185, 129, 0.12);
            color: var(--emerald-glow);
            transform: translateX(4px);
        }

        .nav-link-custom.active {
            background: linear-gradient(135deg, #10b981 0%, #047857 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.4), 0 0 10px rgba(52, 211, 153, 0.3);
        }

        /* MAIN CONTENT AREA */
        .main-content {
            margin-left: 260px;
            flex-grow: 1;
            padding: 2.5rem;
            width: calc(100% - 260px);
            transition: all 0.35s ease;
        }

        /* TOP HEADER BAR */
        .top-header-bar {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 1.25rem;
            padding: 1rem 1.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }

        /* STATS CARD WITH HOVER GLOW */
        .stat-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(52, 211, 153, 0.4);
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.2);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--emerald-glow), transparent);
        }

        /* GLASS CARD CONTAINER */
        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            position: relative;
            overflow: hidden;
        }

        /* TABLE CUSTOM STYLING */
        .custom-table {
            color: #ffffff !important;
            vertical-align: middle;
            margin-bottom: 0;
            background: transparent !important;
        }

        .custom-table thead th {
            background: rgba(16, 185, 129, 0.18) !important;
            color: var(--emerald-glow) !important;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 1px;
            padding: 1.2rem 1rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .custom-table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: background-color 0.2s ease;
        }

        .custom-table tbody tr:hover {
            background: rgba(16, 185, 129, 0.1) !important;
        }

        .custom-table td {
            padding: 1.15rem 1rem;
            font-size: 0.9rem;
            background: transparent !important;
            color: #f1f5f9 !important;
        }

        .category-chip {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #e2e8f0;
            padding: 0.35rem 0.85rem;
            border-radius: 50rem;
            font-size: 0.78rem;
            font-weight: 500;
        }

        /* LIVE TICKER BANNER */
        .live-ticker {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid var(--glass-border);
            border-radius: 1rem;
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 2rem;
            box-shadow: inset 0 0 15px rgba(52, 211, 153, 0.1);
        }

        /* MOBILE OVERLAY */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1035;
            backdrop-filter: blur(4px);
        }

        /* RESPONSIVE DESIGN FOR HANDPHONE & TABLET (<= 992px) */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .sidebar-overlay.show {
                display: block;
            }
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 1.25rem !important;
            }
        }
    </style>
</head>
<body>

    <!-- OVERLAY MOBILE -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR PERSIS SEPERTI GAMBAR DENGAN MODUL LAPORAN -->
    <div class="sidebar" id="appSidebar">
        <div>
            <!-- Branding Logo Sidebar -->
            <a href="dashboardadmin.php" class="sidebar-brand text-decoration-none">
                <div style="background: rgba(16, 185, 129, 0.2); padding: 10px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid rgba(52, 211, 153, 0.3);">
                    <i class="fa-solid fa-broom-ball" style="color: var(--emerald-glow); font-size: 1.4rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white tracking-wide" style="font-size: 1.05rem; line-height: 1.2;">APKLAPOR</div>
                    <div class="small" style="font-size: 0.7rem; color: #a7f3d0; font-weight: 500;">Panel Pengelola</div>
                </div>
            </a>

            <hr class="border-secondary opacity-25 mb-3">

            <!-- Menu Navigasi Utama -->
            <div class="nav flex-column">
                <a href="dashboardadmin.php" class="nav-link-custom active">
                    <i class="fa-solid fa-chart-line" style="width: 20px; text-align: center;"></i> Dashboard
                </a>
                <a href="../pelaporan/index.php" class="nav-link-custom">
                    <i class="fa-solid fa-list-check" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Data Pelaporan
                </a>
                <a href="../pelapor/index.php" class="nav-link-custom">
                    <i class="fa-solid fa-users" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Data Pelapor
                </a>
                <a href="../user/index.php" class="nav-link-custom">
                    <i class="fa-solid fa-user-shield" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Data User
                </a>
                <a href="../kategori/index.php" class="nav-link-custom">
                    <i class="fa-solid fa-tags" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Data Kategori
                </a>
                <a href="../lokasi/index.php" class="nav-link-custom">
                    <i class="fa-solid fa-location-dot" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Data Lokasi
                </a>

                <!-- Header & Sub-menu Modul Laporan (Sesuai Gambar) -->
                <div class="nav-section-title mt-2">MODUL LAPORAN</div>

                <a href="../laporan/laporanharian.php" class="nav-link-custom">
                    <i class="fa-solid fa-calendar-day" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Laporan Harian
                </a>
                <a href="../laporan/laporanbulanan.php" class="nav-link-custom">
                    <i class="fa-solid fa-calendar-days" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Laporan Bulanan
                </a>
                <a href="../laporan/laporantahunan.php" class="nav-link-custom">
                    <i class="fa-solid fa-calendar" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Laporan Tahunan
                </a>
            </div>
        </div>

        <div class="pb-2 pt-3 border-top border-secondary border-opacity-25">
            <a href="../../landing/home.php" class="nav-link-custom text-white-50">
                <i class="fa-solid fa-globe" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Lihat Website
            </a>
            <a href="../../../proses/logout.php" class="nav-link-custom text-danger">
                <i class="fa-solid fa-right-from-bracket" style="width: 20px; text-align: center;"></i> Keluar / Logout
            </a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        
        <!-- TOP BAR HEADER -->
        <div class="top-header-bar">
            <div class="d-flex align-items-center gap-3">
                <!-- Tombol Hamburger untuk Mobile -->
                <button class="btn btn-dark border-success text-success d-lg-none px-2.5 py-1.5 rounded-3 shadow-sm" onclick="toggleSidebar()">
                    <i class="fa-solid fa-bars fs-5"></i>
                </button>
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-success fs-5"></i>
                    <span class="fw-bold tracking-wide">Panel Pengelola Pro</span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-success btn-sm rounded-pill px-3 d-none d-md-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#quickActionModal">
                    <i class="fa-solid fa-bolt"></i> Quick Actions
                </button>
                <div class="dropdown">
                    <button class="btn btn-dark border-success text-success dropdown-toggle btn-sm px-3.5 py-2 rounded-pill shadow-sm d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-user-circle fs-6"></i> <span><?= htmlspecialchars($nama_admin); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark bg-dark border-success shadow-lg mt-2">
                        <li><a class="dropdown-item text-danger py-2" href="../../../proses/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- TICKER STATUS REALTIME -->
        <div class="live-ticker">
            <span class="badge bg-success text-dark fw-bold rounded-pill px-3 py-1.5"><i class="fa-solid fa-signal me-1"></i> LIVE MONITOR</span>
            <marquee class="small text-white-50 fw-semibold m-0">Sistem APKLAPOR Berjalan Normal • Total <?= $total_pelaporan; ?> Laporan Masuk • Respons Cepat Petugas Kebersihan Aktif 24/7</marquee>
        </div>

        <!-- WELCOME BANNER -->
        <div class="mb-4">
            <h2 class="fw-bold text-white mb-1">
                Dashboard Pengelola, <?= htmlspecialchars($nama_admin); ?>! 👋
            </h2>
            <p class="small mb-0" style="color: var(--text-sub);">
                Kelola data laporan kebersihan lingkungan dengan cepat, akurat, dan transparan.
            </p>
        </div>

        <!-- STATS GRID -->
        <div class="row g-4 mb-4">
            <!-- Pelaporan -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="text-muted small text-uppercase fw-bold mb-1" style="color: var(--text-sub) !important; font-size: 0.75rem;">Total Pelaporan</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="fw-bold mb-0 text-white"><?= $total_pelaporan; ?></h3>
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(16, 185, 129, 0.15); color: var(--emerald-glow);">
                            <i class="fa-solid fa-clipboard-list fs-4"></i>
                        </div>
                    </div>
                    <a href="../pelaporan/index.php" class="small text-decoration-none mt-3 d-block fw-semibold" style="color: var(--emerald-glow);">
                        Lihat Pengaduan <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <!-- Pelapor -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="text-muted small text-uppercase fw-bold mb-1" style="color: var(--text-sub) !important; font-size: 0.75rem;">Total Pelapor</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="fw-bold mb-0 text-white"><?= $total_pelapor; ?></h3>
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(16, 185, 129, 0.15); color: var(--emerald-glow);">
                            <i class="fa-solid fa-users fs-4"></i>
                        </div>
                    </div>
                    <a href="../pelapor/index.php" class="small text-decoration-none mt-3 d-block fw-semibold" style="color: var(--emerald-glow);">
                        Pengguna aktif <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <!-- User / Petugas -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="text-muted small text-uppercase fw-bold mb-1" style="color: var(--text-sub) !important; font-size: 0.75rem;">Total User</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="fw-bold mb-0 text-white"><?= $total_user; ?></h3>
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(16, 185, 129, 0.15); color: var(--emerald-glow);">
                            <i class="fa-solid fa-user-shield fs-4"></i>
                        </div>
                    </div>
                    <a href="../user/index.php" class="small text-decoration-none mt-3 d-block fw-semibold" style="color: var(--emerald-glow);">
                        Admin / Petugas <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <!-- Lokasi -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="text-muted small text-uppercase fw-bold mb-1" style="color: var(--text-sub) !important; font-size: 0.75rem;">Total Lokasi</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="fw-bold mb-0 text-white"><?= $total_lokasi; ?></h3>
                        <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" style="background: rgba(16, 185, 129, 0.15); color: var(--emerald-glow);">
                            <i class="fa-solid fa-location-dot fs-4"></i>
                        </div>
                    </div>
                    <a href="../lokasi/index.php" class="small text-decoration-none mt-3 d-block fw-semibold" style="color: var(--emerald-glow);">
                        Titik area <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- FITUR TERBARU: GRAFIK TREN & ANALISIS WIDGET -->
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="glass-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-white m-0">
                            <i class="fa-solid fa-chart-area me-2" style="color: var(--emerald-glow);"></i>Grafik Tren Pengaduan Kebersihan
                        </h6>
                        <span class="badge bg-dark border border-success text-success small">Tahun <?= $current_year; ?></span>
                    </div>
                    <div style="height: 250px; position: relative;">
                        <canvas id="reportChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="glass-card p-4 h-100">
                    <h6 class="fw-bold text-white mb-4">
                        <i class="fa-solid fa-chart-pie me-2" style="color: var(--emerald-glow);"></i>Status Penanganan
                    </h6>
                    <?php
                    $status_items = [
                        ['label' => 'Menunggu', 'value' => $status_counts['pending'], 'color' => '#94a3b8'],
                        ['label' => 'Diproses', 'value' => $status_counts['diproses'], 'color' => '#fbbf24'],
                        ['label' => 'Selesai', 'value' => $status_counts['selesai'], 'color' => '#34d399'],
                    ];
                    ?>
                    <div class="d-grid gap-3">
                        <?php foreach ($status_items as $item):
                            $percentage = $total_pelaporan > 0 ? round(($item['value'] / $total_pelaporan) * 100) : 0;
                        ?>
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-white-50"><span class="status-dot me-2" style="background: <?= $item['color']; ?>;"></span><?= $item['label']; ?></span>
                                <strong class="text-white"><?= $item['value']; ?> <small class="text-white-50">(<?= $percentage; ?>%)</small></strong>
                            </div>
                            <div class="progress status-progress">
                                <div class="progress-bar" role="progressbar" style="width: <?= $percentage; ?>%; background: <?= $item['color']; ?>;"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- RECENT TABLE CONTAINER -->
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-white mb-0">
                    <i class="fa-solid fa-clock-rotate-left me-2 text-success"></i> Laporan Kebersihan Terbaru
                </h5>
                <a href="../pelaporan/index.php" class="small text-decoration-none fw-bold" style="color: var(--emerald-glow);">
                    Kelola Semua <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Deskripsi Singkat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result_terbaru && mysqli_num_rows($result_terbaru) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result_terbaru)): ?>
                                <tr>
                                    <td class="fw-bold" style="color: var(--emerald-glow);">#<?= htmlspecialchars($row['idpelaporan']); ?></td>
                                    <td><i class="fa-solid fa-user me-1 text-success small"></i> <?= htmlspecialchars($row['namapelapor'] ?? 'Masyarakat'); ?></td>
                                    <td><span class="category-chip"><?= htmlspecialchars($row['namakategori'] ?? $row['kategori'] ?? 'Umum'); ?></span></td>
                                    <td><i class="fa-solid fa-location-dot me-1 text-danger small"></i> <?= htmlspecialchars($row['namalokasi'] ?? $row['lokasi'] ?? '-'); ?></td>
                                    <td><?php
                                        $status = strtolower(trim((string)($row['status'] ?? 'Pending')));
                                        $statusClass = $status === 'selesai' ? 'bg-success' : ($status === 'diproses' || $status === 'proses' ? 'bg-warning text-dark' : 'bg-secondary');
                                    ?><span class="badge <?= $statusClass; ?> rounded-pill px-3 py-2"><?= htmlspecialchars($row['status'] ?? 'Pending'); ?></span></td>
                                    <td class="text-truncate" style="max-width: 250px;"><?= htmlspecialchars($row['deskripsilengkap'] ?? '-'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <div>Belum ada data pelaporan terbaru.</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- QUICK ACTION MODAL -->
    <div class="modal fade" id="quickActionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-success rounded-4">
                <div class="modal-header border-secondary border-opacity-25">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-bolt text-success me-2"></i>Akses Cepat Pengelola</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="d-grid gap-2">
                        <a href="../laporan/laporanharian.php" class="btn btn-outline-success text-start py-2.5 rounded-3"><i class="fa-solid fa-calendar-day me-2"></i> Cetak Laporan Harian</a>
                        <a href="../laporan/laporanbulanan.php" class="btn btn-outline-success text-start py-2.5 rounded-3"><i class="fa-solid fa-calendar-days me-2"></i> Cetak Laporan Bulanan</a>
                        <a href="../laporan/laporantahunan.php" class="btn btn-outline-success text-start py-2.5 rounded-3"><i class="fa-solid fa-calendar me-2"></i> Cetak Laporan Tahunan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT TOGGLE SIDEBAR MOBILE & CHART INITIALIZATION -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        // Inisialisasi Chart Tren Laporan Kebersihan
        const ctx = document.getElementById('reportChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($chart_labels, JSON_UNESCAPED_UNICODE); ?>,
                datasets: [{
                    label: 'Pengaduan Masuk',
                    data: <?= json_encode($chart_values); ?>,
                    borderColor: '#34d399',
                    backgroundColor: 'rgba(52, 211, 153, 0.15)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#94a3b8' }, grid: { display: false } },
                    y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255, 255, 255, 0.05)' } }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php include __DIR__ . '/../../component/theme-toggle.php'; ?>
</body>
</html>