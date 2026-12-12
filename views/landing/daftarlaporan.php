<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi database dengan jalur __DIR__
require_once __DIR__ . '/../../proses/koneksi.php';

$page_title = "Riwayat Laporan - SMKN 1 Karang Baru";

// Include Header & Navbar Publik
if (file_exists(__DIR__ . '/../component/header.php')) {
    include __DIR__ . '/../component/header.php';
}
// Logika Pencarian
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$query = "SELECT l.idpelaporan, pl.namapelapor, l.kategori AS nama_kategori,
                 l.lokasi AS nama_lokasi, l.status
          FROM pelaporan l
          LEFT JOIN pelapor pl ON pl.idpelapor = l.idpelapor";

if (!empty($search)) {
    $search_escaped = mysqli_real_escape_string($koneksi, $search);
    $query .= " WHERE l.kategori LIKE '%$search_escaped%' 
               OR l.lokasi LIKE '%$search_escaped%' 
               OR l.deskripsilengkap LIKE '%$search_escaped%'
               OR pl.namapelapor LIKE '%$search_escaped%'";
}

$query .= " ORDER BY l.idpelaporan DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title); ?></title>
    
    <!-- FONTS & ICONS -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script>
        document.documentElement.dataset.theme = localStorage.getItem('apklapor-theme') === 'light' ? 'light' : 'dark';
    </script>
    
    <!-- STYLES WITH NEON LIGHTING & DARK GLASSMORPHISM -->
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
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        /* LIGHTING ORBS BACKGROUND */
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

        .badge-glow {
            background: rgba(16, 185, 129, 0.15);
            color: var(--emerald-glow);
            border: 1px solid rgba(52, 211, 153, 0.35);
            padding: 0.5rem 1.2rem;
            border-radius: 50rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
        }

        /* GLASS CARD DENGAN HIGH CONTRAST */
        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--emerald-glow), transparent);
            opacity: 0.9;
        }

        .search-container {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 50rem;
            padding: 6px 8px 6px 20px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .search-container:focus-within {
            border-color: var(--emerald-glow);
            box-shadow: 0 0 25px rgba(52, 211, 153, 0.4);
            background: rgba(255, 255, 255, 0.15);
        }

        .search-input {
            background: transparent;
            border: none;
            color: #ffffff !important;
            font-size: 0.95rem;
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .search-input:focus {
            box-shadow: none;
            outline: none;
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

        /* TABEL GELAP BERKILAU */
        .custom-table {
            color: #ffffff !important;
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
            background: transparent !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }

        .custom-table tbody tr:hover {
            background: rgba(16, 185, 129, 0.15) !important;
            box-shadow: inset 4px 0 0 var(--emerald-glow);
        }

        .custom-table td {
            padding: 1.15rem 1rem;
            font-size: 0.95rem;
            color: #f8fafc !important;
            background: transparent !important;
        }

        /* BADGE STATUS DENGAN NEON GLOW */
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

        .category-chip {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #f1f5f9;
            padding: 0.35rem 0.9rem;
            border-radius: 50rem;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .btn-action-detail {
            border: 1px solid var(--emerald-glow);
            color: var(--emerald-glow) !important;
            border-radius: 50rem;
            padding: 0.4rem 1.2rem;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(16, 185, 129, 0.1);
        }

        .btn-action-detail:hover {
            background: var(--emerald-accent) !important;
            color: #ffffff !important;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.6);
            border-color: var(--emerald-accent);
        }

        footer {
            margin-top: auto;
            border-top: 1px solid rgba(52, 211, 153, 0.15);
            background: rgba(2, 44, 34, 0.9);
            backdrop-filter: blur(10px);
        }
    </style>
    <link rel="stylesheet" href="<?= htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8'); ?>/assets/css/landing-theme.css">
</head>
<body>
    <?php
    if (file_exists(__DIR__ . '/../component/tamu/navbar.php')) {
        include __DIR__ . '/../component/tamu/navbar.php';
    }
    ?>

    <div class="container my-5 py-3 flex-grow-1">
        
        <!-- HEADER & SEARCH SECTION -->
        <div class="row align-items-center mb-5 g-4">
            <div class="col-lg-6">
                <span class="badge-glow mb-3">
                    <i class="fa-solid fa-list-check"></i>                     RIWAYAT LAPORAN
                </span>
                <h2 class="fw-bold text-white mb-2 display-6">
                    Riwayat Laporan Kebersihan
                </h2>
                <p class="mb-0" style="color: var(--text-sub);">
                    Pantau laporan dan progres penanganan kebersihan lingkungan.
                </p>
            </div>

            <div class="col-lg-6">
                <form action="daftarlaporan.php" method="GET">
                    <div class="search-container d-flex align-items-center">
                        <i class="fa-solid fa-magnifying-glass ms-2 text-success me-2 fs-5"></i>
                        <input type="text" name="q" value="<?= htmlspecialchars($search); ?>" class="form-control search-input flex-grow-1" placeholder="Cari nama pelapor, lokasi, kategori, atau deskripsi...">
                        <button type="submit" class="btn-shimmer ms-2">
                            <span>Cari</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MAIN TABLE CONTAINER -->
        <div class="glass-card p-3 p-md-4">
            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th class="text-center" width="80">Nomor</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="130">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0) : ?>
                            <?php $nomorLaporan = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                                <tr>
                                    <td class="text-center fw-bold fs-6" style="color: var(--emerald-glow);">
                                        <?= $nomorLaporan++; ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-white fs-6">
                                            <?= htmlspecialchars(trim($row['namapelapor'] ?? '') ?: 'Tidak diketahui'); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="category-chip">
                                            <i class="fa-solid fa-tag me-1 text-success small"></i>
                                            <?= htmlspecialchars(!empty($row['nama_kategori']) ? $row['nama_kategori'] : 'Umum'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-medium text-white">
                                            <i class="fa-solid fa-location-dot me-1 text-danger small"></i>
                                            <?= htmlspecialchars(!empty($row['nama_lokasi']) ? $row['nama_lokasi'] : '-'); ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                            $status = strtolower($row['status'] ?? 'pending');
                                            if ($status == 'selesai') {
                                                echo '<span class="badge-status selesai"><i class="fa-solid fa-circle-check"></i> Selesai</span>';
                                            } elseif ($status == 'proses') {
                                                echo '<span class="badge-status proses"><i class="fa-solid fa-spinner fa-spin"></i> Proses</span>';
                                            } else {
                                                echo '<span class="badge-status pending"><i class="fa-solid fa-clock"></i> Pending</span>';
                                            }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="detillaporan.php?id=<?= $row['idpelaporan']; ?>" class="btn-action-detail">
                                            <span>Detail</span>
                                            <i class="fa-solid fa-chevron-right small"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="my-4">
                                        <i class="fa-solid fa-folder-open fs-1 mb-3 opacity-50" style="color: var(--emerald-glow);"></i>
                                        <h5 class="fw-bold text-white mb-1">Data Laporan Tidak Ditemukan</h5>
                                        <p class="small mb-0" style="color: var(--text-sub);">
                                            <?= !empty($search) ? 'Tidak ada hasil yang cocok dengan kata kunci pencarian Anda.' : 'Belum ada laporan pengaduan kebersihan yang tercatat.'; ?>
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- FOOTER -->
    <footer class="py-4 text-center">
        <div class="container">
            <p class="mb-0 small text-white opacity-75">
                &copy; 2026 <strong>APKLAPORKEBERSIHAN</strong> SMKN 1 Karang Baru. All Rights Reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>