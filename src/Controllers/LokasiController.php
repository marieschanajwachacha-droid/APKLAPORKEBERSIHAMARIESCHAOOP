<?php
namespace App\Controllers;

use App\Models\Lokasi;

class LokasiController
{
    private Lokasi $locations;

    public function __construct(?Lokasi $locations = null)
    {
        $this->locations = $locations ?? new Lokasi();
    }

    public function index(): array
    {
        return $this->locations->all();
    }

    public function find(int $id): ?array
    {
        return $this->locations->find($id);
    }

    public function create(string $name, string $description, string $address): bool
    {
        return $this->locations->create($name, $description, $address);
    }

    public function delete(int $id): bool
    {
        return $this->locations->delete($id);
    }
}
