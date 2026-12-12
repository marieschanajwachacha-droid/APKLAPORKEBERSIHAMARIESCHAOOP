<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /7PHPLAPORKEBERSIHA-OOP/loginpelapor.php');
    exit;
}

$authController = new \App\Controllers\AuthController();
$success = $authController->loginPelapor(
    $_POST['nama'] ?? '',
    $_POST['kelas'] ?? '',
    $_POST['password'] ?? ''
);

header('Location: ' . ($success
    ? '/7PHPLAPORKEBERSIHA-OOP/views/pelapor/dashboardpelapor.php'
    : '/7PHPLAPORKEBERSIHA-OOP/loginpelapor.php?error=salah'));
exit;
