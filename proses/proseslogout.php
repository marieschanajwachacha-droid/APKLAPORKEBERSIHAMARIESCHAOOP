<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';

(new \App\Controllers\AuthController())->logout();
header('Location: /7PHPLAPORKEBERSIHA-OOP/index.php');
exit;
