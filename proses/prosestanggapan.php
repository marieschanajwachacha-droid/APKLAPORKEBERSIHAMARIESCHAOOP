<?php
require_once __DIR__ . '/../app/bootstrap.php';

$session = new Session();
$session->requireRole(['admin', 'petugas']);

if (isset($_POST['simpan_tanggapan'])) {
    $idPelaporan = (int)($_POST['idpelaporan'] ?? 0);
    $status = trim($_POST['status'] ?? 'Pending');
    $tanggapan = trim($_POST['tanggapan'] ?? '');
    if ($idPelaporan <= 0 || !in_array($status, ['Pending', 'Diproses', 'Selesai'], true)) {
        http_response_code(400);
        exit('Data penanganan laporan tidak valid.');
    }

    if (!(new PelaporanRepository())->updateResponse($idPelaporan, $status, $tanggapan)) {
        http_response_code(500);
        exit('Perubahan laporan gagal disimpan.');
    }
    header('Location: ../views/user/pelaporan/show.php?id=' . $idPelaporan);
    exit;
}

header('Location: ../views/user/pelaporan/index.php');
exit;
