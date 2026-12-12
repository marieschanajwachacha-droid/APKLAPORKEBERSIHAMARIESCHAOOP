<?php
/**
 * ==============================================================================
 * APKLAPOR - PANEL PENGELOLA (DATA PELAPOR PRO ULTRA)
 * ==============================================================================
 * Modul          : Manajemen Data Pelaporan
 * Desain         : Emerald Dark Glassmorphism (High-Contrast Dark Green & Glow)
 * Framework      : Bootstrap 5.3 & FontAwesome 6.4.2
 * Kompatibel     : Handphone, Tablet, & Desktop Responsive
 * ==============================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../../../proses/koneksi.php";
require_once "../../../proses/session.php";
require_once "../../../proses/helper.php";

checkAdminOrPetugas();

$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
$isPetugas = ($_SESSION['role'] ?? '') === 'petugas';
$nama_admin = $_SESSION['namauser'] ?? $_SESSION['username'] ?? 'Pengelola';

// ==============================================================================
// PROSES HAPUS DATA PELAPORAN
// ==============================================================================
if (isset($_GET['action']) && $_GET['action'] === 'hapus' && isset($_GET['id'])) {
    if (!$isAdmin) {
        http_response_code(403);
        exit('Petugas tidak memiliki izin untuk menghapus laporan.');
    }

    $id_pelaporan = intval($_GET['id']);

    $cek_pk = mysqli_query($koneksi, "SHOW COLUMNS FROM pelaporan LIKE 'idpelaporan'");
    $primary_key = ($cek_pk && mysqli_num_rows($cek_pk) > 0) ? 'idpelaporan' : 'id';

    $query_hapus = "DELETE FROM pelaporan WHERE $primary_key = $id_pelaporan";
    if (mysqli_query($koneksi, $query_hapus)) {
        echo "<script>alert('Data pelaporan berhasil dihapus!'); window.location='index.php';</script>";
        exit;
    }

    echo "<script>alert('Gagal menghapus data: " . mysqli_error($koneksi) . "'); window.location='index.php';</script>";
    exit;
}

// Ambil data pelaporan beserta nama pelapor
$sql = "SELECT p.*, pl.namapelapor
        FROM pelaporan p
        LEFT JOIN pelapor pl ON p.idpelapor = pl.idpelapor
        ORDER BY p.idpelaporan DESC";
$result = mysqli_query($koneksi, $sql);
$total_pelaporan = $result ? mysqli_num_rows($result) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isPetugas ? 'Penanganan Laporan - Panel Petugas' : 'Data Pelaporan - Panel Pengelola'; ?></title>
    
    <!-- GOOGLE FONTS & STYLING LIBRARIES -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <?php if ($isPetugas): ?>
        <link rel="stylesheet" href="../../../assets/css/petugas-panel.css?v=<?= (int)(filemtime(__DIR__ . '/../../../assets/css/petugas-panel.css') ?: 1); ?>">
    <?php endif; ?>
    
    <!-- CUSTOM CSS EMERALD DARK GLASSMORPHISM -->
    <style>
        :root {
            --bg-dark: #011e17;
            --bg-card: rgba(4, 34, 26, 0.85);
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
            background: rgba(16, 185, 129, 0.15);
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
            min-width: 0;
            transition: margin 0.35s ease, padding 0.35s ease;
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
            width: 100%;
            min-width: 960px;
            table-layout: fixed;
            color: #ffffff !important;
            vertical-align: middle;
            margin-bottom: 0;
            background: transparent !important;
        }

        .custom-table th:nth-child(1),
        .custom-table td:nth-child(1) { width: 6%; }
        .custom-table th:nth-child(2),
        .custom-table td:nth-child(2) { width: 16%; }
        .custom-table th:nth-child(3),
        .custom-table td:nth-child(3) { width: 16%; }
        .custom-table th:nth-child(4),
        .custom-table td:nth-child(4) { width: 23%; }
        .custom-table th:nth-child(5),
        .custom-table td:nth-child(5) { width: 9%; }
        .custom-table th:nth-child(6),
        .custom-table td:nth-child(6) { width: 15%; }
        .custom-table th:nth-child(7),
        .custom-table td:nth-child(7) { width: 15%; }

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
            overflow-wrap: anywhere;
            background: transparent !important;
            color: #f1f5f9 !important;
        }

        .custom-table td:nth-child(1),
        .custom-table td:nth-child(5),
        .custom-table td:nth-child(6) {
            white-space: nowrap;
        }

        .actions-cell {
            white-space: nowrap;
        }

        .actions-group {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: nowrap;
            gap: 0.35rem;
        }

        .actions-group a {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            justify-content: center;
            padding: 0;
            border-radius: 0.7rem;
        }

        .actions-group a span {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        /* AVATAR & FOTO PROFIL */
        .pelapor-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--emerald-glow);
            box-shadow: 0 0 10px rgba(52, 211, 153, 0.4);
        }

        .avatar-initial {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 10px rgba(52, 211, 153, 0.4);
            border: 2px solid rgba(52, 211, 153, 0.5);
            flex-shrink: 0;
        }

        /* ACTION BUTTONS GLOW */
        .btn-action-edit {
            background: rgba(234, 179, 8, 0.15);
            border: 1px solid rgba(234, 179, 8, 0.4);
            color: #fde047;
            border-radius: 50rem;
            padding: 0.38rem 0.62rem;
            font-size: 0.76rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-action-edit:hover {
            background: #eab308;
            color: #000;
            box-shadow: 0 0 15px rgba(234, 179, 8, 0.5);
            transform: none;
        }

        .btn-action-delete {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #f87171;
            border-radius: 50rem;
            padding: 0.38rem 0.62rem;
            font-size: 0.76rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-action-delete:hover {
            background: #ef4444;
            color: #fff;
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.5);
            transform: none;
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

        @media (max-width: 576px) {
            .main-content {
                padding: 1rem !important;
            }

            .glass-card {
                padding: 1rem !important;
            }

            .top-header-bar {
                padding: 0.85rem 1rem;
                margin-bottom: 1.5rem;
            }
        }
    </style>
</head>
<body class="<?= $isPetugas ? 'petugas-panel' : ''; ?>">

    <!-- OVERLAY LAYAR KECIL (MOBILE) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <?php if ($isPetugas): ?>
        <?php include __DIR__ . '/../../component/user/sidebarpetugas.php'; ?>
    <?php else: ?>
    <!-- Navigasi sidebar admin. -->
    <div class="sidebar" id="appSidebar">
        <div>
            <!-- Branding Logo -->
            <a href="<?= $isPetugas ? '../dashboard/dashboardpetugas.php' : '../dashboard/dashboardadmin.php'; ?>" class="sidebar-brand text-decoration-none">
                <div style="background: rgba(16, 185, 129, 0.2); padding: 10px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid rgba(52, 211, 153, 0.3);">
                    <i class="fa-solid fa-broom-ball" style="color: var(--emerald-glow); font-size: 1.4rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white tracking-wide" style="font-size: 1.05rem; line-height: 1.2;">APKLAPOR</div>
                    <div class="small" style="font-size: 0.7rem; color: #a7f3d0; font-weight: 500;"><?= $isPetugas ? 'Panel Petugas' : 'Panel Pengelola'; ?></div>
                </div>
            </a>

            <div data-theme-toggle-slot class="px-2 mb-3"></div>
            <hr class="border-secondary opacity-25 mb-3">

            <div class="nav flex-column">
                <a href="<?= $isPetugas ? '../dashboard/dashboardpetugas.php' : '../dashboard/dashboardadmin.php'; ?>" class="nav-link-custom">
                    <i class="fa-solid fa-chart-line" style="width: 20px; text-align: center;"></i> Dashboard
                </a>
                <a href="../pelaporan/index.php" class="nav-link-custom active">
                    <i class="fa-solid fa-list-check" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> <?= $isPetugas ? 'Penanganan Laporan' : 'Data Pelaporan'; ?>
                </a>
                <?php if ($isAdmin): ?>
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
                <?php endif; ?>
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
    <?php endif; ?>

    <!-- KONTEN UTAMA HALAMAN -->
    <div class="main-content">
        
        <!-- HEADER TOP BAR -->
        <div class="top-header-bar">
            <div class="d-flex align-items-center gap-3">
                <?php if (!$isPetugas): ?>
                    <button class="btn btn-dark border-success text-success d-lg-none px-2.5 py-1.5 rounded-3 shadow-sm" onclick="toggleSidebar()">
                        <i class="fa-solid fa-bars fs-5"></i>
                    </button>
                <?php endif; ?>
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-success fs-5"></i>
                    <span class="fw-bold tracking-wide"><?= $isPetugas ? 'Panel Petugas' : 'Panel Pengelola'; ?></span>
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
                <i class="fa-solid fa-list-check me-2 text-success"></i> <?= $isPetugas ? 'Penanganan Laporan' : 'Data Pelaporan'; ?>
            </h2>
            <p class="small mb-0" style="color: var(--text-sub);">
                <?= $isPetugas ? 'Pilih laporan untuk memperbarui status dan catatan penanganan.' : 'Total ' . (int)$total_pelaporan . ' data pelaporan tersimpan di sistem.'; ?>
            </p>
        </div>

        <!-- KARTU TABEL DATA -->
        <div class="glass-card p-4">
            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <?php
                                $id_pelaporan = $row['idpelaporan'];
                                $nama_pelapor = $row['namapelapor'] ?? 'Masyarakat';
                                $status = $row['status'] ?? 'Pending';
                                $tanggal = $row['tanggal'] ? date('d-m-Y H:i', strtotime($row['tanggal'])) : '-';
                                ?>
                                <tr>
                                    <td class="fw-bold" style="color: var(--emerald-glow);">#<?= htmlspecialchars($id_pelaporan); ?></td>
                                    <td><?= htmlspecialchars($nama_pelapor); ?></td>
                                    <td><?= htmlspecialchars($row['kategori'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['lokasi'] ?? '-'); ?></td>
                                    <td>
                                        <span class="badge <?= strtolower($status) === 'selesai' ? 'bg-success' : (strtolower($status) === 'proses' ? 'bg-warning text-dark' : 'bg-secondary'); ?>">
                                            <?= htmlspecialchars($status); ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($tanggal); ?></td>
                                    <td class="actions-cell">
                                        <div class="actions-group">
                                        <a href="show.php?id=<?= $id_pelaporan; ?>" class="btn-action-edit" title="Detail" aria-label="Detail pelaporan">
                                            <i class="fa-solid fa-eye"></i> <span>Detail</span>
                                        </a>
                                        <?php if ($isAdmin): ?>
                                            <a href="edit.php?id=<?= $id_pelaporan; ?>" class="btn-action-edit" title="Edit" aria-label="Edit pelaporan">
                                                <i class="fa-solid fa-pen-to-square"></i> <span>Edit</span>
                                            </a>
                                            <a href="index.php?action=hapus&id=<?= $id_pelaporan; ?>" class="btn-action-delete" title="Hapus" aria-label="Hapus pelaporan" onclick="return confirm('Yakin ingin menghapus data pelaporan ini?')">
                                                <i class="fa-solid fa-trash"></i> <span>Hapus</span>
                                            </a>
                                        <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-list-check fs-1 mb-2 opacity-50 text-success"></i>
                                    <div>Belum ada data pelaporan.</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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

        console.info("APKLAPOR Pro Ultra Module Loaded Successfully: Data Pelaporan Active.");
    </script>

    <!-- BOOTSTRAP BUNDLE JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../../component/theme-toggle.php'; ?>
</body>
</html>