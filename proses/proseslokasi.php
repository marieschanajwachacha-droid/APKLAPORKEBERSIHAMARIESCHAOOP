<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/helper.php';

(new Session())->requireRole(['admin']);

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';
$repository = new LokasiRepository();

if ($aksi === 'tambah') {
    $repository->create(
        trim($_POST['namalokasi'] ?? ''),
        trim($_POST['deskripsi'] ?? ''),
        trim($_POST['alamatlengkap'] ?? '')
    );
    header('Location: ../views/user/lokasi/index.php');
    exit;
}

if ($aksi === 'hapus') {
    $repository->delete((int)($_GET['id'] ?? 0));
    header('Location: ../views/user/lokasi/index.php');
    exit;
}
