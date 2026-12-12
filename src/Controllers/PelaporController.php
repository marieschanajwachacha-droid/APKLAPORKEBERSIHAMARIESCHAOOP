<?php
namespace App\Controllers;

use App\Models\Pelapor;

class PelaporController
{
    private Pelapor $pelapors;

    public function __construct(?Pelapor $pelapors = null)
    {
        $this->pelapors = $pelapors ?? new Pelapor();
    }

    public function findByNameAndClass(string $name, string $className): ?array
    {
        return $this->pelapors->findByNameAndClass($name, $className);
    }

    public function create(string $name, string $className, string $photo = ''): int
    {
        return $this->pelapors->create($name, $className, $photo);
    }

    public function delete(int $id): bool
    {
        return $this->pelapors->delete($id);
    }
}
