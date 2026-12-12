<?php
$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$appBasePath = rtrim($scriptDirectory, '/');
$appBasePath = preg_replace('~/views$~', '', $appBasePath) ?? $appBasePath;
if ($appBasePath === '.' || $appBasePath === '/') {
    $appBasePath = '';
}
$appBasePath = htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#061b16">
    <meta name="description" content="Pilih portal masuk APK Lapor Kebersihan SMKN 1 Karang Baru.">
    <title>Masuk - APK Lapor Kebersihan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            color-scheme: dark;
            --page: #061b16;
            --surface: rgba(13, 39, 31, .76);
            --surface-strong: #102a21;
            --surface-hover: rgba(19, 53, 41, .92);
            --text: #f3fbf6;
            --muted: #9db5a8;
            --line: rgba(182, 232, 201, .13);
            --green: #6ee7a8;
            --green-deep: #20b76b;
            --shadow: 0 32px 90px rgba(0, 0, 0, .3);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            overflow-x: hidden;
            background:
                radial-gradient(ellipse at 12% 9%, rgba(32, 183, 107, .18), transparent 34rem),
                radial-gradient(ellipse at 90% 86%, rgba(16, 125, 97, .2), transparent 32rem),
                var(--page);
            color: var(--text);
            font-family: "DM Sans", sans-serif;
            transition: background .3s ease, color .3s ease;
        }

        body::before {
            position: fixed;
            inset: 0;
            z-index: -1;
            background-image: linear-gradient(rgba(220, 255, 235, .025) 1px, transparent 1px), linear-gradient(90deg, rgba(220, 255, 235, .025) 1px, transparent 1px);
            background-size: 58px 58px;
            content: "";
            mask-image: linear-gradient(to bottom, black, transparent 88%);
            pointer-events: none;
        }

        body.light {
            color-scheme: light;
            --page: #eef7f1;
            --surface: rgba(255, 255, 255, .78);
            --surface-strong: #fff;
            --surface-hover: #f7fff9;
            --text: #123226;
            --muted: #60766a;
            --line: rgba(18, 83, 53, .13);
            --green: #07864d;
            --green-deep: #087c49;
            --shadow: 0 32px 90px rgba(19, 73, 46, .12);
            background:
                radial-gradient(ellipse at 12% 9%, rgba(32, 183, 107, .12), transparent 34rem),
                radial-gradient(ellipse at 90% 86%, rgba(16, 125, 97, .1), transparent 32rem),
                var(--page);
        }

        .shell {
            width: min(1120px, calc(100% - 48px));
            min-height: 100vh;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px 0;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: var(--text);
            text-decoration: none;
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(110, 231, 168, .35);
            border-radius: 15px;
            background: linear-gradient(145deg, rgba(110, 231, 168, .2), rgba(32, 183, 107, .08));
            box-shadow: 0 0 28px rgba(32, 183, 107, .12), inset 0 1px rgba(255, 255, 255, .12);
            color: var(--green);
            font-size: 21px;
        }

        .brand-name {
            display: block;
            font-family: "Manrope", sans-serif;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .075em;
        }

        .brand-caption {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: 11px;
        }

        .top-actions { display: flex; align-items: center; gap: 10px; }

        .icon-button, .home-link {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: var(--surface);
            color: var(--text);
            text-decoration: none;
            transition: transform .2s ease, border-color .2s ease, background .2s ease;
        }

        .icon-button { width: 42px; cursor: pointer; font-size: 17px; }
        .home-link { padding: 0 16px; font-size: 13px; font-weight: 600; }
        .icon-button:hover, .home-link:hover { transform: translateY(-2px); border-color: rgba(110, 231, 168, .5); }

        main {
            flex: 1;
            display: grid;
            align-items: center;
            padding: 36px 0 58px;
        }

        .login-panel {
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: minmax(0, .92fr) minmax(420px, 1.08fr);
            border: 1px solid var(--line);
            border-radius: 32px;
            background: var(--surface);
            box-shadow: var(--shadow);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
        }

        .intro {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 590px;
            overflow: hidden;
            padding: 54px 48px;
            border-right: 1px solid var(--line);
            background:
                radial-gradient(circle at 8% 94%, rgba(32, 183, 107, .2), transparent 19rem),
                linear-gradient(145deg, rgba(16, 57, 41, .56), rgba(7, 27, 21, .18));
        }

        .light .intro {
            background:
                radial-gradient(circle at 8% 94%, rgba(32, 183, 107, .12), transparent 19rem),
                linear-gradient(145deg, rgba(232, 250, 239, .9), rgba(255, 255, 255, .28));
        }

        .intro::after {
            position: absolute;
            right: -120px;
            bottom: 80px;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(110, 231, 168, .12);
            border-radius: 50%;
            box-shadow: 0 0 0 38px rgba(110, 231, 168, .025), 0 0 0 78px rgba(110, 231, 168, .02);
            content: "";
            pointer-events: none;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 12px var(--green);
        }

        h1, h2, p { margin-top: 0; }

        h1 {
            max-width: 430px;
            margin: 22px 0 18px;
            font-family: "Manrope", sans-serif;
            font-size: clamp(36px, 4.4vw, 56px);
            font-weight: 800;
            letter-spacing: -.055em;
            line-height: 1.06;
        }

        h1 span {
            color: var(--green);
            text-shadow: 0 0 35px rgba(110, 231, 168, .2);
        }

        .intro-copy {
            max-width: 380px;
            margin: 0;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.8;
        }

        .impact-card {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 14px;
            max-width: 360px;
            padding: 17px 18px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: rgba(255, 255, 255, .035);
        }

        .impact-icon {
            width: 43px;
            height: 43px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: rgba(32, 183, 107, .13);
            color: var(--green);
            font-size: 20px;
        }

        .impact-card strong { display: block; font-size: 13px; }
        .impact-card span { display: block; margin-top: 4px; color: var(--muted); font-size: 11px; }

        .choices {
            align-self: center;
            width: 100%;
            max-width: 530px;
            margin: 0 auto;
            padding: 48px 44px;
        }

        .choices-heading { margin-bottom: 25px; }

        .choices-heading h2 {
            margin: 0 0 8px;
            font-family: "Manrope", sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.035em;
        }

        .choices-heading p { margin: 0; color: var(--muted); font-size: 13px; }

        .access-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 17px;
            margin-top: 14px;
            padding: 19px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 20px;
            background: rgba(255, 255, 255, .025);
            color: var(--text);
            text-decoration: none;
            transition: transform .24s ease, border-color .24s ease, background .24s ease, box-shadow .24s ease;
        }

        .access-card::before {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 3px;
            background: linear-gradient(180deg, transparent, var(--green), transparent);
            opacity: 0;
            transition: opacity .24s ease;
            content: "";
        }

        .access-card:hover {
            transform: translateY(-3px);
            border-color: rgba(110, 231, 168, .44);
            background: var(--surface-hover);
            box-shadow: 0 14px 40px rgba(0, 0, 0, .12), 0 0 26px rgba(32, 183, 107, .07);
            color: var(--text);
        }

        .access-card:hover::before { opacity: 1; }

        .access-icon {
            width: 52px;
            height: 52px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            border: 1px solid rgba(110, 231, 168, .18);
            border-radius: 16px;
            background: linear-gradient(145deg, rgba(110, 231, 168, .15), rgba(32, 183, 107, .055));
            color: var(--green);
            font-size: 22px;
        }

        .access-copy { min-width: 0; flex: 1; }
        .access-copy strong { display: block; font-family: "Manrope", sans-serif; font-size: 15px; font-weight: 800; }
        .access-copy span { display: block; margin-top: 5px; color: var(--muted); font-size: 12px; line-height: 1.55; }
        .access-arrow { color: var(--muted); font-size: 17px; transition: transform .2s ease, color .2s ease; }
        .access-card:hover .access-arrow { transform: translateX(4px); color: var(--green); }

        .register-note {
            margin: 21px 0 0;
            color: var(--muted);
            text-align: center;
            font-size: 12px;
        }

        .register-note a { color: var(--green); font-weight: 700; text-decoration: none; }
        .register-note a:hover { text-decoration: underline; }

        .secure-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 28px;
            color: var(--muted);
            font-size: 11px;
        }

        .secure-note i { color: var(--green); }

        footer {
            padding: 0 0 24px;
            color: var(--muted);
            text-align: center;
            font-size: 11px;
        }

        a:focus-visible, button:focus-visible {
            outline: 3px solid var(--green);
            outline-offset: 4px;
        }

        @media (max-width: 820px) {
            .shell { width: min(620px, calc(100% - 32px)); }
            .login-panel { grid-template-columns: 1fr; }
            .intro { min-height: 0; padding: 38px 34px 32px; border-right: 0; border-bottom: 1px solid var(--line); }
            .intro::after { right: -150px; bottom: -180px; }
            h1 { max-width: 500px; font-size: clamp(36px, 8vw, 50px); }
            .impact-card { margin-top: 30px; }
            .choices { max-width: none; padding: 36px 34px 40px; }
        }

        @media (max-width: 480px) {
            .shell { width: min(100% - 24px, 420px); }
            .topbar { padding: 18px 0; }
            .brand-mark { width: 40px; height: 40px; }
            .brand-name { font-size: 12px; }
            .brand-caption { font-size: 10px; }
            .home-link { width: 42px; padding: 0; font-size: 0; }
            .home-link i { font-size: 15px; }
            main { padding: 20px 0 35px; }
            .login-panel { border-radius: 24px; }
            .intro { padding: 30px 24px 24px; }
            h1 { margin-top: 18px; font-size: 38px; }
            .intro-copy { font-size: 13px; }
            .impact-card { margin-top: 24px; padding: 14px; }
            .choices { padding: 29px 20px 30px; }
            .choices-heading h2 { font-size: 22px; }
            .access-card { gap: 13px; padding: 15px 13px; }
            .access-icon { width: 45px; height: 45px; border-radius: 14px; font-size: 19px; }
            .access-copy strong { font-size: 13px; }
            .access-copy span { font-size: 11px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <header class="topbar">
            <a class="brand" href="<?= $appBasePath ?>/landing/home.php" aria-label="APKLAPOR, kembali ke beranda">
                <span class="brand-mark"><i class="bi bi-stars" aria-hidden="true"></i></span>
                <span>
                    <span class="brand-name">APKLAPOR</span>
                    <span class="brand-caption">Portal Kebersihan Sekolah</span>
                </span>
            </a>
            <div class="top-actions">
                <a class="home-link" href="<?= $appBasePath ?>/landing/home.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Beranda</a>
                <button class="icon-button" id="themeToggle" type="button" aria-label="Aktifkan mode terang" title="Ganti tema">
                    <i class="bi bi-sun" aria-hidden="true"></i>
                </button>
            </div>
        </header>

        <main>
            <section class="login-panel" aria-labelledby="pageTitle">
                <div class="intro">
                    <div>
                        <span class="eyebrow"><span class="eyebrow-dot"></span> Bersih dimulai dari kepedulian</span>
                        <h1 id="pageTitle">Selamat datang di <span>ruang peduli.</span></h1>
                        <p class="intro-copy">Satu laporan kecil dapat menjadi langkah besar untuk lingkungan sekolah yang lebih bersih, sehat, dan nyaman.</p>
                    </div>
                    <div class="impact-card">
                        <span class="impact-icon"><i class="bi bi-leaf" aria-hidden="true"></i></span>
                        <span>
                            <strong>Peduli hari ini, bersih setiap hari</strong>
                            <span>Kolaborasi warga sekolah untuk lingkungan yang lebih baik.</span>
                        </span>
                    </div>
                </div>

                <div class="choices">
                    <div class="choices-heading">
                        <h2>Pilih portal masuk</h2>
                        <p>Silakan pilih akses sesuai akun yang Anda gunakan.</p>
                    </div>

                    <a class="access-card" href="<?= $appBasePath ?>/loginuser.php">
                        <span class="access-icon"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
                        <span class="access-copy">
                            <strong>Admin &amp; Petugas</strong>
                            <span>Kelola laporan, kategori, lokasi, pelapor, dan tindak lanjut.</span>
                        </span>
                        <i class="bi bi-arrow-up-right access-arrow" aria-hidden="true"></i>
                    </a>

                    <a class="access-card" href="<?= $appBasePath ?>/loginpelapor.php">
                        <span class="access-icon"><i class="bi bi-person-heart" aria-hidden="true"></i></span>
                        <span class="access-copy">
                            <strong>Pelapor</strong>
                            <span>Buat laporan kebersihan dan pantau riwayat tindak lanjut Anda.</span>
                        </span>
                        <i class="bi bi-arrow-up-right access-arrow" aria-hidden="true"></i>
                    </a>

                    <p class="register-note">Belum memiliki akun pelapor? <a href="<?= $appBasePath ?>/views/auth/registerpelapor.php">Daftar sekarang</a></p>
                    <div class="secure-note"><i class="bi bi-shield-check" aria-hidden="true"></i> Akses aman untuk seluruh warga sekolah</div>
                </div>
            </section>
        </main>

        <footer>&copy; <?= date('Y') ?> APK Lapor Kebersihan &middot; SMKN 1 Karang Baru</footer>
    </div>

    <script>
        (() => {
            const body = document.body;
            const toggle = document.getElementById('themeToggle');
            const icon = toggle.querySelector('i');
            const savedTheme = localStorage.getItem('apklapor-theme');

            if (savedTheme === 'light') {
                body.classList.add('light');
            }

            const updateThemeButton = () => {
                const isLight = body.classList.contains('light');
                icon.className = isLight ? 'bi bi-moon-stars' : 'bi bi-sun';
                toggle.setAttribute('aria-label', isLight ? 'Aktifkan mode gelap' : 'Aktifkan mode terang');
            };

            updateThemeButton();
            toggle.addEventListener('click', () => {
                body.classList.toggle('light');
                localStorage.setItem('apklapor-theme', body.classList.contains('light') ? 'light' : 'dark');
                updateThemeButton();
            });
        })();
    </script>
</body>
</html>
