<?php 
require_once "../../proses/koneksi.php"; 
include '../component/tamu/navbar.php'; 
$query = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY idkategori DESC");
?>
<div class="container py-5">
    <h3 class="fw-bold text-dark mb-4"><i class="fa-solid fa-list me-2 text-success"></i>Daftar Kategori Permasalahan</h3>
    <div class="row g-4">
        <?php while($row = mysqli_fetch_assoc($query)): ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 16px; border-top: 4px solid #059669;">
                <h5 class="fw-bold text-success mb-2"><?= htmlspecialchars($row['namakategori']); ?></h5>
                <p class="text-muted small mb-3"><?= htmlspecialchars($row['deskripsi']); ?></p>
                <a href="detilkategori.php?id=<?= $row['idkategori']; ?>" class="btn btn-outline-success btn-sm mt-auto rounded-pill fw-semibold">Lihat Detail &rarr;</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include '../component/tamu/footer.php'; ?>