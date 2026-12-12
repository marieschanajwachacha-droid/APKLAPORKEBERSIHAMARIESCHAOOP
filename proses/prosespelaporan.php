<?php
require_once __DIR__ . '/../app/bootstrap.php';

$session = new Session();
$session->requirePelapor();

if (($_GET['aksi'] ?? '') !== 'tambah_pelapor') {
    header('Location: ../views/pelapor/lapor.php');
    exit;
}

try {
    $kategoriId = (new KategoriRepository())->findOrCreateByName(trim($_POST['kategori'] ?? ''));
    $lokasiId = (new LokasiRepository())->findOrCreateByName(trim($_POST['lokasi'] ?? ''));
    $photo = Upload::image($_FILES['foto'] ?? [], __DIR__ . '/../assets/images/laporan/', 'laporan');

    $success = (new PelaporanRepository())->create(
        (int)$session->get('idpelapor'),
        $kategoriId,
        $lokasiId,
        trim($_POST['deskripsilengkap'] ?? ''),
        $photo ?? '',
        'Pending'
    );

    header('Location: ../views/pelapor/riwayatpelaporan.php?status=' . ($success ? 'sukses' : 'gagal'));
    exit;
} catch (Throwable $exception) {
    header('Location: ../views/pelapor/lapor.php?error=' . urlencode($exception->getMessage()));
    exit;
}
