<?php 
require_once "../../proses/koneksi.php"; 
include '../component/tamu/navbar.php'; 
$query = mysqli_query($koneksi, "SELECT * FROM lokasi ORDER BY idlokasi DESC");
?>
<div class="container py-5">
    <h3 class="fw-bold text-dark mb-4"><i class="fa-solid fa-map-marker-alt me-2 text-success"></i>Daftar Titik Lokasi Sekolah</h3>
    <div class="row g-4">
        <?php while($row = mysqli_fetch_assoc($query)): ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 16px; border-top: 4px solid #059669;">
                <h5 class="fw-bold text-success mb-2"><?= htmlspecialchars($row['namalokasi']); ?></h5>
                <p class="text-muted small mb-1"><b>Alamat/Detail:</b> <?= htmlspecialchars($row['alamatlengkap']); ?></p>
                <p class="text-muted small mb-0"><b>Keterangan:</b> <?= htmlspecialchars($row['keterangan']); ?></p>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include '../component/tamu/footer.php'; ?>