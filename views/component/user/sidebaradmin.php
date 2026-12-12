<?php
// Deteksi direktori/halaman aktif untuk penandaan menu secara dinamis
$current_uri = $_SERVER['REQUEST_URI'];
?>
<!-- SIDEBAR ADMIN REDESIGN (EMERALD DARK GLASSMORPHISM) -->
<div class="sidebar" id="appSidebar" style="width: 260px; background: rgba(2, 38, 29, 0.98); backdrop-filter: blur(15px); border-right: 1px solid rgba(52, 211, 153, 0.2); height: 100vh; padding: 1.5rem 1rem; display: flex; flex-direction: column; justify-content: space-between; position: fixed; top: 0; left: 0; z-index: 1040; overflow-y: auto; transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);">
    <div>
        <!-- Branding Logo Sidebar -->
        <a href="../dashboard/dashboardadmin.php" class="sidebar-brand text-decoration-none d-flex align-items-center gap-3 mb-4" style="padding: 0 0.5rem;">
            <div style="background: rgba(16, 185, 129, 0.2); padding: 10px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid rgba(52, 211, 153, 0.3);">
                <i class="fa-solid fa-broom-ball" style="color: #34d399; font-size: 1.4rem;"></i>
            </div>
            <div>
                <div class="fw-bold text-white tracking-wide" style="font-size: 1.05rem; line-height: 1.2;">APKLAPOR</div>
                <div class="small" style="font-size: 0.7rem; color: #a7f3d0; font-weight: 500;">Panel Pengelola</div>
            </div>
            <?php include __DIR__ . '/../theme-toggle.php'; ?>
        </a>

        <hr class="border-secondary opacity-25 mb-3">

        <!-- Menu Navigasi -->
        <div class="nav flex-column gap-1">
            <a href="../dashboard/dashboardadmin.php" class="nav-link-custom <?php echo strpos($current_uri, 'dashboard') !== false ? 'active' : ''; ?>">
                <i class="fa-solid fa-chart-line" style="width: 20px; text-align: center;"></i> Dashboard
            </a>
            <a href="../pelaporan/index.php" class="nav-link-custom <?php echo strpos($current_uri, 'pelaporan') !== false ? 'active' : ''; ?>">
                <i class="fa-solid fa-list-check" style="width: 20px; text-align: center; color: #34d399;"></i> Data Pelaporan
            </a>
            <a href="../pelapor/index.php" class="nav-link-custom <?php echo strpos($current_uri, 'pelapor') !== false ? 'active' : ''; ?>">
                <i class="fa-solid fa-users" style="width: 20px; text-align: center; color: #34d399;"></i> Data Pelapor
            </a>
            <a href="../user/index.php" class="nav-link-custom <?php echo strpos($current_uri, 'user') !== false && strpos($current_uri, 'dashboard') === false ? 'active' : ''; ?>">
                <i class="fa-solid fa-user-shield" style="width: 20px; text-align: center; color: #34d399;"></i> Data User
            </a>
            <a href="../kategori/index.php" class="nav-link-custom <?php echo strpos($current_uri, 'kategori') !== false ? 'active' : ''; ?>">
                <i class="fa-solid fa-tags" style="width: 20px; text-align: center; color: #34d399;"></i> Data Kategori
            </a>
            <a href="../lokasi/index.php" class="nav-link-custom <?php echo strpos($current_uri, 'lokasi') !== false ? 'active' : ''; ?>">
                <i class="fa-solid fa-location-dot" style="width: 20px; text-align: center; color: #34d399;"></i> Data Lokasi
            </a>
            
           <!-- Modul Laporan dengan Sub-menu -->
            <div class="mt-3 mb-1 text-uppercase px-3 text-success fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Modul Laporan</div>
            <a href="../laporan/laporanharian.php" class="nav-link-custom <?php echo strpos($current_uri, 'laporanharian') !== false ? 'active' : ''; ?>">
                <i class="fa-solid fa-calendar-day" style="width: 20px; text-align: center; color: #34d399;"></i> Laporan Harian
            </a>
            <a href="../laporan/laporanbulanan.php" class="nav-link-custom <?php echo strpos($current_uri, 'laporanbulanan') !== false ? 'active' : ''; ?>">
                <i class="fa-solid fa-calendar-days" style="width: 20px; text-align: center; color: #34d399;"></i> Laporan Bulanan
            </a>
            <a href="../laporan/laporantahunan.php" class="nav-link-custom <?php echo strpos($current_uri, 'laporantahunan') !== false ? 'active' : ''; ?>">
                <i class="fa-solid fa-calendar" style="width: 20px; text-align: center; color: #34d399;"></i> Laporan Tahunan
            </a>

    <div class="pb-2 pt-3 border-top border-secondary border-opacity-25">
        <a href="../../landing/home.php" class="nav-link-custom text-white-50">
            <i class="fa-solid fa-globe" style="width: 20px; text-align: center; color: #34d399;"></i> Lihat Website
        </a>
        <a href="../../../proses/logout.php" class="nav-link-custom text-danger">
            <i class="fa-solid fa-right-from-bracket" style="width: 20px; text-align: center;"></i> Keluar / Logout
        </a>
    </div>
</div>

<style>
.nav-link-custom {
    color: #94a3b8;
    padding: 0.8rem 1rem;
    border-radius: 0.85rem;
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.4rem;
    transition: all 0.25s ease;
}
.nav-link-custom:hover {
    background: rgba(16, 185, 129, 0.12);
    color: #34d399;
    transform: translateX(4px);
}
.nav-link-custom.active {
    background: linear-gradient(135deg, #10b981 0%, #047857 100%) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}
</style>