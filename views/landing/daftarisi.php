<?php require_once "../../proses/koneksi.php"; include '../component/tamu/navbar.php'; ?>
<div class="container py-5">
    <div class="card border-0 shadow-sm p-4" style="border-radius: 16px; border-top: 4px solid #059669;">
        <h3 class="fw-bold text-success mb-3"><i class="fa-solid fa-sitemap me-2"></i>Daftar Isi / Peta Situs</h3>
        <p class="text-muted">Berikut adalah daftar seluruh halaman dan menu yang tersedia di dalam aplikasi:</p>
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><a href="home.php" class="text-decoration-none text-success fw-semibold">Beranda Utama</a></li>
            <li class="list-group-item"><a href="daftarlaporan.php" class="text-decoration-none text-success fw-semibold">Daftar Laporan Pengaduan</a></li>
            <li class="list-group-item"><a href="daftarkategori.php" class="text-decoration-none text-success fw-semibold">Daftar Kategori Masalah</a></li>
            <li class="list-group-item"><a href="daftarlokasi.php" class="text-decoration-none text-success fw-semibold">Daftar Titik Lokasi Sekolah</a></li>
            <li class="list-group-item"><a href="tentang.php" class="text-decoration-none text-success fw-semibold">Tentang Aplikasi</a></li>
            <li class="list-group-item"><a href="kontak.php" class="text-decoration-none text-success fw-semibold">Kontak & Pengaduan Cepat</a></li>
            <li class="list-group-item"><a href="../auth/loginpelapor.php" class="text-decoration-none text-success fw-semibold">Login Pelapor / Siswa</a></li>
            <li class="list-group-item"><a href="../auth/loginuser.php" class="text-decoration-none text-success fw-semibold">Login Admin / Petugas</a></li>
        </ul>
    </div>
</div>
<?php include '../component/tamu/footer.php'; ?>