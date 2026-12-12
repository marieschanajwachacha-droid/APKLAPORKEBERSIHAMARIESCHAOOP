    <?php
    $page = $_GET['p'] ?? 'home';

    if ($page === 'home') {
        require __DIR__ . '/views/landing/home.php';
    }