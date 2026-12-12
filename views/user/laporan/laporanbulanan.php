<?php
/**
 * ==============================================================================
 * APKLAPOR - PANEL PENGELOLA (LAPORAN BULANAN PRO ULTRA EDITION)
 * ==============================================================================
 * Nama File      : laporanbulanan.php
 * Lokasi Modul   : views/user/laporan/laporanbulanan.php
 * Fungsi         : Rekapitulasi, Statistik, & Monitoring Pengaduan Bulanan
 * Desain         : Emerald Dark Glassmorphism dengan Format Cetak Nyaman di Mata & Tanda Tangan
 * Framework      : Bootstrap 5.3 & FontAwesome 6.4.2 & Google Fonts
 * Kompatibilitas : PHP 7.4+, 8.x & MySQL / MariaDB
 * ==============================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../../../proses/koneksi.php";
require_once "../../../proses/session.php";
require_once "../../../proses/helper.php";

checkAdminOnly();

$nama_admin = $_SESSION['nama'] ?? 'Mariescha';

// Tangkap filter bulan & tahun
$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Cek dan pastikan kolom tanggal ada di database
$cek_kolom = mysqli_query($koneksi, "SHOW COLUMNS FROM pelaporan LIKE 'tanggal'");
if (!$cek_kolom || mysqli_num_rows($cek_kolom) == 0) {
    mysqli_query($koneksi, "ALTER TABLE pelaporan ADD COLUMN tanggal DATE DEFAULT CURRENT_DATE");
}

// Query data berdasarkan bulan dan tahun
$sql = "SELECT * FROM pelaporan WHERE MONTH(tanggal) = '$bulan_filter' AND YEAR(tanggal) = '$tahun_filter' ORDER BY idpelaporan DESC";
$result = mysqli_query($koneksi, $sql);
$total_bulanan = $result ? mysqli_num_rows($result) : 0;

$sql_selesai = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelaporan WHERE MONTH(tanggal) = '$bulan_filter' AND YEAR(tanggal) = '$tahun_filter' AND status = 'Selesai'");
$data_selesai = $sql_selesai ? mysqli_fetch_assoc($sql_selesai)['total'] : 0;

$sql_proses = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelaporan WHERE MONTH(tanggal) = '$bulan_filter' AND YEAR(tanggal) = '$tahun_filter' AND status != 'Selesai'");
$data_proses = $sql_proses ? mysqli_fetch_assoc($sql_proses)['total'] : 0;

$array_bulan = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Laporan Bulanan - Panel Pengelola Pro</title>
    
    <!-- GOOGLE FONTS & STYLING LIBRARIES -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- CUSTOM CSS EMERALD DARK GLASSMORPHISM DENGAN OPTIMALISASI CETAK NYAMAN DI MATA -->
    <style>
        :root {
            --bg-dark: #011e17;
            --bg-card: rgba(4, 34, 26, 0.88);
            --emerald-accent: #10b981;
            --emerald-glow: #34d399;
            --glass-border: rgba(52, 211, 153, 0.3);
            --text-main: #ffffff;
            --text-sub: #cbd5e1;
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
            box-sizing: border-box;
            width: 260px;
            background: rgba(2, 38, 29, 0.98);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-right: 1px solid var(--glass-border);
            height: 100vh;
            height: 100dvh;
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            overflow-x: hidden;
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
            box-sizing: border-box;
            color: var(--text-sub);
            padding: 0.8rem 1rem;
            border-radius: 0.85rem;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
            margin-bottom: 0.4rem;
            transition: background 0.25s ease, color 0.25s ease;
        }

        .nav-link-custom:hover {
            background: rgba(16, 185, 129, 0.15);
            color: var(--emerald-glow);
            transform: none;
        }

        .nav-link-custom.active {
            background: linear-gradient(135deg, #10b981 0%, #047857 100%) !important;
            color: #ffffff !important;
            transform: none;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.4), 0 0 15px rgba(52, 211, 153, 0.5);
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

        /* STATS CARD DENGAN EFEK KILAU & CAHAYA NEON */
        .stat-card-glow {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 1.25rem;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3), 0 0 15px rgba(52, 211, 153, 0.15);
            position: relative;
            overflow: hidden;
            transition: all 0.35s ease;
        }
        .stat-card-glow::before {
            content: '';
            position: absolute;
            top: -50%; left: -50%; width: 200%; height: 200%;
            background: linear-gradient(60deg, transparent, rgba(52, 211, 153, 0.15), transparent);
            transform: rotate(45deg) translate(-100%, -100%);
            animation: shimmerEffect 4s infinite linear;
        }
        @keyframes shimmerEffect {
            0% { transform: rotate(45deg) translate(-100%, -100%); }
            100% { transform: rotate(45deg) translate(100%, 100%); }
        }
        .stat-card-glow:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 25px rgba(52, 211, 153, 0.5);
            border-color: var(--emerald-glow);
        }
        .stat-icon-glow {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.3) 0%, rgba(4, 120, 87, 0.4) 100%);
            border: 1px solid rgba(52, 211, 153, 0.6);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--emerald-glow);
            font-size: 1.5rem;
            box-shadow: 0 0 15px rgba(52, 211, 153, 0.3);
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

        /* FORM INPUT STYLING */
        .form-control, .form-select {
            background: rgba(1, 30, 23, 0.8) !important;
            border: 1px solid var(--glass-border) !important;
            color: #ffffff !important;
            border-radius: 0.85rem;
            padding: 0.75rem 1rem;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(1, 30, 23, 0.95) !important;
            border-color: var(--emerald-glow) !important;
            box-shadow: 0 0 20px rgba(52, 211, 153, 0.4);
            color: #ffffff !important;
        }
        .form-select option {
            background-color: #011e17;
            color: #ffffff;
        }

        /* TOMBOL BERKILAU (NEON GLOW BUTTON) */
        .btn-neon-glow {
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            border: 1px solid rgba(52, 211, 153, 0.6);
            color: #ffffff;
            border-radius: 50rem;
            padding: 0.75rem 1.75rem;
            font-weight: 700;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.4), 0 0 10px rgba(52, 211, 153, 0.3);
            transition: all 0.3s ease;
        }
        .btn-neon-glow:hover {
            background: linear-gradient(135deg, #34d399 0%, #059669 100%);
            box-shadow: 0 6px 25px rgba(52, 211, 153, 0.7), 0 0 20px rgba(16, 185, 129, 0.6);
            color: #fff;
            transform: translateY(-2px);
        }

        /* TABLE CUSTOM STYLING */
        .custom-table {
            color: #ffffff !important;
            vertical-align: middle;
            margin-bottom: 0;
            background: transparent !important;
        }

        .custom-table thead th {
            background: rgba(16, 185, 129, 0.2) !important;
            color: var(--emerald-glow) !important;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 1px;
            padding: 1.2rem 1rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .custom-table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            transition: all 0.2s ease;
        }

        .custom-table tbody tr:hover {
            background: rgba(16, 185, 129, 0.12) !important;
        }

        .custom-table td {
            padding: 1.15rem 1rem;
            font-size: 0.9rem;
            background: transparent !important;
            color: #f1f5f9 !important;
        }

        /* AREA TANDA TANGAN (HANYA MUNCUL SAAT DICETAK) */
        .print-signature {
            display: none;
        }

        /* PENGATURAN KHUSUS CETAK (PRINT FRIENDLY & NYAMAN DI MATA) */
        @media print {
            .sidebar, .top-header-bar, form, .no-print {
                display: none !important;
            }
            body {
                background-color: #ffffff !important;
                color: #000000 !important;
                display: block !important;
                font-size: 12pt;
            }
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 0 !important;
            }
            .glass-card {
                background: #ffffff !important;
                border: none !important;
                box-shadow: none !important;
                color: #000000 !important;
                padding: 0 !important;
            }
            .custom-table {
                color: #000000 !important;
                width: 100% !important;
                border-collapse: collapse !important;
            }
            .custom-table thead th {
                background: #f1f5f9 !important;
                color: #000000 !important;
                border: 1px solid #000 !important;
            }
            .custom-table td {
                color: #000000 !important;
                border: 1px solid #ddd !important;
            }
            h2, p {
                color: #000000 !important;
            }
            .print-signature {
                display: block !important;
                margin-top: 3rem;
                page-break-inside: avoid;
            }
        }

        /* MOBILE OVERLAY & RESPONSIVENESS */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1035;
            backdrop-filter: blur(4px);
        }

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

    <!-- OVERLAY LAYAR KECIL (MOBILE) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR UTAMA ADMIN -->
    <div class="sidebar no-print" id="appSidebar">
        <div>
            <!-- Branding Logo -->
            <a href="../dashboard/dashboardadmin.php" class="sidebar-brand text-decoration-none">
                <div style="background: rgba(16, 185, 129, 0.2); padding: 10px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid rgba(52, 211, 153, 0.3);">
                    <i class="fa-solid fa-broom-ball" style="color: var(--emerald-glow); font-size: 1.4rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white tracking-wide" style="font-size: 1.05rem; line-height: 1.2;">APKLAPOR</div>
                    <div class="small" style="font-size: 0.7rem; color: #a7f3d0; font-weight: 500;">Panel Pengelola</div>
                </div>
            </a>

            <hr class="border-secondary opacity-25 mb-3">

            <!-- Navigasi Menu Pengelola -->
            <div class="nav flex-column">
                <a href="../dashboard/dashboardadmin.php" class="nav-link-custom">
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

                <!-- Modul Laporan -->
                <div class="nav-section-title mt-2">MODUL LAPORAN</div>

                <a href="laporanharian.php" class="nav-link-custom">
                    <i class="fa-solid fa-calendar-day" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Laporan Harian
                </a>
                <a href="laporanbulanan.php" class="nav-link-custom active">
                    <i class="fa-solid fa-calendar-days" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Laporan Bulanan
                </a>
                <a href="laporantahunan.php" class="nav-link-custom">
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

    <!-- KONTEN UTAMA HALAMAN -->
    <div class="main-content">
        
        <!-- HEADER TOP BAR -->
        <div class="top-header-bar no-print">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-dark border-success text-success d-lg-none px-2.5 py-1.5 rounded-3 shadow-sm" onclick="toggleSidebar()">
                    <i class="fa-solid fa-bars fs-5"></i>
                </button>
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-success fs-5"></i>
                    <span class="fw-bold tracking-wide">Panel Pengelola</span>
                </div>
            </div>
            <div class="dropdown">
                <button class="btn btn-dark border-success text-success dropdown-toggle btn-sm px-3.5 py-2 rounded-pill shadow-sm d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-user-circle fs-6"></i> <span><?= htmlspecialchars($nama_admin); ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-dark bg-dark border-success shadow-lg mt-2">
                    <li><a class="dropdown-item text-danger py-2" href="../../../proses/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>

        <!-- HEADER TITLE -->
        <div class="mb-4">
            <h2 class="fw-bold text-white mb-1">
                <i class="fa-solid fa-calendar-days me-2 text-success"></i> Rekapitulasi Laporan Bulanan
            </h2>
            <p class="small mb-0" style="color: var(--text-sub);">
                Monitoring dan cetak rekapitulasi pengaduan kebersihan bulanan masyarakat secara komprehensif.
            </p>
        </div>

        <!-- FORM FILTER BULAN & TAHUN -->
        <div class="glass-card p-4 mb-4 no-print">
            <form method="GET" action="" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label text-sub small fw-bold">Pilih Bulan</label>
                    <select name="bulan" class="form-select">
                        <?php foreach ($array_bulan as $key => $nama_bln): ?>
                            <option value="<?= $key; ?>" <?= ($bulan_filter == $key) ? 'selected' : ''; ?>><?= $nama_bln; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-sub small fw-bold">Pilih Tahun (2024 - 2030)</label>
                    <select name="tahun" class="form-select">
                        <?php for ($thn = 2030; $thn >= 2024; $thn--): ?>
                            <option value="<?= $thn; ?>" <?= ($tahun_filter == $thn) ? 'selected' : ''; ?>><?= $thn; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-neon-glow flex-grow-1">
                        <i class="fa-solid fa-filter me-1"></i> Filter Data
                    </button>
                    <button type="button" onclick="window.print();" class="btn btn-outline-success rounded-pill px-4 fw-bold">
                        <i class="fa-solid fa-print me-1"></i> Cetak
                    </button>
                </div>
            </form>
        </div>

        <!-- KARTU STATISTIK RINGKASAN -->
        <div class="row g-4 mb-4 no-print">
            <div class="col-md-4">
                <div class="stat-card-glow">
                    <div class="stat-icon-glow"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div>
                        <div class="text-sub small fw-bold">Total Laporan Bulan Ini</div>
                        <div class="fs-4 fw-bold text-white"><?= intval($total_bulanan); ?> Data</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card-glow">
                    <div class="stat-icon-glow" style="color: #34d399;"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <div class="text-sub small fw-bold">Selesai Ditangani</div>
                        <div class="fs-4 fw-bold text-white"><?= intval($data_selesai); ?> Kasus</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card-glow">
                    <div class="stat-icon-glow" style="color: #fde047;"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    <div>
                        <div class="text-sub small fw-bold">Dalam Proses</div>
                        <div class="fs-4 fw-bold text-white"><?= intval($data_proses); ?> Kasus</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KARTU TABEL DATA REKAPITULASI -->
        <div class="glass-card p-4">
            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Pelapor / User</th>
                            <th>Kategori & Lokasi</th>
                            <th>Deskripsi Lengkap</th>
                            <th>Status & Tanggapan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): 
                                $id_pelaporan = $row['idpelaporan'] ?? 1;
                                $tgl_lap = $row['tanggal'] ?? date('Y-m-d');
                                $id_pelapor = $row['idpelapor'] ?? '-';
                                $id_user = $row['iduser'] ?? '-';
                                $deskripsi = $row['deskripsilengkap'] ?? '-';
                                $kategori = $row['kategori'] ?? '-';
                                $lokasi = $row['lokasi'] ?? '-';
                                $status = $row['status'] ?? 'Diproses';
                                $tanggapan = $row['tanggapan'] ?? '-';
                                $badge_bg = ($status == 'Selesai') ? 'bg-success' : 'bg-warning text-dark';
                            ?>
                                <tr>
                                    <td class="fw-bold" style="color: var(--emerald-glow);">#<?= htmlspecialchars($id_pelaporan); ?></td>
                                    <td>
                                        <span class="small text-white fw-semibold">
                                            <i class="fa-regular fa-calendar me-1 text-success"></i> <?= htmlspecialchars(date('d/m/Y', strtotime($tgl_lap))); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small text-white fw-bold">Pelapor ID: <?= htmlspecialchars($id_pelapor); ?></div>
                                        <div class="small text-sub">User ID: <?= htmlspecialchars($id_user); ?></div>
                                    </td>
                                    <td>
                                        <div class="small text-white fw-bold"><i class="fa-solid fa-tag me-1 text-success"></i> <?= htmlspecialchars($kategori); ?></div>
                                        <div class="small text-sub"><i class="fa-solid fa-location-dot me-1 text-danger"></i> <?= htmlspecialchars($lokasi); ?></div>
                                    </td>
                                    <td><span class="text-truncate d-inline-block" style="max-width: 220px;" title="<?= htmlspecialchars($deskripsi); ?>"><?= htmlspecialchars($deskripsi); ?></span></td>
                                    <td>
                                        <div class="mb-1"><span class="badge <?= $badge_bg; ?> px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.75rem;"><?= htmlspecialchars($status); ?></span></div>
                                        <div class="small text-sub" style="font-size: 0.78rem;"><?= htmlspecialchars($tanggapan); ?></div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-calendar-xmark fs-1 mb-2 opacity-50 text-success"></i>
                                    <div>Tidak ada data laporan untuk bulan dan tahun yang dipilih.</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- BAGIAN TANDA TANGAN ADMINISTRATOR (KHUSUS MUNCUL SAAT DICETAK) -->
            <div class="print-signature">
                <div class="row">
                    <div class="col-8"></div>
                    <div class="col-4 text-center">
                        <p class="mb-1">Mengetahui,</p>
                        <p class="fw-bold mb-5">Administrator Pengelola</p>
                        <div style="height: 50px;"></div>
                        <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($nama_admin); ?></p>
                        <p class="small text-muted">NIP. -</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- SCRIPT JAVASCRIPT PENDUKUNG -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        console.info("APKLAPOR Pro Ultra Module Loaded Successfully: Laporan Bulanan Print Friendly Active.");
    </script>

    <!-- BOOTSTRAP BUNDLE JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../../component/theme-toggle.php'; ?>
</body>
</html>