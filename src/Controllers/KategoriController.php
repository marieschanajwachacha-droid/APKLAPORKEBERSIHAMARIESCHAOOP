<?php
namespace App\Controllers;

use App\Models\Kategori;

class KategoriController
{
    private Kategori $categories;

    public function __construct(?Kategori $categories = null)
    {
        $this->categories = $categories ?? new Kategori();
    }

    public function index(): array
    {
        return $this->categories->all();
    }

    public function find(int $id): ?array
    {
        return $this->categories->find($id);
    }

    public function create(string $name, string $description): bool
    {
        return $this->categories->create($name, $description);
    }

    public function delete(int $id): bool
    {
        return $this->categories->delete($id);
    }
}
