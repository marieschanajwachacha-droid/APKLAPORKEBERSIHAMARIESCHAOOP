<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/helper.php';

(new Session())->requireRole(['admin']);

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';
$repository = new KategoriRepository();

if ($aksi === 'tambah') {
    $repository->create(trim($_POST['namakategori'] ?? ''), trim($_POST['deskripsi'] ?? ''));
    header('Location: ../views/user/kategori/index.php');
    exit;
}

if ($aksi === 'hapus') {
    $repository->delete((int)($_GET['id'] ?? 0));
    header('Location: ../views/user/kategori/index.php');
    exit;
}
