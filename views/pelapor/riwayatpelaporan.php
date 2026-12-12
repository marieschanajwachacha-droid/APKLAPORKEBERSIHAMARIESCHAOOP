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

$page_title = "Riwayat Laporan Saya - Pelapor";
$idpelapor = $_SESSION['idpelapor'];

// Ambil data pelapor untuk sidebar
$query_pelapor = mysqli_query($koneksi, "SELECT * FROM pelapor WHERE idpelapor = $idpelapor");
$pelapor = mysqli_fetch_assoc($query_pelapor);

// Ambil riwayat laporan khusus pelapor yang sedang login
$query_riwayat = "SELECT * FROM pelaporan WHERE idpelapor = $idpelapor ORDER BY idpelaporan DESC";
$result_riwayat = mysqli_query($koneksi, $query_riwayat);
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

        html {
            min-height: 100%;
            overflow-y: auto;
            scrollbar-gutter: stable;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: clip;
            overflow-y: visible;
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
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
            position: sticky;
            top: 0;
            z-index: 10;
            height: 100vh;
            overflow-y: auto;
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
            width: auto;
            min-height: 100vh;
            min-width: 0;
            padding: 2.5rem;
        }

        @media (max-width: 992px) {
            body.history-page { grid-template-columns: minmax(0, 1fr); }
            body.history-page .sidebar { display: none; }
            .main-content { padding: 1.5rem; }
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

        /* TABEL GELAP BERKILAU */
        .custom-table {
            color: #ffffff !important;
            vertical-align: middle;
            margin-bottom: 0;
            background: transparent !important;
            table-layout: fixed;
            width: 100%;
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
            background: transparent !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            transition: none;
        }

        .custom-table td {
            padding: 1.15rem 1rem;
            font-size: 0.95rem;
            color: #f8fafc !important;
            background: transparent !important;
        }

        .img-thumb {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 0.5rem;
            border: 1px solid var(--glass-border);
        }

        .image-placeholder {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--emerald-glow);
            background: rgba(16, 185, 129, 0.08);
        }

        .avatar-placeholder {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 45px;
            color: var(--emerald-glow);
            background: rgba(16, 185, 129, 0.12);
            font-size: 1.15rem;
        }

        .category-chip {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #f1f5f9;
            padding: 0.35rem 0.9rem;
            border-radius: 50rem;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-status {
            padding: 0.45rem 1.1rem;
            border-radius: 50rem;
            font-weight: 700;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-status.selesai {
            background: rgba(16, 185, 129, 0.25);
            color: #34d399;
            border: 1px solid rgba(52, 211, 153, 0.5);
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.35);
        }

        .badge-status.proses {
            background: rgba(245, 158, 11, 0.25);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.5);
            box-shadow: 0 0 15px rgba(245, 158, 11, 0.35);
        }

        .badge-status.pending {
            background: rgba(239, 68, 68, 0.25);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.5);
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.35);
        }

        .btn-shimmer {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff !important;
            border: none;
            padding: 0.65rem 1.8rem;
            border-radius: 50rem;
            font-weight: 700;
            position: relative;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-shimmer:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.6), 0 0 20px rgba(52, 211, 153, 0.5);
        }
        /* Stabilkan sidebar agar tidak bergeser/getar saat hover atau scroll */
        *, *::before, *::after { box-sizing: border-box; }
        html { width: 100%; min-width: 0; }
        body { width: 100%; min-width: 0; }
        .sidebar {
            overflow-x: hidden;
            isolation: isolate;
        }
        .nav-link-custom {
            width: 100%;
            border: 1px solid transparent;
            transition: none;
            transform: none !important;
        }
        .main-content {
            width: auto;
            min-width: 0;
            min-height: 100vh;
            overflow: visible;
        }
        @media (max-width: 992px) {
            .main-content { width: auto; }
        }

        body.history-page::before,
        body.history-page::after {
            display: none;
        }

        body.history-page .sidebar,
        body.history-page .glass-card {
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }

        body.history-page .sidebar {
            box-sizing: border-box;
            width: 260px;
            min-width: 260px;
            position: sticky;
            top: 0;
            height: 100vh;
            transition: none !important;
        }

        body.history-page .sidebar-brand,
        body.history-page .user-profile-box,
        body.history-page .nav-link-custom {
            box-sizing: border-box;
            width: 100%;
            transform: none !important;
            transition: none !important;
            animation: none !important;
        }

        body.history-page .nav-link-custom,
        body.history-page .nav-link-custom:hover,
        body.history-page .nav-link-custom:focus,
        body.history-page .nav-link-custom.active {
            border: 1px solid transparent;
            outline-offset: 2px;
            box-shadow: none;
        }

        body.history-page .nav-link-custom:not(.active):hover,
        body.history-page .nav-link-custom:not(.active):focus {
            background: transparent;
            color: var(--text-sub);
        }

        body.history-page .nav-link-custom.active,
        body.history-page .nav-link-custom.active:hover,
        body.history-page .nav-link-custom.active:focus {
            background: rgba(16, 185, 129, 0.2);
            color: var(--emerald-glow);
            border-color: rgba(52, 211, 153, 0.3);
        }

        body.history-page *,
        body.history-page *::before,
        body.history-page *::after {
            animation: none !important;
            scroll-behavior: auto !important;
            transition: none !important;
            transform: none !important;
        }

        body.history-page .nav-link-custom:hover,
        body.history-page .nav-link-custom.active,
        body.history-page .btn-shimmer:hover {
            box-shadow: none;
        }

        html[data-theme="light"] body.history-page {
            --bg-dark: #f1f8f3;
            --bg-card: rgba(255, 255, 255, 0.94);
            --glass-border: rgba(5, 120, 74, 0.2);
            --text-main: #173c2d;
            --text-sub: #52675d;
            background: #f1f8f3;
            color: #173c2d;
        }

        html[data-theme="light"] body.history-page .sidebar {
            background: #e8f4ec;
            border-right-color: rgba(5, 120, 74, 0.18);
        }

        html[data-theme="light"] body.history-page .sidebar-brand,
        html[data-theme="light"] body.history-page .sidebar .text-white,
        html[data-theme="light"] body.history-page .main-content h2,
        html[data-theme="light"] body.history-page .custom-table td,
        html[data-theme="light"] body.history-page .category-chip {
            color: #173c2d !important;
        }

        html[data-theme="light"] body.history-page .nav-link-custom {
            color: #385b4b;
        }

        html[data-theme="light"] body.history-page .custom-table thead th {
            color: #087a51 !important;
            background: rgba(16, 185, 129, 0.12) !important;
        }

        html[data-theme="light"] body.history-page .custom-table tbody tr {
            border-bottom-color: rgba(23, 53, 43, 0.1);
        }

        html[data-theme="light"] body.history-page .category-chip {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(5, 150, 105, 0.2);
        }

        html[data-theme="light"] body.history-page .glass-card {
            border-color: rgba(5, 120, 74, 0.18);
            box-shadow: 0 18px 42px rgba(17, 64, 42, 0.1);
        }

        html[data-theme="light"] body.history-page .user-profile-box {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(5, 150, 105, 0.2);
        }
    </style>
    <?php include __DIR__ . '/../component/theme-toggle.php'; ?>
