<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../proses/koneksi.php';

$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$viewsPosition = strpos($scriptPath, '/views/');
$appBasePath = $viewsPosition === false
    ? rtrim(dirname($scriptPath), '/')
    : substr($scriptPath, 0, $viewsPosition);
$appBasePath = htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$laporan = null;
$databaseError = false;

if ($id !== false && $id !== null && $id > 0) {
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT p.*, pl.namapelapor
         FROM pelaporan p
         LEFT JOIN pelapor pl ON pl.idpelapor = p.idpelapor
         WHERE p.idpelaporan = ?
         LIMIT 1"
    );

    if ($stmt === false) {
        error_log('Gagal menyiapkan query detail laporan: ' . mysqli_error($koneksi));
        $databaseError = true;
    } elseif (!mysqli_stmt_bind_param($stmt, 'i', $id) || !mysqli_stmt_execute($stmt)) {
        error_log('Gagal mengambil detail laporan: ' . mysqli_stmt_error($stmt));
        $databaseError = true;
        mysqli_stmt_close($stmt);
    } else {
        $result = mysqli_stmt_get_result($stmt);
        $laporan = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);
    }
}

if ($databaseError) {
    http_response_code(500);
} elseif (!$laporan) {
    http_response_code($id ? 404 : 400);
}

