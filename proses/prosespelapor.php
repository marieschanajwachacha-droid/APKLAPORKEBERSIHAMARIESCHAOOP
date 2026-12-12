<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/helper.php';

(new Session())->requireRole(['admin']);

$aksi = $_GET['aksi'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if ($aksi === 'hapus' && $id > 0) {
    (new PelaporRepository())->delete($id);
}

header('Location: ../views/user/pelapor/index.php');
exit;
