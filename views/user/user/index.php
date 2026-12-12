<?php
/**
 * ==============================================================================
 * APKLAPOR - PANEL PENGELOLA (DATA USER PRO ULTRA)
 * ==============================================================================
 * Modul          : Manajemen Akun Administrator & Pengguna Sistem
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

checkAdminOnly();

$nama_admin = $_SESSION['nama'] ?? 'mariescha';

// ==============================================================================
// PROSES HAPUS DATA USER DENGAN PENGAMAN
// ==============================================================================
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    $id_user = intval($_GET['id']);
    
    // Cek agar admin yang sedang login tidak menghapus akunnya sendiri
    if ($id_user == ($_SESSION['iduser'] ?? $_SESSION['id'] ?? 0)) {
        echo "<script>alert('Gagal! Anda tidak dapat menghapus akun yang sedang digunakan saat ini.'); window.location='index.php';</script>";
        exit;
    }

    $query_hapus = "DELETE FROM user WHERE iduser = $id_user OR id = $id_user";
    if (mysqli_query($koneksi, $query_hapus)) {
        echo "<script>alert('Data user berhasil dihapus dari sistem!'); window.location='index.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($koneksi) . "'); window.location='index.php';</script>";
        exit;
    }
}

// Query mengambil data user
$sql = "SELECT * FROM user ORDER BY iduser DESC";
$result = mysqli_query($koneksi, $sql);
if (!$result) {
    // Jika tabel menggunakan 'id' alih-alih 'iduser'
    $sql = "SELECT * FROM user ORDER BY id DESC";
    $result = mysqli_query($koneksi, $sql);
}
$total_user = $result ? mysqli_num_rows($result) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User - Panel Pengelola Pro</title>
    
    <!-- GOOGLE FONTS & STYLING LIBRARIES -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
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

        /* AVATAR INISIAL */
        .avatar-initial {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 10px rgba(52, 211, 153, 0.4);
            border: 1px solid rgba(52, 211, 153, 0.5);
            flex-shrink: 0;
        }

        /* ACTION BUTTONS GLOW */
        .btn-action-edit {
            background: rgba(234, 179, 8, 0.15);
            border: 1px solid rgba(234, 179, 8, 0.4);
            color: #fde047;
            border-radius: 50rem;
            padding: 0.4rem 0.9rem;
            font-size: 0.82rem;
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
            transform: translateY(-2px);
        }

        .btn-action-delete {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #f87171;
            border-radius: 50rem;
            padding: 0.4rem 0.9rem;
            font-size: 0.82rem;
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
            transform: translateY(-2px);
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
    <div class="sidebar" id="appSidebar">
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
                <a href="index.php" class="nav-link-custom active">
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

    <!-- KONTEN UTAMA HALAMAN -->
    <div class="main-content">
        
        <!-- HEADER TOP BAR -->
        <div class="top-header-bar">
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
                <i class="fa-solid fa-user-shield me-2 text-success"></i> Data User (Pengelola Sistem)
            </h2>
            <p class="small mb-0" style="color: var(--text-sub);">
                Kelola informasi akun administrator dan petugas yang memiliki akses ke panel pengelola.
            </p>
        </div>

        <!-- KARTU TABEL DATA -->
        <div class="glass-card p-4">
            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Role / Level</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): 
                                // Deteksi fleksibel nama kolom database untuk ID dan Nama
                                $id_val = $row['iduser'] ?? $row['id'] ?? 1;
                                $nama_lengkap = $row['namalengkap'] ?? $row['nama_lengkap'] ?? $row['nama'] ?? $row['username'] ?? 'User';
                                $username = $row['username'] ?? '-';
                                $role = $row['role'] ?? $row['level'] ?? 'pelapor';
                                
                                // Ambil huruf pertama untuk avatar inisial
                                $inisial = strtoupper(substr($nama_lengkap, 0, 1));
                            ?>
                                <tr>
                                    <td class="fw-bold" style="color: var(--emerald-glow);">#<?= htmlspecialchars($id_val); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-initial"><?= htmlspecialchars($inisial); ?></div>
                                            <span class="fw-semibold text-white"><?= htmlspecialchars($nama_lengkap); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-sub"><?= htmlspecialchars($username); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success bg-opacity-25 text-success border border-success px-3 py-1 rounded-pill fw-bold text-uppercase" style="font-size: 0.75rem;">
                                            <?= htmlspecialchars($role); ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="edit.php?id=<?= $id_val; ?>" class="btn-action-edit me-1">
                                            <i class="fa-solid fa-pen-to-square"></i> <span>Edit</span>
                                        </a>
                                        <a href="index.php?action=hapus&id=<?= $id_val; ?>" class="btn-action-delete" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                            <i class="fa-solid fa-trash"></i> <span>Hapus</span>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-users-slash fs-1 mb-2 opacity-50 text-success"></i>
                                    <div>Belum ada data user terdaftar.</div>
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

        console.info("APKLAPOR Pro Ultra Module Loaded Successfully: Data User Active.");
    </script>

    <!-- BOOTSTRAP BUNDLE JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../../component/theme-toggle.php'; ?>
</body>
</html>