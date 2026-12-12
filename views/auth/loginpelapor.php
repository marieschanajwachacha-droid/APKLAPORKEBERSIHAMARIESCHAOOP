<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelapor - APKLAPOR Pro Ultra</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="https://cloudflare.com">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #011e17;
            background-image: 
                radial-gradient(circle at 15% 20%, rgba(16, 185, 129, 0.2) 0%, transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(4, 120, 87, 0.22) 0%, transparent 50%),
                linear-gradient(135deg, #011e17 0%, #000c0a 100%);
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            background: rgba(4, 34, 26, 0.86);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(52, 211, 153, 0.3);
            border-radius: 1.85rem;
            padding: 2.5rem 2.25rem;
            box-shadow: 0 28px 60px rgba(0, 0, 0, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.08);
            position: relative;
            text-align: center;
            overflow: hidden;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, transparent, #34d399, transparent);
        }
        .brand-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 1.2rem;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.24), rgba(4, 120, 87, 0.34));
            border: 1px solid rgba(52, 211, 153, 0.55);
            border-radius: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #34d399;
            font-size: 1.85rem;
            box-shadow: 0 0 25px rgba(52, 211, 153, 0.28);
        }
        .login-title {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.35rem;
        }
        .login-subtitle {
            font-size: 0.88rem;
            color: #cbd5e1;
            margin-bottom: 1.75rem;
            line-height: 1.5;
        }
        .form-group {
            text-align: left;
            margin-bottom: 1.15rem;
        }
        .form-label {
            font-size: 0.76rem;
            font-weight: 700;
            color: #34d399;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 0.45rem;
            display: block;
        }
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrapper .icon-left {
            position: absolute;
            left: 1.1rem;
            color: #34d399;
            font-size: 0.98rem;
            pointer-events: none;
        }
        .btn-toggle-pass {
            position: absolute;
            right: 1.05rem;
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 0.98rem;
            cursor: pointer;
            transition: color 0.2s;
        }
        .btn-toggle-pass:hover {
            color: #34d399;
        }
        .form-input {
            width: 100%;
            background-color: #021813;
            border: 1px solid rgba(52, 211, 153, 0.28);
            color: #ffffff;
            border-radius: 0.9rem;
            padding: 0.85rem 2.75rem 0.85rem 2.85rem;
            font-family: inherit;
            font-size: 0.94rem;
            font-weight: 500;
            transition: all 0.25s ease;
        }
        .form-input::placeholder {
            color: rgba(203, 213, 225, 0.42);
        }
        .form-input:focus {
            border-color: #34d399;
            box-shadow: 0 0 18px rgba(52, 211, 153, 0.35);
            outline: none;
        }
        input.form-input:-webkit-autofill,
        input.form-input:-webkit-autofill:hover,
        input.form-input:-webkit-autofill:focus {
            -webkit-text-fill-color: #ffffff !important;
            -webkit-box-shadow: 0 0 0px 1000px #021813 inset !important;
        }
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            border: 1px solid rgba(52, 211, 153, 0.6);
            color: #ffffff;
            border-radius: 50px;
            padding: 0.9rem 1.5rem;
            font-family: inherit;
            font-weight: 700;
            font-size: 0.98rem;
            margin-top: 0.55rem;
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.38);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(52, 211, 153, 0.55);
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.16);
            border: 1px solid rgba(239, 68, 68, 0.42);
            color: #fca5a5;
            border-radius: 0.9rem;
            padding: 0.75rem 1rem;
            font-size: 0.84rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .footer-links {
            margin-top: 1.65rem;
            padding-top: 1.15rem;
            border-top: 1px solid rgba(52, 211, 153, 0.16);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.9rem;
            font-size: 0.86rem;
        }
        .footer-links a {
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }
        .link-daftar { color: #34d399; }
        .link-daftar:hover { color: #6ee7b7; }
        .link-beranda { color: #cbd5e1; }
        .link-beranda:hover { color: #ffffff; }
        .divider { color: rgba(203, 213, 225, 0.3); }
        .copyright {
            margin-top: 1.35rem;
            font-size: 0.75rem;
            color: rgba(203, 213, 225, 0.5);
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand-icon">
            <i class="fa-solid fa-user-shield"></i>
        </div>
        <h1 class="login-title">Login Pelapor</h1>
        <p class="login-subtitle">Masukkan Nama, Kelas &amp; Password Anda untuk masuk ke Portal Pelapor</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>Nama, Kelas, atau Password salah!</span>
            </div>
        <?php endif; ?>

        <form action="/7PHPLAPORKEBERSIHA-OOP/proses/prosesloginpelapor.php" method="POST">
            <div class="form-group">
                <label class="form-label" for="nama">NAMA PELAPOR</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user icon-left"></i>
                    <input type="text" id="nama" name="nama" class="form-input" placeholder="Contoh: nujul" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="kelas">KELAS / KATEGORI</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-graduation-cap icon-left"></i>
                    <input type="text" id="kelas" name="kelas" class="form-input" placeholder="Contoh: x rpl 2" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">PASSWORD</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock icon-left"></i>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Masukkan password" required>
                    <button type="button" class="btn-toggle-pass" onclick="togglePass()" title="Lihat/Sembunyikan Password">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span>Masuk ke Dashboard</span>
            </button>
        </form>

        <div class="footer-links">
            <a href="/7PHPLAPORKEBERSIHA-OOP/registerpelapor.php" class="link-daftar">
                <i class="fa-solid fa-user-plus"></i> Daftar Akun
            </a>
            <span class="divider">|</span>
            <a href="/7PHPLAPORKEBERSIHA-OOP/index.php" class="link-beranda">
                <i class="fa-solid fa-arrow-left"></i> Beranda Utama
            </a>
        </div>
    </div>

    <div class="copyright">
