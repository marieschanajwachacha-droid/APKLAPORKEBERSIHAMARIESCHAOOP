<?php
namespace App\Controllers;

use App\Models\User;

class UserController
{
    private User $users;

    public function __construct(?User $users = null)
    {
        $this->users = $users ?? new User();
    }

    public function index(): array
    {
        return $this->users->all();
    }

    public function create(string $name, string $username, string $password, string $phone, string $address, string $photo = '', string $role = 'petugas'): bool
    {
        return $this->users->create($name, $username, $password, $phone, $address, $photo, $role);
    }

    public function delete(int $id): bool
    {
        return $this->users->delete($id);
    }
}