$status = strtolower(trim($laporan['status'] ?? 'pending'));
$statusLabel = $laporan['status'] ?? 'Pending';
$statusClass = $status === 'selesai' ? 'status-selesai' : ($status === 'proses' || $status === 'diproses' ? 'status-proses' : 'status-menunggu');
$tanggal = !empty($laporan['tanggal']) ? strtotime($laporan['tanggal']) : false;
$namaPelapor = trim($laporan['namapelapor'] ?? '') ?: 'Tidak diketahui';
$kategori = $laporan['kategori'] ?? 'Umum';
$lokasi = $laporan['lokasi'] ?? '-';
$deskripsi = $laporan['deskripsilengkap'] ?? $laporan['keterangan'] ?? '-';
$tanggapan = trim((string)($laporan['tanggapan'] ?? ''));
$foto = !empty($laporan['foto']) ? basename($laporan['foto']) : '';
$fotoPath = __DIR__ . '/../../assets/images/pelaporan/' . $foto;
$fotoUrl = $appBasePath . '/assets/images/pelaporan/' . rawurlencode($foto);
$landingStylesheetVersion = filemtime(__DIR__ . '/../../assets/css/landing-theme.css') ?: 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan Kebersihan - APKLAPORKEBERSIHAN</title>
    <!-- CDN Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        document.documentElement.dataset.theme = localStorage.getItem('apklapor-theme') === 'light' ? 'light' : 'dark';
    </script>
    
    <style>
        :root {
            --bg-dark-grad: linear-gradient(135deg, #021f14 0%, #042f1d 50%, #064e3b 100%);
            --card-bg: rgba(255, 255, 255, 0.96);
            --accent-green: #34d399;
            --emerald-bright: #10b981;
            --text-main: #1f2937;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-dark-grad);
            color: #f3f4f6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-attachment: fixed;
        }

        /* NAVBAR MODERN DARK GREEN */
        .custom-navbar {
            background-color: rgba(2, 31, 20, 0.9) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(16, 185, 129, 0.15);
            padding: 0.85rem 1.5rem;
        }

        .active-nav {
            background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
            color: #ffffff !important;
            border-radius: 50rem;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .nav-link {
            color: #d1d5db !important;
            font-size: 0.95rem;
            padding: 0.5rem 1.2rem !important;
            transition: all 0.3s ease;
            border-radius: 50rem;
        }

        .nav-link:hover:not(.active-nav) {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.05);
        }

        /* HERO & CONTAINER SECTION */
        .hero-section {
            padding: 2.5rem 0 3rem 0;
        }

        /* TOMBOL KEMBALI MODERN */
        .btn-back {
            background: rgba(255, 255, 255, 0.1);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
            backdrop-filter: blur(5px);
            padding: 0.5rem 1.25rem;
            border-radius: 50rem;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-back:hover {
            background: rgba(16, 185, 129, 0.2);
            color: #ffffff;
            transform: translateX(-3px);
        }

        /* CARD DETAIL LAPORAN */
        .content-card {
            background: rgba(6, 44, 34, 0.88);
            color: #f8fafc;
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(52, 211, 153, 0.25);
        }

        /* BADGES STATUS & TANGGAL */
        .status-badge-menunggu {
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
            padding: 0.4rem 1rem;
            border-radius: 50rem;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .status-proses {
            background-color: #dbeafe;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .status-selesai {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .date-badge {
            color: #cbd5e1;
            font-size: 0.875rem;
            font-weight: 500;
        }

        /* INFO BOXES */
        .info-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(52, 211, 153, 0.2);
            border-radius: 1rem;
            padding: 1rem 1.25rem;
            transition: all 0.2s ease;
        }

        .info-box:hover {
            border-color: rgba(52, 211, 153, 0.4);
            background: rgba(16, 185, 129, 0.1);
        }

        .info-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #a7f3d0;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-weight: 700;
            color: #f8fafc;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* BINGKAI FOTO BUKTI */
        .image-frame {
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(52, 211, 153, 0.2);
            max-height: 480px;
            background-color: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-frame img {
            width: 100%;
            height: auto;
            max-height: 480px;
            object-fit: cover;
            display: block;
        }

        /* FOOTER */
        .footer {
            background-color: rgba(2, 31, 20, 0.95);
            border-top: 1px solid rgba(16, 185, 129, 0.15);
            color: #9ca3af;
            text-align: center;
            padding: 1.5rem;
            margin-top: auto;
            font-size: 0.875rem;
        }

        html:not([data-theme="light"]) .content-card h6 {
            color: #a7f3d0 !important;
        }

        html[data-theme="light"] body {
            background: linear-gradient(135deg, #f1f8f3 0%, #e8f5ed 50%, #f7fcf8 100%);
            color: #173c2d;
        }

        html[data-theme="light"] .custom-navbar {
            background-color: rgba(232, 244, 236, 0.96) !important;
            border-bottom-color: rgba(5, 120, 74, 0.18);
        }

        html[data-theme="light"] .custom-navbar .navbar-brand .text-white,
        html[data-theme="light"] .custom-navbar .nav-link:not(.active-nav) {
            color: #173c2d !important;
        }

        html[data-theme="light"] .custom-navbar .navbar-brand > div:last-child > div:last-child {
            color: #08734d !important;
        }

        html[data-theme="light"] .custom-navbar .navbar-toggler-icon {
            filter: invert(1);
        }

        html[data-theme="light"] .content-card {
            background: rgba(255, 255, 255, 0.96);
            color: #173c2d;
            border-color: rgba(5, 120, 74, 0.16);
            box-shadow: 0 20px 40px rgba(19, 73, 46, 0.12);
        }

        html[data-theme="light"] .content-card h2,
        html[data-theme="light"] .content-card h6 {
            color: #064e3b !important;
        }

        html[data-theme="light"] .info-box {
            background: #f7fbf8;
            border-color: #d7e8dd;
        }

        html[data-theme="light"] .info-box:hover {
            background: #eff8f2;
            border-color: #b7d9c4;
        }

        html[data-theme="light"] .info-label {
            color: #52675d;
        }

        html[data-theme="light"] .info-value {
            color: #173c2d;
        }

        html[data-theme="light"] .btn-back {
            background: rgba(255, 255, 255, 0.75);
            color: #08734d;
            border-color: rgba(5, 150, 105, 0.3);
        }

        html[data-theme="light"] .btn-back:hover {
            background: #d7f2e5;
            color: #064e3b;
        }

        html[data-theme="light"] .footer {
            background-color: rgba(232, 244, 236, 0.96);
            border-top-color: rgba(5, 120, 74, 0.18);
            color: #52675d;
        }

        html[data-theme="light"] .image-frame {
            background-color: #f1f8f3;
            border-color: #d7e8dd;
        }

        @media (max-width: 575.98px) {
            #themeToggle .theme-toggle-label {
                display: none;
            }
        }
    </style>
    <link rel="stylesheet" href="<?= $appBasePath; ?>/assets/css/landing-theme.css?v=<?= (int) $landingStylesheetVersion; ?>">
</head>
<body>

    <!-- NAVBAR SHARED WITH PUBLIC LANDING PAGES -->
    <?php include __DIR__ . '/../component/tamu/navbar.php'; ?>

    <!-- CONTENT AREA -->
    <div class="container my-5 py-3 flex-grow-1 hero-section">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                
                <!-- TOMBOL KEMBALI -->
                <div class="mb-4">
                    <a href="<?= $appBasePath; ?>/daftarlaporan.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Laporan
                    </a>
                </div>

                <!-- CARD DETAIL UTAMA -->
                <?php if ($databaseError): ?>
                    <div class="content-card">
                        <div class="alert alert-danger mb-0" role="alert">
                            Detail laporan gagal dimuat. Silakan coba kembali.
                        </div>
                    </div>
                <?php elseif (!$laporan): ?>
                    <div class="content-card">
                        <div class="alert alert-warning mb-0" role="alert">
                            Laporan tidak ditemukan atau tautannya tidak valid.
                        </div>
                    </div>
                <?php else: ?>
                <div class="content-card">
                    
                    <!-- HEADER: STATUS & TANGGAL -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 pb-3 border-bottom">
                        <div>
                            <span class="status-badge-menunggu <?= htmlspecialchars($statusClass); ?> d-inline-flex align-items-center gap-2">
                                <i class="fa-solid <?= $status === 'selesai' ? 'fa-circle-check' : ($status === 'proses' || $status === 'diproses' ? 'fa-spinner' : 'fa-clock'); ?>"></i> STATUS: <?= htmlspecialchars(strtoupper($statusLabel)); ?>
                            </span>
                        </div>
                        <div class="date-badge d-flex align-items-center gap-2">
                            <i class="fa-regular fa-calendar-alt text-muted"></i>
                            <?= $tanggal ? htmlspecialchars(date('d F Y - H:i', $tanggal)) . ' WIB' : 'Tanggal tidak tersedia'; ?>
                        </div>
                    </div>

                    <!-- JUDUL LAPORAN -->
                    <h2 class="fw-extrabold mb-4" style="color: var(--accent-green); font-weight: 800;">
                        Laporan #<?= htmlspecialchars((string) $laporan['idpelaporan']); ?>
                    </h2>

                    <!-- INFO RINGKASAN (PELAPOR, KATEGORI, LOKASI) -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="info-box">
                                <div class="info-label">Pelapor</div>
                                <div class="info-value">
                                    <i class="fa-solid fa-user text-success fs-6"></i> <?= htmlspecialchars($namaPelapor); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box">
                                <div class="info-label">Kategori</div>
                                <div class="info-value">
                                    <i class="fa-solid fa-tags text-success fs-6"></i> <?= htmlspecialchars($kategori); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box">
                                <div class="info-label">Titik Lokasi</div>
                                <div class="info-value">
                                    <i class="fa-solid fa-location-dot text-danger fs-6"></i> <?= htmlspecialchars($lokasi); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                            <i class="fa-solid fa-align-left text-success"></i> Deskripsi Laporan
                        </h6>
                        <div class="info-box"><?= nl2br(htmlspecialchars($deskripsi)); ?></div>
                    </div>

                    <?php if ($tanggapan !== ''): ?>
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                                <i class="fa-solid fa-comment-dots text-success"></i> Tanggapan Petugas
                            </h6>
                            <div class="info-box"><?= nl2br(htmlspecialchars($tanggapan)); ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- BUKTI FOTO LAPORAN -->
                    <div class="mb-2">
                        <h6 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                            <i class="fa-solid fa-image text-success"></i> Bukti Foto Laporan
                        </h6>
                        <div class="image-frame">
                            <?php if ($foto !== '' && is_file($fotoPath)): ?>
                                <img src="<?= htmlspecialchars($fotoUrl); ?>" alt="Bukti foto laporan #<?= htmlspecialchars((string) $laporan['idpelaporan']); ?>">
                            <?php else: ?>
                                <p class="text-muted mb-0 p-4">Tidak ada foto bukti untuk laporan ini.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        &copy; 2026 <strong>Apk Lapor Kebersihan</strong> SMKN 1 Karang Baru | Public Access
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>