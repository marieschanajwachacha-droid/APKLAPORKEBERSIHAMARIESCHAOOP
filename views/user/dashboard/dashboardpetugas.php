<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../../proses/koneksi.php';
require_once __DIR__ . '/../../../proses/helper.php';

checkAdminOrPetugas();

$namaPetugas = $_SESSION['namauser'] ?? $_SESSION['username'] ?? 'Petugas';
$statusCounts = ['pending' => 0, 'diproses' => 0, 'selesai' => 0];
$statusResult = mysqli_query($koneksi, "SELECT LOWER(status) AS status_key, COUNT(*) AS total FROM pelaporan GROUP BY LOWER(status)");
if (!$statusResult) {
    error_log('Gagal mengambil ringkasan laporan petugas: ' . mysqli_error($koneksi));
    http_response_code(500);
    exit('Ringkasan laporan gagal dimuat.');
}
while ($row = mysqli_fetch_assoc($statusResult)) {
    $status = trim((string)$row['status_key']);
    if ($status === 'proses') {
        $status = 'diproses';
    }
    if (isset($statusCounts[$status])) {
        $statusCounts[$status] += (int)$row['total'];
    }
}

$latestReports = mysqli_query(
    $koneksi,
    "SELECT idpelaporan, kategori, lokasi, status, tanggal
     FROM pelaporan
     ORDER BY idpelaporan DESC
     LIMIT 5"
);
if (!$latestReports) {
    error_log('Gagal mengambil laporan terbaru petugas: ' . mysqli_error($koneksi));
    http_response_code(500);
    exit('Daftar laporan terbaru gagal dimuat.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - APKLAPOR</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../../../assets/css/petugas-panel.css?v=<?= (int)(filemtime(__DIR__ . '/../../../assets/css/petugas-panel.css') ?: 1); ?>">
    <style>
        :root {
            --bg-dark: #011e17;
            --bg-card: rgba(4, 34, 26, 0.88);
            --emerald-accent: #10b981;
            --emerald-glow: #34d399;
            --glass-border: rgba(52, 211, 153, 0.25);
            --text-sub: #cbd5e1;
        }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            background: var(--bg-dark);
            color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .main-content {
            width: calc(100% - 260px);
            min-width: 0;
            margin-left: 260px;
            padding: 2rem 2.5rem;
        }
        .top-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 2rem;
            padding: 1rem 1.5rem;
            border: 1px solid var(--glass-border);
            border-radius: 1.25rem;
            background: var(--bg-card);
            box-shadow: 0 15px 35px rgba(0, 0, 0, .22);
        }
        .panel-card {
            height: 100%;
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: 1.25rem;
            box-shadow: 0 16px 35px rgba(0, 0, 0, .18);
        }
        .stat-card { min-height: 138px; }
        .stat-icon {
            display: inline-flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(52, 211, 153, .25);
            border-radius: 12px;
            background: rgba(16, 185, 129, .12);
            color: var(--emerald-glow);
        }
        .muted { color: #a7c7bb; }
        .report-table {
            min-width: 680px;
            margin: 0;
            color: #f1f5f9;
            --bs-table-bg: transparent;
            --bs-table-color: #f1f5f9;
            --bs-table-hover-bg: rgba(16, 185, 129, .08);
            --bs-table-hover-color: #fff;
            border-color: rgba(52, 211, 153, .13);
        }
        .report-table thead th {
            padding: .95rem .85rem;
            background: rgba(16, 185, 129, .17);
            color: var(--emerald-glow);
            font-size: .76rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            white-space: nowrap;
            border-bottom: 1px solid var(--glass-border);
        }
        .report-table tbody td { padding: .9rem .85rem; vertical-align: middle; }
        .report-id { color: var(--emerald-glow); font-weight: 800; white-space: nowrap; }
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: .38rem .75rem;
            border: 1px solid transparent;
            border-radius: 50rem;
            font-size: .76rem;
            font-weight: 700;
            white-space: nowrap;
        }
        .status-pending { color: #fde047; background: rgba(234, 179, 8, .13); border-color: rgba(234, 179, 8, .3); }
        .status-diproses { color: #93c5fd; background: rgba(59, 130, 246, .13); border-color: rgba(59, 130, 246, .3); }
        .status-selesai { color: #34d399; background: rgba(16, 185, 129, .13); border-color: rgba(52, 211, 153, .3); }
        .btn-handle {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .45rem .8rem;
            border: 1px solid rgba(52, 211, 153, .5);
            border-radius: 50rem;
            color: var(--emerald-glow);
            font-size: .8rem;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: background .2s ease, color .2s ease;
        }
        .btn-handle:hover { background: #10b981; color: #fff; }
        @media (max-width: 767px) {
            .main-content { width: 100%; margin-left: 0; padding: 1.25rem 1rem; }
            .top-header-bar { margin-bottom: 1.4rem; padding: .85rem 1rem; }
        }
    </style>
</head>
<body class="petugas-panel">
    <?php include __DIR__ . '/../../component/user/sidebarpetugas.php'; ?>
    <main class="main-content">
        <header class="top-header-bar">
            <div class="d-flex align-items-center gap-3">
                <span class="stat-icon"><i class="fa-solid fa-shield-halved"></i></span>
                <div>
                    <div class="fw-bold">Panel Petugas</div>
                    <div class="small muted">Ruang kerja penanganan laporan</div>
                </div>
            </div>
            <span class="btn btn-sm btn-outline-success rounded-pill px-3">
                <i class="fa-solid fa-user me-1"></i><?= htmlspecialchars($namaPetugas); ?>
            </span>
        </header>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <span class="text-success fw-bold text-uppercase small">Dashboard</span>
                <h1 class="h2 fw-bold mt-1 mb-2">Halo, <?= htmlspecialchars($namaPetugas); ?></h1>
                <p class="muted mb-0">Pantau laporan dan lanjutkan penanganan.</p>
            </div>
            <a href="../pelaporan/index.php" class="btn btn-success rounded-pill px-4 py-2">
                <i class="fa-solid fa-clipboard-list me-2"></i>Buka Laporan
            </a>
        </div>

        <div class="row g-3 mb-4">
            <?php foreach (['pending' => ['Menunggu', 'fa-clock'], 'diproses' => ['Diproses', 'fa-spinner'], 'selesai' => ['Selesai', 'fa-circle-check']] as $key => [$label, $icon]): ?>
                <div class="col-md-4">
                    <div class="panel-card stat-card p-4">
                        <div class="d-flex align-items-start justify-content-between">
                            <div>
                                <div class="muted fw-semibold"><?= htmlspecialchars($label); ?></div>
                                <div class="display-5 fw-bold text-success mt-1"><?= $statusCounts[$key]; ?></div>
                                <div class="small muted">laporan</div>
                            </div>
                            <span class="stat-icon"><i class="fa-solid <?= htmlspecialchars($icon); ?>"></i></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <section class="panel-card p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">Laporan Terbaru</h2>
                    <p class="small muted mb-0">Pilih laporan untuk melihat detail dan memperbarui penanganan.</p>
                </div>
                <a href="../pelaporan/index.php" class="small text-success text-decoration-none fw-bold">Lihat semua <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle report-table">
                    <thead>
                        <tr><th>Nomor</th><th>Kategori</th><th>Lokasi</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($latestReports) > 0): ?>
                            <?php while ($report = mysqli_fetch_assoc($latestReports)): ?>
                                <?php
                                $statusText = trim((string)($report['status'] ?? 'Pending'));
                                $statusKey = strtolower($statusText);
                                if ($statusKey === 'proses') {
                                    $statusKey = 'diproses';
                                    $statusText = 'Diproses';
                                }
                                if (!in_array($statusKey, ['pending', 'diproses', 'selesai'], true)) {
                                    $statusKey = 'pending';
                                }
                                ?>
                                <tr>
                                    <td class="report-id">#<?= (int)$report['idpelaporan']; ?></td>
                                    <td><?= htmlspecialchars($report['kategori'] ?? 'Umum'); ?></td>
                                    <td><?= htmlspecialchars($report['lokasi'] ?? '-'); ?></td>
                                    <td><span class="status-badge status-<?= htmlspecialchars($statusKey); ?>"><?= htmlspecialchars($statusText); ?></span></td>
                                    <td class="small muted text-nowrap"><?= !empty($report['tanggal']) ? htmlspecialchars(date('d-m-Y H:i', strtotime($report['tanggal']))) : '-'; ?></td>
                                    <td><a class="btn-handle" href="../pelaporan/show.php?id=<?= (int)$report['idpelaporan']; ?>"><i class="fa-solid fa-eye"></i>Tangani</a></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center muted py-4">Belum ada laporan masuk.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
