<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$namapelapor = $_SESSION['namapelapor'] ?? 'Pelapor';
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4 mb-4" style="border-radius: 12px;">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold text-success"><i class="fa-solid fa-broom-ball me-2"></i>Portal Pelapor</span>
        <div class="dropdown">
            <button class="btn btn-light border dropdown-toggle fw-semibold text-success" type="button" data-bs-toggle="dropdown">
                <i class="fa-solid fa-user-circle me-1"></i> <?= htmlspecialchars($namapelapor); ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="profil.php">Profil Saya</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>