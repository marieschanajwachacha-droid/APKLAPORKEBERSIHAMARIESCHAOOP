<?php
session_start();

// Panggil file koneksi database
require_once "../../proses/koneksi.php";

// Cek apakah user sudah login sebagai pengelola/admin
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'pengelola')) {
    // Sesuaikan redirect login kamu
    // header("Location: ../auth/login.php");
    // exit();
}

$namaUser = $_SESSION['namapelapor'] ?? $_SESSION['username'] ?? 'mariescha';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Pengelola - APKLAPOR</title>
    <!-- Bootstrap 5 & FontAwesome CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #021a12;          /* Latar belakang utama paling gelap */
            --sidebar-bg: #042419;       /* Warna latar belakang Sidebar */
            --sidebar-border: #083827;   /* Warna garis/border */
            --accent-active: #0b6b4f;    /* Hijau tombol aktif */
            --text-active: #23e2a0;      /* Teks/ikon hijau terang */
            --text-gray: #a3b8b0;        /* Warna teks menu normal */
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            color: #ffffff;
            margin: 0;
            overflow-x: hidden;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR PANEL PENGELOLA --- */
        .sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.25rem 1rem 2.5rem 1rem; /* Padding bottom 2.5rem agar Logout tidak terpotong */
            flex-shrink: 0;
            
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        /* Custom Scrollbar Sidebar */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        /* Header Logo APKLAPOR */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 1.25rem;
            margin-bottom: 1rem;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            background-color: #084232;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #10b981;
            font-size: 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .brand-text h2 {
            font-size: 1.1rem;
            font-weight: 800;
            margin: 0;
            color: #ffffff;
            letter-spacing: 0.5px;
        }

        .brand-text span {
            font-size: 0.75rem;
            color: var(--text-gray);
            display: block;
        }

        /* Menu Navigasi */
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.4rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-gray);
            text-decoration: none;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }

        .sidebar-menu a i {
            font-size: 1.05rem;
            width: 22px;
            text-align: center;
        }

        .sidebar-menu a:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.04);
        }

        /* Tampilan Menu Aktif */
        .sidebar-menu a.active {
            background-color: var(--accent-active);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .sidebar-divider {
            height: 1px;
            background-color: var(--sidebar-border);
            margin: 1.25rem 0;
        }

        /* Tombol Logout */
        .btn-logout {
            color: #f87171 !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.75rem 1rem;
            font-weight: 700;
            font-size: 0.88rem;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background-color: rgba(239, 68, 68, 0.1);
            color: #ef4444 !important;
        }

        /* --- AREA KONTEN UTAMA --- */
        .main-content {
            flex-grow: 1;
            padding: 2rem;
            background-color: var(--bg-dark);
        }

        .top-navbar {
            background-color: var(--sidebar-bg);
            border: 1px solid var(--sidebar-border);
            border-radius: 12px;
            padding: 0.75rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- SIDEBAR PANEL PENGELOLA -->
    <div class="sidebar">
        <div>
            <!-- Logo Header -->
            <div class="sidebar-brand">
                <div class="brand-icon">
                    <i class="fa-solid fa-broom"></i>
                </div>
                <div class="brand-text">
                    <h2>APKLAPOR</h2>
                    <span>Panel Pengelola</span>
                </div>
            </div>

            <!-- Daftar Menu Navigasi -->
            <ul class="sidebar-menu">
                <li>
                    <a href="dashboardadmin.php" class="active">
                        <i class="fa-solid fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="datapelaporan.php">
                        <i class="fa-solid fa-list-check"></i> Data Pelaporan
                    </a>
                </li>
                <li>
                    <a href="datapelapor.php">
                        <i class="fa-solid fa-users"></i> Data Pelapor
                    </a>
                </li>
                <li>
                    <a href="datauser.php">
                        <i class="fa-solid fa-user-shield"></i> Data User
                    </a>
                </li>
                <li>
                    <a href="datakategori.php">
                        <i class="fa-solid fa-tag"></i> Data Kategori
                    </a>
                </li>
                <li>
                    <a href="datalokasi.php">
                        <i class="fa-solid fa-location-dot"></i> Data Lokasi
                    </a>
                </li>
                <li>
                    <a href="cetaklaporan.php">
                        <i class="fa-solid fa-print"></i> Cetak Laporan
                    </a>
                </li>
            </ul>
        </div>

        <!-- Bagian Bawah Sidebar -->
        <div>
            <div class="sidebar-divider"></div>
            <ul class="sidebar-menu mb-2">
                <li>
                    <a href="../../index.php" target="_blank">
                        <i class="fa-solid fa-globe"></i> Lihat Website
                    </a>
                </li>
            </ul>
            <a href="../../proses/proseslogout.php" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar / Logout
            </a>
        </div>
    </div>

    <!-- MAIN CONTENT AREA -->
    <div class="main-content">
        <!-- Topbar Admin -->
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-shield-halved text-success"></i>
                <span class="fw-bold fs-6">Panel Pengelola</span>
            </div>
            <div class="dropdown">
                <button class="btn btn-dark btn-sm dropdown-toggle rounded-pill px-3" style="background-color: #083827; border: 1px solid var(--sidebar-border);" type="button" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-user-circle me-1"></i> <?= htmlspecialchars($namaUser); ?>
                </button>
            </div>
        </div>

        <!-- Isi Konten Dashboard Admin -->
        <h2>Data Pelaporan Masuk</h2>
        <p class="text-muted">Kelola informasi data pengaduan kebersihan yang masuk dari masyarakat.</p>

        <!-- Tempatkan Tabel / Card Admin Kamu di Sini -->
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>