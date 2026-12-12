<?php 
require_once "../../proses/koneksi.php"; 
include '../component/tamu/navbar.php'; 
$id = $_GET['id'] ?? 0;
$query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE idkategori = '$id'");
$data = mysqli_fetch_assoc($query);
?>
<div class="container py-5">
    <div class="card border-0 shadow-sm p-4 mx-auto" style="max-width: 700px; border-radius: 16px; border-top: 4px solid #059669;">
        <?php if($data): ?>
            <h3 class="fw-bold text-success mb-2"><?= htmlspecialchars($data['namakategori']); ?></h3>
            <hr>
            <p class="text-secondary mb-4"><?= htmlspecialchars($data['deskripsi']); ?></p>
            <a href="daftarkategori.php" class="btn btn-outline-success btn-sm rounded-pill px-4 fw-semibold">&larr; Kembali ke Daftar Kategori</a>
        <?php else: ?>
            <p class="text-danger text-center">Kategori tidak ditemukan.</p>
        <?php endif; ?>
    </div>
</div>
<?php include '../component/tamu/footer.php'; ?>