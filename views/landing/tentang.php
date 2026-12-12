<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jalur koneksi aman dengan __DIR__
require_once __DIR__ . '/../../proses/koneksi.php';

$page_title = "Tentang Aplikasi - SMKN 1 Karang Baru";

// Panggil Header & Navbar Publik
if (file_exists(__DIR__ . '/../component/header.php')) {
    include __DIR__ . '/../component/header.php';
}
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
    
    <!-- ULTRA-MODERN EMERALD DARK GLASS STYLES -->
    <style>
        :root {
            --bg-dark: #022c22;
            --bg-card: rgba(6, 44, 34, 0.75);
            --emerald-accent: #10b981;
            --emerald-glow: #34d399;
            --glass-border: rgba(52, 211, 153, 0.25);
            --text-main: #f8fafc;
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
            width: 450px;
            height: 450px;
            background: rgba(16, 185, 129, 0.2);
            top: -50px;
            left: -100px;
        }

        body::after {
            width: 500px;
            height: 500px;
            background: rgba(5, 150, 105, 0.18);
            bottom: 0;
            right: -100px;
        }

        /* GLASS CARD DENGAN HIGHLIGHT BORDER */
        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--emerald-glow), transparent);
            opacity: 0.7;
        }

        .glass-card:hover {
            transform: translateY(-8px);
            border-color: rgba(52, 211, 153, 0.5);
            box-shadow: 0 25px 60px rgba(16, 185, 129, 0.3), 0 0 25px rgba(52, 211, 153, 0.2);
        }

        /* BADGE GLOWING */
        .badge-glow {
            background: rgba(16, 185, 129, 0.15);
            color: var(--emerald-glow);
            border: 1px solid rgba(52, 211, 153, 0.35);
            padding: 0.6rem 1.4rem;
            border-radius: 50rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
        }

        /* BUTTON SHIMMER & GLOW */
        .btn-shimmer {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff !important;
            border: none;
            padding: 0.85rem 2.2rem;
            border-radius: 50rem;
            font-weight: 700;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: linear-gradient(60deg, transparent 30%, rgba(255, 255, 255, 0.4) 50%, transparent 70%);
            transform: rotate(30deg) translateX(-100%);
            transition: transform 0.8s ease-in-out;
        }

        .btn-shimmer:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.6), 0 0 20px rgba(52, 211, 153, 0.5);
        }

        .btn-shimmer:hover::after {
            transform: rotate(30deg) translateX(100%);
        }

        /* ICON GLOW BOX */
        .icon-box-glow {
            width: 58px;
            height: 58px;
            border-radius: 1.25rem;
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(52, 211, 153, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--emerald-glow);
            font-size: 1.5rem;
            margin-bottom: 1.25rem;
            transition: all 0.3s ease;
        }

        .glass-card:hover .icon-box-glow {
            background: var(--emerald-accent);
            color: #ffffff;
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.7);
            transform: scale(1.1) rotate(5deg);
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

    <div class="container my-5 py-4 flex-grow-1">
        
        <!-- HEADER SECTION -->
        <div class="text-center mb-5">
            <span class="badge-glow mb-3">
                <i class="fa-solid fa-sparkles text-warning"></i> INOVASI DIGITAL SMKN 1 KARANG BARU
            </span>
            <h1 class="fw-extrabold display-4 mb-3 text-white fw-bold">
                Mewujudkan Lingkungan Sekolah <br>
                <span style="color: var(--emerald-glow); text-shadow: 0 0 25px rgba(52, 211, 153, 0.4);">Bersih, Asri & Healthy</span>
            </h1>
            <p class="fs-5 mx-auto opacity-75" style="max-width: 720px; color: var(--text-sub);">
                Wadah resmi pengaduan dan pemantauan kebersihan secara digital, transparan, dan terintegrasi langsung dengan tim lapangan.
            </p>
        </div>

        <!-- MAIN KONTEN UTAMA -->
        <div class="row g-4 mb-5">
            <!-- KARTU KIRI (DESKRIPSI LENGKAP) -->
            <div class="col-lg-8">
                <div class="glass-card p-4 p-md-5 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="icon-box-glow mb-0">
                                <i class="fa-solid fa-leaf"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold text-white mb-1">Menjaga Lingkungan Bersih Bersama</h3>
                                <span class="small" style="color: var(--emerald-glow);">SMKN 1 Karang Baru, Aceh Tamiang</span>
                            </div>
                        </div>

                        <p class="fs-6 leading-relaxed mb-3" style="color: #e2e8f0; line-height: 1.8;">
                            <strong style="color: var(--emerald-glow);">APKLAPORKEBERSIHAN</strong> dirancang untuk memudahkan seluruh warga sekolah dan masyarakat sekitar dalam melaporkan berbagai masalah kebersihan lingkungan, seperti sampah berserakan, fasilitas kotor, atau saluran air tersumbat secara <em>real-time</em>.
                        </p>
                        <p class="fs-6 leading-relaxed mb-4" style="color: #cbd5e1; line-height: 1.8;">
                            Dengan adanya sistem digital terpadu ini, setiap laporan yang masuk akan secara otomatis diteruskan kepada petugas kebersihan wilayah untuk segera ditindaklanjuti secara cepat, tepat, dan dapat dipantau perkembangannya.
                        </p>
                    </div>

                    <div class="pt-4 border-top border-secondary border-opacity-25 d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-2 text-white opacity-75">
                            <i class="fa-solid fa-shield-check text-success fs-5"></i>
                            <span class="small">Pelaporan Terverifikasi & Transparan</span>
                        </div>
                        <a href="daftarlaporan.php" class="btn-shimmer">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Lihat Laporan Publik</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- KARTU KANAN (PEDULI KEBERSIHAN) -->
            <div class="col-lg-4">
                <div class="glass-card p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                    <div class="icon-box-glow mb-3">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <h4 class="fw-bold text-white mb-3">Peduli Kebersihan</h4>
                    <p class="small mb-0" style="color: var(--text-sub); line-height: 1.7;">
                        Bersama-sama menciptakan suasana belajar dan bekerja yang nyaman, rapi, serta sehat di SMKN 1 Karang Baru demi mewujudkan generasi yang berbudaya lingkungan.
                    </p>
                </div>
            </div>
        </div>

        <!-- 3 KARTU FITUR UNGGULAN -->
        <div class="row g-4">
            <div class="col-md-4">
                <div class="glass-card p-4 h-100">
                    <div class="icon-box-glow">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h5 class="fw-bold text-white mb-2">Pelaporan Cepat</h5>
                    <p class="small mb-0" style="color: var(--text-sub);">
                        Cukup ambil foto kondisi di lokasi, isi deskripsi, dan kirimkan laporan Anda hanya dalam hitungan detik.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="glass-card p-4 h-100">
                    <div class="icon-box-glow">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <h5 class="fw-bold text-white mb-2">Pantau Status Real-Time</h5>
                    <p class="small mb-0" style="color: var(--text-sub);">
                        Pantau terus perkembangan status laporan Anda mulai dari status <i>Menunggu</i>, <i>Proses Penanganan</i>, hingga <i>Selesai</i>.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="glass-card p-4 h-100">
                    <div class="icon-box-glow">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <h5 class="fw-bold text-white mb-2">Transparan & Terbuka</h5>
                    <p class="small mb-0" style="color: var(--text-sub);">
                        Data publik dapat diakses secara transparan untuk memastikan akuntabilitas serta bukti nyata penanganan kebersihan.
                    </p>
                </div>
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