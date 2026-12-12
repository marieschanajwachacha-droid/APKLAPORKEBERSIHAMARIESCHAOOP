<?php
// views/component/tamu/navbar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar sticky-top">
    <div class="container-fluid px-4">
        
        <!-- BRAND LOGO -->
        <a class="navbar-brand d-flex align-items-center gap-2 me-auto" href="home.php">
            <div class="d-flex align-items-center justify-content-center rounded-3 text-white shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%); width: 42px; height: 42px;">
                <i class="fa-solid fa-broom fs-5"></i>
            </div>
            <div>
                <div class="fw-bold text-white lh-1" style="font-size: 1.1rem; letter-spacing: 0.5px;">APKLAPORKEBERSIHAN</div>
                <div class="mt-1" style="font-size: 0.75rem; color: #34d399 !important;">Portal Kebersihan Lingkungan</div>
            </div>
        </a>

        <!-- TOGGLE MOBILE -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU NAVIGASI PUBLIK -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center gap-2 mb-3 mb-lg-0 me-3">
                
                <li class="nav-item">
                    <a class="nav-link fw-semibold d-flex align-items-center gap-2 <?= ($current_page == 'home.php') ? 'active-nav' : ''; ?>" href="home.php">
                        <i class="fa-solid fa-house"></i> Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold d-flex align-items-center gap-2 <?= ($current_page == 'daftarlaporan.php' || $current_page == 'detillaporan.php') ? 'active-nav' : ''; ?>" href="daftarlaporan.php">
                        <i class="fa-solid fa-file-lines"></i> Laporan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold d-flex align-items-center gap-2 <?= ($current_page == 'tentang.php') ? 'active-nav' : ''; ?>" href="tentang.php">
                        <i class="fa-solid fa-circle-info"></i> Tentang
                    </a>
                </li>

            </ul>

            <!-- TOMBOL LOGIN -->
            <div class="d-flex align-items-center gap-2">
                <button
                    type="button"
                    class="btn btn-outline-light btn-sm theme-toggle"
                    id="themeToggle"
                    aria-label="Aktifkan mode terang"
                    aria-pressed="false"
                    title="Ganti mode warna"
                >
                    <i class="fa-solid fa-sun" aria-hidden="true"></i>
                    <span class="theme-toggle-label">Mode terang</span>
                </button>
                <a href="/7PHPLAPORKEBERSIHA-OOP/loginpelapor.php" class="btn btn-outline-light btn-sm fw-semibold px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2" style="font-size: 0.85rem; border-color: rgba(255,255,255,0.3);">
                    <i class="fa-solid fa-user text-success"></i> Login Pelapor
                </a>
                <a href="/7PHPLAPORKEBERSIHA-OOP/loginuser.php" class="btn btn-sm fw-semibold px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2 shadow-sm text-white" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none; font-size: 0.85rem;">
                    <i class="fa-solid fa-right-to-bracket"></i> Login User
                </a>
            </div>
        </div>

    </div>
</nav>
<script>
    (() => {
        const toggle = document.getElementById('themeToggle');
        if (!toggle) {
            return;
        }

        const icon = toggle.querySelector('i');
        const label = toggle.querySelector('.theme-toggle-label');
        const updateControl = () => {
            const isLight = document.documentElement.dataset.theme === 'light';
            icon.className = isLight ? 'fa-solid fa-moon' : 'fa-solid fa-sun';
            label.textContent = isLight ? 'Mode gelap' : 'Mode terang';
            toggle.setAttribute('aria-label', isLight ? 'Aktifkan mode gelap' : 'Aktifkan mode terang');
            toggle.setAttribute('aria-pressed', String(isLight));
        };

        updateControl();
        toggle.addEventListener('click', () => {
            const nextTheme = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
            document.documentElement.dataset.theme = nextTheme;
            localStorage.setItem('apklapor-theme', nextTheme);
            updateControl();
        });
    })();
</script>