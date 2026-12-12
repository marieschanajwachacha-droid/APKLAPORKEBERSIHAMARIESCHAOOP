<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$namauser = $_SESSION['namauser'] ?? $_SESSION['username'] ?? 'Admin';
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4 mb-4" style="border-radius: 12px;">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold text-success"><i class="fa-solid fa-shield-halved me-2"></i>Panel Pengelola</span>
        <div class="dropdown">
            <button class="btn btn-light border dropdown-toggle fw-semibold text-success" type="button" data-bs-toggle="dropdown">
                <i class="fa-solid fa-user-shield me-1"></i> <?= htmlspecialchars($namauser); ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item text-danger" href="/7PHPLAPORKEBERSIHA-OOP/proses/logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>