</head>
<body class="history-page">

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
                $foto_avatar = !empty($pelapor['Foto']) ? '../../assets/images/pelapor/' . $pelapor['Foto'] : '';
            ?>
            <?php if ($foto_avatar !== ''): ?>
                <img src="<?= htmlspecialchars($foto_avatar); ?>" alt="Avatar" class="user-avatar">
            <?php else: ?>
                <span class="user-avatar avatar-placeholder" aria-label="Foto profil tidak tersedia">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                </span>
            <?php endif; ?>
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
            <a href="riwayatpelaporan.php" class="nav-link-custom active">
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
            <h2 class="fw-bold text-white mb-1"><i class="fa-solid fa-clock-rotate-left me-2" style="color: var(--emerald-glow);"></i> Riwayat Laporan Saya</h2>
            <p class="small mb-0" style="color: var(--text-sub);">Daftar seluruh laporan kebersihan yang telah Anda kirimkan dan pantau status penanganannya.</p>
        </div>

        <!-- MAIN TABLE CONTAINER -->
        <div class="glass-card p-3 p-md-4">
            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th class="text-center" width="70">No</th>
                            <th class="text-center" width="90">Foto</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                </tr>
                    </thead>
                    <tbody>
                        <?php if ($result_riwayat && mysqli_num_rows($result_riwayat) > 0) : ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($result_riwayat)) : ?>
                                <tr>
                                    <td class="text-center fw-bold" style="color: var(--emerald-glow);">
                                        #<?= $no++; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($row['foto'])): ?>
                                            <img src="../../assets/images/laporan/<?= htmlspecialchars($row['foto']); ?>" alt="Foto" class="img-thumb" onerror="this.onerror=null; this.outerHTML='<span class=&quot;img-thumb image-placeholder&quot; aria-label=&quot;Foto tidak tersedia&quot;><i class=&quot;fa-regular fa-image&quot; aria-hidden=&quot;true&quot;></i></span>';">
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="category-chip">
                                            <i class="fa-solid fa-tag me-1 text-success small"></i>
                                            <?= htmlspecialchars($row['kategori'] ?? 'Umum'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-medium text-white">
                                            <i class="fa-solid fa-location-dot me-1 text-danger small"></i>
                                            <?= htmlspecialchars($row['lokasi'] ?? '-'); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-white small" style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            <?= htmlspecialchars($row['deskripsilengkap']); ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                            $status = strtolower($row['status'] ?? 'pending');
                                            if ($status == 'selesai') {
                                                echo '<span class="badge-status selesai"><i class="fa-solid fa-circle-check"></i> Selesai</span>';
                                            } elseif ($status == 'proses') {
                                                    echo '<span class="badge-status proses"><i class="fa-solid fa-hourglass-half"></i> Proses</span>';
                                            } else {
                                                echo '<span class="badge-status pending"><i class="fa-solid fa-clock"></i> Pending</span>';
                                            }
                                        ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="my-4">
                                        <i class="fa-solid fa-folder-open fs-1 mb-3 opacity-50" style="color: var(--emerald-glow);"></i>
                                        <h5 class="fw-bold text-white mb-1">Belum Ada Riwayat Laporan</h5>
                                        <p class="small mb-3" style="color: var(--text-sub);">Anda belum pernah mengirimkan laporan pengaduan kebersihan lingkungan.</p>
                                        <a href="lapor.php" class="btn-shimmer">
                                            <i class="fa-solid fa-plus"></i> Buat Laporan Sekarang
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>