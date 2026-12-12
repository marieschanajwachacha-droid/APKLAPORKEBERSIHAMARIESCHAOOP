<aside class="petugas-sidebar">
    <div class="petugas-sidebar__content">
        <a href="../dashboard/dashboardpetugas.php" class="petugas-sidebar__brand d-flex align-items-center gap-3 px-2 mb-4 mt-1 text-decoration-none">
            <span style="display:inline-flex;width:46px;height:46px;align-items:center;justify-content:center;border:1px solid rgba(52,211,153,.3);border-radius:12px;background:rgba(16,185,129,.14);color:#34d399;"><i class="fa-solid fa-broom-ball"></i></span>
            <span>
                <span class="d-block fw-bold text-white">APKLAPOR</span>
                <span class="d-block small text-success">Panel Petugas</span>
            </span>
        </a>
        <div data-theme-toggle-slot class="petugas-sidebar__theme-slot"></div>
        <?php include __DIR__ . '/../theme-toggle.php'; ?>
        <hr class="petugas-sidebar__divider">
        <nav class="petugas-sidebar__nav" aria-label="Navigasi petugas">
            <a href="../dashboard/dashboardpetugas.php" class="petugas-sidebar__link <?= basename($_SERVER['SCRIPT_NAME'] ?? '') === 'dashboardpetugas.php' ? 'active' : ''; ?>" <?= basename($_SERVER['SCRIPT_NAME'] ?? '') === 'dashboardpetugas.php' ? 'aria-current="page"' : ''; ?>><i class="fa-solid fa-chart-pie"></i>Dashboard</a>
            <a href="../pelaporan/index.php" class="petugas-sidebar__link <?= basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php' && strpos($_SERVER['SCRIPT_NAME'] ?? '', '/pelaporan/') !== false ? 'active' : ''; ?>" <?= basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php' && strpos($_SERVER['SCRIPT_NAME'] ?? '', '/pelaporan/') !== false ? 'aria-current="page"' : ''; ?>><i class="fa-solid fa-clipboard-list"></i>Penanganan Laporan</a>
        </nav>
    </div>
    <div class="petugas-sidebar__footer">
        <a href="../../landing/home.php" class="petugas-sidebar__footer-link">
            <i class="fa-solid fa-globe"></i><span>Lihat Website</span>
        </a>
        <a href="../../auth/logout.php" class="petugas-sidebar__footer-link petugas-sidebar__logout">
            <i class="fa-solid fa-right-from-bracket"></i><span>Keluar / Logout</span>
        </a>
    </div>
</aside>