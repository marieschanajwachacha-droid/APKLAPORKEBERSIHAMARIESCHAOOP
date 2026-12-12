<?php
/**
 * ==============================================================================
 * APKLAPOR - PANEL PENGELOLA (EDIT DATA KATEGORI PRO ULTRA)
 * ==============================================================================
 * Modul          : Form Ubah / Edit Data Kategori Pengaduan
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

// Tangkap ID kategori dari URL
$id_kategori = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Proses update data jika form disubmit
if (isset($_POST['update_kategori'])) {
    $namakategori = mysqli_real_escape_string($koneksi, $_POST['namakategori']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi'] ?? '');

    // Update query mencakup kemungkinan kolom deskripsi jika ada di database
    $update_sql = "UPDATE kategori SET namakategori = '$namakategori'";
    
    // Cek apakah kolom deskripsi ada di tabel untuk menghindari error sql
    $cek_kolom = mysqli_query($koneksi, "SHOW COLUMNS FROM kategori LIKE 'deskripsi'");
    if ($cek_kolom && mysqli_num_rows($cek_kolom) > 0) {
        $update_sql .= ", deskripsi = '$deskripsi'";
    }
    
    $update_sql .= " WHERE idkategori = $id_kategori";

    if (mysqli_query($koneksi, $update_sql)) {
        echo "<script>alert('Data kategori berhasil diperbarui!'); window.location='index.php';</script>";
        exit;
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}

// Ambil data kategori berdasarkan ID
$sql = "SELECT * FROM kategori WHERE idkategori = $id_kategori";
$result = mysqli_query($koneksi, $sql);
$data = $result ? mysqli_fetch_assoc($result) : null;

if (!$data) {
    echo "<script>alert('Data kategori tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kategori - Panel Pengelola Pro</title>
    
    <!-- GOOGLE FONTS & STYLING LIBRARIES -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- CUSTOM CSS EMERALD DARK GLASSMORPHISM -->
    <style>
        :root {
            --bg-dark: #011e17;
            --bg-card: rgba(4, 34, 26, 0.88);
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

        /* FORM INPUT STYLING */
        .form-label {
            color: var(--emerald-glow) !important;
            font-weight: 700 !important;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        .form-control {
            background: rgba(1, 30, 23, 0.8) !important;
            border: 1px solid var(--glass-border) !important;
            color: #ffffff !important;
            border-radius: 0.85rem;
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
        }

        .form-control:focus {
            background: rgba(1, 30, 23, 0.95) !important;
            border-color: var(--emerald-glow) !important;
            box-shadow: 0 0 15px rgba(52, 211, 153, 0.35);
            color: #ffffff !important;
        }

        .input-group-text {
            background: rgba(16, 185, 129, 0.15) !important;
            border: 1px solid var(--glass-border) !important;
            color: var(--emerald-glow) !important;
            border-top-left-radius: 0.85rem !important;
            border-bottom-left-radius: 0.85rem !important;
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
                <a href="../user/index.php" class="nav-link-custom">
                    <i class="fa-solid fa-user-shield" style="width: 20px; text-align: center; color: var(--emerald-glow);"></i> Data User
                </a>
                <a href="index.php" class="nav-link-custom active">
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

        <!-- HEADER TITLE & KEMBALI -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h2 class="fw-bold text-white mb-1">
                    <i class="fa-solid fa-pen-to-square me-2 text-success"></i> Edit Data Kategori #<?= htmlspecialchars($data['idkategori']); ?>
                </h2>
                <p class="small mb-0" style="color: var(--text-sub);">
                    Perbarui informasi kategori pengaduan kebersihan sistem.
                </p>
            </div>
            <div>
                <a href="index.php" class="btn btn-outline-success btn-sm rounded-pill px-4 fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <!-- NOTIFIKASI ERROR JIKA ADA -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger bg-danger bg-opacity-25 border border-danger text-danger rounded-4 mb-4" role="alert">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <!-- KARTU FORM EDIT -->
        <div class="glass-card p-4 p-md-5">
            <form action="" method="POST">
                
                <div class="mb-4">
                    <label class="form-label">Nama Kategori</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-tag"></i></span>
                        <input type="text" name="namakategori" value="<?= htmlspecialchars($data['namakategori'] ?? $data['kategori'] ?? ''); ?>" class="form-control" required placeholder="Masukkan nama kategori...">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Deskripsi / Keterangan</label>
                    <div class="input-group">
                        <span class="input-group-text align-items-start pt-3"><i class="fa-solid fa-align-left"></i></span>
                        <textarea name="deskripsi" rows="4" class="form-control" placeholder="Tuliskan deskripsi kategori..."><?= htmlspecialchars($data['deskripsi'] ?? $data['keterangan'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2">
                    <a href="index.php" class="btn btn-dark border-secondary rounded-pill px-4 text-white-50 fw-bold">Batal</a>
                    <button type="submit" name="update_kategori" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Update Kategori
                    </button>
                </div>

            </form>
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

        console.info("APKLAPOR Pro Ultra Module Loaded Successfully: Edit Kategori Active.");
    </script>

    <!-- BOOTSTRAP BUNDLE JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../../component/theme-toggle.php'; ?>
</body>
</html>