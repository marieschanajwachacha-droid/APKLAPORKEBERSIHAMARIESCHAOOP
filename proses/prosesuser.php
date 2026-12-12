<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/helper.php';

$session = new Session();
$session->requireRole(['admin']);

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';
$repository = new UserRepository();

if ($aksi === 'tambah') {
    $name = trim($_POST['namauser'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $phone = trim($_POST['nohp'] ?? '');
    $address = trim($_POST['alamat'] ?? '');
    $role = trim($_POST['role'] ?? '');

    if ($name === '' || $username === '' || $password === '' || !in_array($role, ['admin', 'petugas'], true)) {
        header('Location: ../views/user/user/create.php?error=' . urlencode('Data akun tidak valid. Pilih role admin atau petugas.'));
        exit;
    }

    try {
        $photo = Upload::image($_FILES['foto'] ?? [], __DIR__ . '/../assets/images/user/', 'user');
        $repository->create(
            $name,
            $username,
            $password,
            $phone,
            $address,
            $photo ?? '',
            $role
        );
    } catch (Throwable $exception) {
        error_log('Gagal membuat akun pengelola: ' . $exception->getMessage());
        header('Location: ../views/user/user/create.php?error=' . urlencode('Akun gagal disimpan. Periksa apakah username sudah digunakan.'));
        exit;
    }
}

if ($aksi === 'edit') {
    $id = (int)($_POST['iduser'] ?? 0);
    $name = trim($_POST['namauser'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $phone = trim($_POST['nohp'] ?? '');
    $address = trim($_POST['alamat'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');

    if ($id <= 0 || $name === '' || $username === '' || !in_array($role, ['admin', 'petugas'], true)) {
        header('Location: ../views/user/user/edit.php?id=' . $id . '&error=' . urlencode('Data akun tidak valid.'));
        exit;
    }

    if ($id === (int)$session->get('iduser') && $role !== 'admin') {
        header('Location: ../views/user/user/edit.php?id=' . $id . '&error=' . urlencode('Role akun yang sedang digunakan tidak dapat diubah menjadi petugas.'));
        exit;
    }

    try {
        $repository->update($id, $name, $username, $phone, $address, $role, $password);
        if ($id === (int)$session->get('iduser')) {
            $session->set('username', $username);
            $session->set('namauser', $name);
        }
    } catch (Throwable $exception) {
        error_log('Gagal memperbarui akun pengelola: ' . $exception->getMessage());
        header('Location: ../views/user/user/edit.php?id=' . $id . '&error=' . urlencode('Perubahan akun gagal disimpan. Periksa apakah username sudah digunakan.'));
        exit;
    }
}

if ($aksi === 'hapus') {
    $repository->delete((int)($_GET['id'] ?? 0));
}

header('Location: ../views/user/user/index.php');
exit;
