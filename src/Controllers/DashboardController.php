<?php
namespace App\Controllers;

use InvalidArgumentException;

class DashboardController
{
    public function viewForRole(string $role): string
    {
        return match ($role) {
            'admin' => 'views/user/dashboard/dashboardadmin.php',
            'petugas' => 'views/user/dashboard/dashboardpetugas.php',
            'pelapor' => 'views/pelapor/dashboardpelapor.php',
            default => throw new InvalidArgumentException('Role dashboard tidak dikenal.'),
        };
    }
}
