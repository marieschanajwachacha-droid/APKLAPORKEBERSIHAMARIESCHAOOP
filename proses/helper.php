<?php
require_once __DIR__ . '/../app/bootstrap.php';

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function pesan_alert($pesan, $url) {
    echo '<script>alert(' . json_encode($pesan) . '); window.location.href=' . json_encode($url) . ';</script>';
    exit;
}

function checkAdminOnly() {
    (new Session())->requireRole(['admin']);
}

function checkAdminOrPetugas() {
    (new Session())->requireRole(['admin', 'petugas']);
}

function checkLoginPelapor() {
    (new Session())->requirePelapor();
}
