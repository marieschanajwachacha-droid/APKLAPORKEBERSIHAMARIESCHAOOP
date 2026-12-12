<?php
namespace App\Controllers;

use App\Models\Pelaporan;

class LaporanController
{
    private Pelaporan $reports;

    public function __construct(?Pelaporan $reports = null)
    {
        $this->reports = $reports ?? new Pelaporan();
    }

    public function between(string $startDate, string $endDate): array
    {
        return $this->reports->allBetween($startDate, $endDate);
    }
}
