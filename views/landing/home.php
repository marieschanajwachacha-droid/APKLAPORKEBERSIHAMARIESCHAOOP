<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jalur koneksi aman menggunakan __DIR__
require_once __DIR__ . '/../../proses/koneksi.php';

$page_title = "Beranda - APKLAPORKEBERSIHAN SMKN 1 Karang Baru";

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
    
    <!-- ULTRA-PREMIUM MODERN STYLES -->
    <style>
        :root {
            --bg-dark: #022c22;
            --bg-dark-card: rgba(6, 44, 34, 0.75);
            --emerald-main: #10b981;
            --emerald-glow: #34d399;
            --emerald-dark: #059669;
            --glass-border: rgba(52, 211, 153, 0.25);
            --text-title: #ffffff;
            --text-sub: #cbd5e1;
        }

        html[data-theme="light"] {
            color-scheme: light;
        }

        html {
            overflow-x: clip;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-sub);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        /* AMBIENT BACKGROUND GLOW ORBS */
        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(150px);
            z-index: -1;
            pointer-events: none;
        }

        body::before {
            width: 500px;
            height: 500px;
            background: rgba(16, 185, 129, 0.2);
            top: -100px;
            left: -150px;
        }

        body::after {
            width: 550px;
            height: 550px;
            background: rgba(5, 150, 105, 0.18);
            bottom: -50px;
            right: -150px;
        }

        .theme-toggle {
            min-height: 36px;
            border-color: rgba(255, 255, 255, 0.28);
            border-radius: 50rem;
            color: #e8fff2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0.4rem 0.85rem;
            font-size: 0.8rem;
            font-weight: 700;
            transition: color 0.25s ease, background 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
        }

        .theme-toggle:hover {
            border-color: var(--emerald-glow);
            background: rgba(16, 185, 129, 0.14);
            color: #ffffff;
            box-shadow: 0 0 20px rgba(52, 211, 153, 0.16);
            transform: translateY(-1px);
        }

        .theme-toggle i {
            color: #fcd34d;
        }

        html[data-theme="light"] body {
            --bg-dark: #f1f8f3;
            --bg-dark-card: rgba(255, 255, 255, 0.8);
            --glass-border: rgba(5, 120, 74, 0.18);
            --text-title: #123226;
            --text-sub: #52675d;
            background:
                radial-gradient(ellipse at 12% 9%, rgba(16, 185, 129, 0.13), transparent 34rem),
                radial-gradient(ellipse at 90% 86%, rgba(16, 125, 97, 0.1), transparent 32rem),
                #f1f8f3;
            color: #52675d;
        }

        html[data-theme="light"] body::before {
            background: rgba(16, 185, 129, 0.12);
        }

        html[data-theme="light"] body::after {
            background: rgba(5, 150, 105, 0.1);
        }

        html[data-theme="light"] .custom-navbar {
            background-color: rgba(250, 255, 251, 0.92) !important;
            border-bottom-color: rgba(5, 120, 74, 0.16);
            box-shadow: 0 10px 32px rgba(17, 64, 42, 0.1);
        }

        html[data-theme="light"] .custom-navbar .navbar-brand .fw-bold.text-white {
            color: #123226 !important;
        }

        html[data-theme="light"] .custom-navbar .nav-link {
            color: #52675d !important;
        }

        html[data-theme="light"] .custom-navbar .nav-link:hover:not(.active-nav) {
            background: rgba(5, 120, 74, 0.08);
            color: #123226 !important;
        }

        html[data-theme="light"] .custom-navbar .nav-link.active-nav {
            color: #ffffff !important;
        }

        html[data-theme="light"] .custom-navbar .btn-outline-light {
            border-color: rgba(5, 120, 74, 0.3) !important;
            color: #176345 !important;
        }

        html[data-theme="light"] .custom-navbar .btn-outline-light:hover {
            background: rgba(5, 120, 74, 0.08);
        }

        html[data-theme="light"] .custom-navbar .theme-toggle i {
            color: #7354c7;
        }

        html[data-theme="light"] .custom-navbar .navbar-toggler {
            color: #176345;
        }

        html[data-theme="light"] .custom-navbar .navbar-toggler-icon {
            filter: invert(1) saturate(0.7);
        }

        html[data-theme="light"] .hero-section {
            border-color: rgba(5, 120, 74, 0.2);
            background:
                radial-gradient(ellipse at 50% 0%, rgba(110, 231, 168, 0.28), transparent 58%),
                radial-gradient(circle at 8% 100%, rgba(16, 185, 129, 0.1), transparent 30%),
                linear-gradient(145deg, rgba(255, 255, 255, 0.97), rgba(235, 248, 239, 0.97));
            box-shadow: 0 28px 70px rgba(17, 64, 42, 0.13), 0 0 38px rgba(16, 185, 129, 0.08), inset 0 1px 0 #ffffff;
        }

        html[data-theme="light"] .hero-section .carousel-item h1 {
            color: #173c2d !important;
            text-shadow: 0 3px 22px rgba(16, 185, 129, 0.1);
        }

        html[data-theme="light"] .hero-title-highlight {
            background-image: linear-gradient(105deg, #176345 5%, #0c9b5b 40%, #54c887 60%, #176345 95%);
        }

        html[data-theme="light"] .hero-section .carousel-item p {
            color: #52675d !important;
        }

        html[data-theme="light"] .badge-glow {
            border-color: rgba(5, 150, 105, 0.24);
            background: rgba(16, 185, 129, 0.09);
            color: #087c49;
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.1);
        }

        html[data-theme="light"] .search-box-wrapper {
            border-color: rgba(5, 120, 74, 0.27);
            background: rgba(255, 255, 255, 0.88);
            box-shadow: 0 12px 30px rgba(17, 64, 42, 0.1), inset 0 1px 0 #ffffff;
        }

        html[data-theme="light"] .search-box-wrapper:focus-within {
            border-color: #16a765;
            box-shadow: 0 12px 32px rgba(16, 185, 129, 0.16), 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        html[data-theme="light"] .search-input {
            color: #173c2d !important;
        }

        html[data-theme="light"] .search-input::placeholder {
            color: #74877d !important;
        }

        html[data-theme="light"] .btn-outline-glass {
            border-color: rgba(5, 120, 74, 0.24);
            background: rgba(255, 255, 255, 0.68);
            color: #176345 !important;
        }

        html[data-theme="light"] .btn-outline-glass:hover {
            border-color: rgba(5, 120, 74, 0.42);
            background: #ffffff;
            color: #087c49 !important;
        }

        html[data-theme="light"] .glass-stats-card,
        html[data-theme="light"] .glass-feature-card {
            border-color: rgba(5, 120, 74, 0.16);
            background: rgba(255, 255, 255, 0.76);
            box-shadow: 0 18px 42px rgba(17, 64, 42, 0.09), inset 0 1px 0 #ffffff;
        }

        html[data-theme="light"] .glass-stats-card .text-white,
        html[data-theme="light"] .glass-feature-card .text-white,
        html[data-theme="light"] .my-5 > .text-center h3 {
            color: #173c2d !important;
        }

        html[data-theme="light"] .glass-feature-card .text-sub {
            color: #5d7167 !important;
        }

        html[data-theme="light"] .stat-number {
            color: #07864d;
            text-shadow: 0 0 20px rgba(16, 185, 129, 0.16);
        }

        html[data-theme="light"] .icon-box-glow {
            border-color: rgba(5, 150, 105, 0.22);
            background: rgba(16, 185, 129, 0.1);
            color: #07864d;
        }

        html[data-theme="light"] .carousel-control-prev,
        html[data-theme="light"] .carousel-control-next,
        html[data-theme="light"] .hero-section .carousel-control-prev,
        html[data-theme="light"] .hero-section .carousel-control-next {
            border-color: rgba(5, 120, 74, 0.2);
            background: rgba(255, 255, 255, 0.86);
            box-shadow: 0 6px 18px rgba(17, 64, 42, 0.1);
        }

        html[data-theme="light"] .carousel-control-prev-icon,
        html[data-theme="light"] .carousel-control-next-icon {
            filter: invert(1) saturate(0.6);
        }

        html[data-theme="light"] .hero-section .carousel-indicators [data-bs-target] {
            background-color: rgba(5, 120, 74, 0.25);
        }

        html[data-theme="light"] .hero-section .carousel-indicators .active {
            background: #07864d;
            box-shadow: 0 0 12px rgba(16, 185, 129, 0.42);
        }

        html[data-theme="light"] footer {
            border-top-color: rgba(5, 120, 74, 0.15);
            background: rgba(248, 255, 250, 0.88);
        }

        html[data-theme="light"] footer .text-white {
            color: #52675d !important;
        }

        body,
        .custom-navbar,
        .hero-section,
        .glass-stats-card,
        .glass-feature-card,
        .search-box-wrapper,
        footer {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;
        }

        /* HERO CONTAINER & GLASS CAROUSEL */
        .hero-section {
            position: relative;
            background: radial-gradient(circle at center, rgba(6, 78, 59, 0.4) 0%, rgba(2, 44, 34, 0.9) 100%);
            border: 1px solid var(--glass-border);
            border-radius: 2rem;
            padding: 3.5rem 2rem;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--emerald-glow), transparent);
        }

        /* BADGE GLOW */
        .badge-glow {
            background: rgba(16, 185, 129, 0.15);
            color: var(--emerald-glow);
            border: 1px solid rgba(52, 211, 153, 0.35);
            padding: 0.6rem 1.4rem;
            border-radius: 50rem;
            font-weight: 600;
            font-size: 0.875rem;
            letter-spacing: 0.3px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
        }

        /* SEARCH / LACAK BOX - ULTRA CLEAR CONTRAST */
        .search-box-wrapper {
            background: rgba(4, 47, 46, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1.5px solid rgba(52, 211, 153, 0.4);
            border-radius: 50rem;
            padding: 6px 8px 6px 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4), 0 0 20px rgba(16, 185, 129, 0.15);
            transition: all 0.3s ease;
        }

        .search-box-wrapper:focus-within {
            border-color: var(--emerald-glow);
            box-shadow: 0 15px 40px rgba(16, 185, 129, 0.35), 0 0 25px rgba(52, 211, 153, 0.3);
        }

        .search-input {
            color: #ffffff !important;
            font-size: 1rem;
            font-weight: 500;
        }

        .search-input::placeholder {
            color: #94a3b8 !important;
            opacity: 1;
        }

        /* SHIMMER BUTTONS */
        .btn-shimmer {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff !important;
            border: none;
            padding: 0.85rem 2rem;
            border-radius: 50rem;
            font-weight: 700;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                60deg,
                transparent 30%,
                rgba(255, 255, 255, 0.4) 50%,
                transparent 70%
            );
            transform: rotate(30deg) translateX(-100%);
            transition: transform 0.8s ease-in-out;
        }

        .btn-shimmer:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.6), 0 0 25px rgba(52, 211, 153, 0.5);
        }

        .btn-shimmer:hover::after {
            transform: rotate(30deg) translateX(100%);
        }

        .btn-outline-glass {
            background: rgba(255, 255, 255, 0.05);
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 0.85rem 2rem;
            border-radius: 50rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-outline-glass:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(52, 211, 153, 0.5);
            transform: translateY(-3px);
            color: var(--emerald-glow) !important;
        }

        /* GLASS STATS CARD */
        .glass-stats-card {
            background: var(--bg-dark-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            padding: 2rem 1.5rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .stat-number {
            font-size: 2.75rem;
            font-weight: 800;
            color: var(--emerald-glow);
            text-shadow: 0 0 20px rgba(52, 211, 153, 0.4);
            letter-spacing: -1px;
        }

        /* FEATURE CARDS */
        .glass-feature-card {
            background: var(--bg-dark-card);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            padding: 2rem;
            transition: all 0.4s ease;
            height: 100%;
        }

        .glass-feature-card:hover {
            transform: translateY(-8px);
            border-color: rgba(52, 211, 153, 0.5);
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.2), 0 0 20px rgba(52, 211, 153, 0.1);
        }

        .icon-box-glow {
            width: 60px;
            height: 60px;
            border-radius: 1.25rem;
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(52, 211, 153, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--emerald-glow);
            font-size: 1.6rem;
            margin-bottom: 1.25rem;
            transition: all 0.3s ease;
        }

        .glass-feature-card:hover .icon-box-glow {
            background: var(--emerald-main);
            color: #ffffff;
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.6);
            transform: scale(1.1) rotate(5deg);
        }

        /* CAROUSEL CONTROLS */
        .carousel-control-prev, .carousel-control-next {
            width: 50px;
            height: 50px;
            background: rgba(6, 44, 34, 0.8);
            border: 1px solid var(--glass-border);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            backdrop-filter: blur(10px);
            opacity: 0.8;
            transition: all 0.3s ease;
        }

        .carousel-control-prev { left: 15px; }
        .carousel-control-next { right: 15px; }

        .carousel-control-prev:hover, .carousel-control-next:hover {
            opacity: 1;
            background: var(--emerald-main);
            border-color: var(--emerald-glow);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.5);
        }

        /* FOOTER */
        footer {
            margin-top: auto;
            border-top: 1px solid rgba(52, 211, 153, 0.15);
            background: rgba(2, 44, 34, 0.9);
            backdrop-filter: blur(10px);
        }

        /* Refined homepage glow and responsive carousel layout */
        .custom-navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.18);
        }

        .custom-navbar::after {
            position: absolute;
            right: 8%;
            bottom: -1px;
            left: 8%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(52, 211, 153, 0.65), transparent);
            content: '';
            pointer-events: none;
        }

        .custom-navbar .navbar-brand > div:first-child {
            box-shadow: 0 0 24px rgba(16, 185, 129, 0.28);
        }

        .custom-navbar .nav-link {
            transition: color 0.25s ease, background 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
        }

        .custom-navbar .nav-link:hover {
            transform: translateY(-1px);
        }

        .custom-navbar .btn {
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .custom-navbar .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.22);
        }

        .hero-section {
            isolation: isolate;
            border-color: rgba(52, 211, 153, 0.34);
            background:
                radial-gradient(ellipse at 50% 0%, rgba(52, 211, 153, 0.13), transparent 58%),
                radial-gradient(circle at 8% 100%, rgba(16, 185, 129, 0.1), transparent 30%),
                radial-gradient(circle at 100% 20%, rgba(52, 211, 153, 0.08), transparent 25%),
                linear-gradient(145deg, rgba(4, 55, 40, 0.97), rgba(2, 35, 28, 0.97));
            box-shadow:
                0 30px 75px rgba(0, 0, 0, 0.38),
                0 0 45px rgba(16, 185, 129, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.12);
        }

        .hero-section::before {
            z-index: 2;
            height: 2px;
            background: linear-gradient(90deg, transparent 4%, rgba(110, 231, 183, 0.25) 25%, #a7f3d0 50%, rgba(110, 231, 183, 0.25) 75%, transparent 96%);
            background-size: 200% 100%;
            animation: heroEdgeShine 7s linear infinite;
        }

        .hero-section::after {
            position: absolute;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(circle at 13% 22%, rgba(209, 250, 229, 0.72) 0 1px, transparent 1.8px),
                radial-gradient(circle at 82% 18%, rgba(209, 250, 229, 0.55) 0 1px, transparent 1.8px),
                radial-gradient(circle at 75% 78%, rgba(209, 250, 229, 0.4) 0 1px, transparent 1.8px),
                radial-gradient(ellipse at 50% 0%, rgba(110, 231, 168, 0.1), transparent 62%);
            background-size: 100% 100%;
            opacity: 0.6;
            animation: heroSparkle 6s ease-in-out infinite alternate;
            content: '';
            pointer-events: none;
        }

        .hero-section .carousel-inner {
            position: relative;
            z-index: 1;
            padding-right: 3.5rem;
            padding-left: 3.5rem;
        }

        .hero-section .carousel-item h1 {
            color: #f5fff9;
            text-shadow: 0 3px 28px rgba(110, 231, 168, 0.12);
            text-wrap: balance;
        }

        .hero-title-highlight {
            display: inline-block;
            background: linear-gradient(105deg, #f5fff9 5%, #a7f3d0 32%, #6ee7a8 50%, #f5fff9 68%, #a7f3d0 95%);
            background-size: 220% 100%;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: titleShine 8s ease-in-out infinite;
        }

        .badge-glow {
            border-color: rgba(110, 231, 168, 0.48);
            background: linear-gradient(120deg, rgba(16, 185, 129, 0.2), rgba(16, 185, 129, 0.08));
            box-shadow: 0 0 24px rgba(16, 185, 129, 0.18), inset 0 1px 0 rgba(255, 255, 255, 0.12);
        }

        .search-box-wrapper {
            border-color: rgba(110, 231, 168, 0.48);
            box-shadow: 0 16px 38px rgba(0, 0, 0, 0.28), 0 0 28px rgba(16, 185, 129, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .glass-stats-card,
        .glass-feature-card {
            position: relative;
            overflow: hidden;
            border-color: rgba(110, 231, 168, 0.2);
            box-shadow: 0 20px 46px rgba(0, 0, 0, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.07);
        }

        .glass-stats-card::before,
        .glass-feature-card::before {
            position: absolute;
            top: 0;
            left: 12%;
            width: 76%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(167, 243, 208, 0.55), transparent);
            content: '';
            pointer-events: none;
        }

        .hero-section .carousel-control-prev,
        .hero-section .carousel-control-next {
            z-index: 3;
            width: 44px;
            height: 44px;
            border-color: rgba(110, 231, 168, 0.32);
            background: rgba(3, 35, 28, 0.78);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.18);
        }

        .hero-section .carousel-indicators {
            position: relative;
            z-index: 2;
            margin: 1.75rem 0 0;
            gap: 0.45rem;
        }

        .hero-section .carousel-indicators [data-bs-target] {
            width: 22px;
            height: 4px;
            margin: 0;
            border: 0;
            border-radius: 999px;
            background-color: rgba(209, 250, 229, 0.35);
            opacity: 1;
            transition: width 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
        }

        .hero-section .carousel-indicators .active {
            width: 38px;
            background: #6ee7a8;
            box-shadow: 0 0 13px rgba(110, 231, 168, 0.72);
        }

        @keyframes heroEdgeShine {
            from { background-position: 100% 0; }
            to { background-position: -100% 0; }
        }

        @keyframes heroSparkle {
            from { opacity: 0.36; }
            to { opacity: 0.78; }
        }

        @keyframes titleShine {
            0%, 15% { background-position: 100% 50%; }
            75%, 100% { background-position: 0% 50%; }
        }

        @media (max-width: 767.98px) {
            .hero-section {
                padding: 2rem 1rem 4.4rem;
                border-radius: 1.5rem;
            }

            .hero-section .carousel-inner {
                padding-right: 0;
                padding-left: 0;
            }

            .hero-section .carousel-control-prev,
            .hero-section .carousel-control-next {
                top: auto;
                bottom: 0.85rem;
                width: 36px;
                height: 36px;
                transform: none;
            }

            .hero-section .carousel-control-prev { left: 1rem; }
            .hero-section .carousel-control-next { right: 1rem; }

            .hero-section .carousel-indicators {
                margin-top: 1.35rem;
                margin-bottom: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-section::before,
            .hero-section::after,
            .hero-title-highlight {
                animation: none;
            }

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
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

<div class="container my-4 my-md-5 flex-grow-1">
    
    <!-- MAIN HERO CAROUSEL SECTION -->
    <div id="heroCarousel" class="carousel slide hero-section mb-5" data-bs-ride="carousel" data-bs-interval="6500" data-bs-pause="hover" data-bs-touch="true">
        <div class="carousel-inner">
            
            <!-- SLIDE 1 -->
            <div class="carousel-item active text-center py-3">
                <div class="mb-3">
                    <span class="badge-glow">
                        <i class="fa-solid fa-bolt text-warning"></i> Respon Aksi Cepat Kurang dari 24 Jam
                    </span>
                </div>
                
                <h1 class="display-4 fw-extrabold text-white mb-3 fw-bold" style="letter-spacing: -0.5px;">
                    Penanganan Terintegrasi dengan <span class="hero-title-highlight">Tim Lapangan</span>
                </h1>
                
                <p class="fs-5 text-sub mb-4 mx-auto opacity-90" style="max-width: 700px; color: #cbd5e1;">
                    Laporan Anda ditindaklanjuti secara transparan oleh petugas kebersihan wilayah dengan bukti penanganan langsung secara berkala.
                </p>

                <!-- INPUT PENCARIAN / LACAK ID LAPORAN (HIGH CONTRAST) -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-7 col-md-9">
                        <form action="detillaporan.php" method="GET" class="search-box-wrapper d-flex align-items-center">
                            <input type="text" name="id" class="form-control bg-transparent border-0 shadow-none px-3 search-input" placeholder="Masukkan ID Laporan Anda (Contoh: 9)..." required autocomplete="off">
                            <button type="submit" class="btn-shimmer py-2 px-4 rounded-pill">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <span>Lacak</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- ACTION BUTTONS -->
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="daftarlaporan.php" class="btn-shimmer">
                        <i class="fa-solid fa-file-lines"></i>
                        <span>Lihat Semua Laporan</span>
                    </a>
                    <a href="/7PHPLAPORKEBERSIHA-OOP/loginpelapor.php" class="btn-outline-glass">
                        <i class="fa-solid fa-pen-to-square text-success"></i>
                        <span>Buat Laporan Baru</span>
                    </a>
                </div>
            </div>

            <!-- SLIDE 2 -->
            <div class="carousel-item text-center py-3">
                <div class="mb-3">
                    <span class="badge-glow">
                        <i class="fa-solid fa-leaf text-success"></i> Lingkungan Sekolah Bersih & Asri
                    </span>
                </div>
                
                <h1 class="display-4 fw-extrabold text-white mb-3 fw-bold" style="letter-spacing: -0.5px;">
                    Wujudkan SMKN 1 Karang Baru <span class="hero-title-highlight">Sehat</span>
                </h1>
                
                <p class="fs-5 text-sub mb-4 mx-auto opacity-90" style="max-width: 700px; color: #cbd5e1;">
                    Mari berpartisipasi aktif menjaga kebersihan fasilitas sekolah melalui portal pengaduan digital yang responsif dan terpercaya.
                </p>

                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="/7PHPLAPORKEBERSIHA-OOP/views/auth/registerpelapor.php" class="btn-shimmer">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Daftar Akun Pelapor</span>
                    </a>
                    <a href="tentang.php" class="btn-outline-glass">
                        <i class="fa-solid fa-circle-info text-info"></i>
                        <span>Pelajari Lebih Lanjut</span>
                    </a>
                </div>
            </div>

        </div>

        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>

        <!-- CAROUSEL CONTROLS -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- STATISTIK KINERJA -->
    <div class="glass-stats-card mb-5">
        <div class="row text-center g-4">
            <div class="col-md-4 border-end border-secondary border-opacity-25">
                <div class="stat-number">1,540+</div>
                <div class="text-uppercase fw-semibold tracking-wider opacity-75 text-white fs-6">Total Laporan Masuk</div>
            </div>
            <div class="col-md-4 border-end border-secondary border-opacity-25">
                <div class="stat-number">1,410</div>
                <div class="text-uppercase fw-semibold tracking-wider opacity-75 text-white fs-6">Selesai Dibersihkan</div>
            </div>
            <div class="col-md-4">
                <div class="stat-number">99%</div>
                <div class="text-uppercase fw-semibold tracking-wider opacity-75 text-white fs-6">Tingkat Kepuasan Warga</div>
            </div>
        </div>
    </div>

    <!-- PINTASAN KATEGORI KEBERSIHAN -->
    <div class="my-5">
        <div class="text-center mb-4">
            <span class="badge-glow mb-2">
                <i class="fa-solid fa-tags"></i> KATEGORI UTAMA
            </span>
            <h3 class="fw-bold text-white display-6">Layanan Pengaduan Kebersihan</h3>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="glass-feature-card text-center">
                    <div class="icon-box-glow mx-auto">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>
                    <h5 class="fw-bold text-white mb-2">Sampah Berserakan</h5>
                    <p class="small text-sub mb-0">
                        Penumpukan sampah di lingkungan kelas, kantin, halaman, atau koridor sekolah.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-feature-card text-center">
                    <div class="icon-box-glow mx-auto">
                        <i class="fa-solid fa-water"></i>
                    </div>
                    <h5 class="fw-bold text-white mb-2">Genangan & Saluran Air</h5>
                    <p class="small text-sub mb-0">
                        Drainase tersumbat, saluran parit kotor, atau potensi genangan air limbah.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-feature-card text-center">
                    <div class="icon-box-glow mx-auto">
                        <i class="fa-solid fa-restroom"></i>
                    </div>
                    <h5 class="fw-bold text-white mb-2">Fasilitas Umum & Toilet</h5>
                    <p class="small text-sub mb-0">
                        Sanitasi toilet kotor, fasilitas wudhu, atau tempat umum yang butuh pembersihan.
                    </p>
                </div>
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