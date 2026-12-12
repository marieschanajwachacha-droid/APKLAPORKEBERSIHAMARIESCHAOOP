<?php
namespace App\Controllers;

use App\Models\Pelaporan;

class PelaporanController
{
    private Pelaporan $reports;

    public function __construct(?Pelaporan $reports = null)
    {
        $this->reports = $reports ?? new Pelaporan();
    }

    public function create(int $reporterId, int $categoryId, int $locationId, string $description, string $photo, string $status = 'Pending'): bool
    {
        return $this->reports->create($reporterId, $categoryId, $locationId, $description, $photo, $status);
    }

    public function updateResponse(int $id, string $status, string $response): bool
    {
        return $this->reports->updateResponse($id, $status, $response);
    }
}
