<?php
require_once __DIR__ . '/../app/bootstrap.php';

try {
    $koneksi = Database::getInstance()->getConnection();
} catch (RuntimeException $exception) {
    die($exception->getMessage());
}
