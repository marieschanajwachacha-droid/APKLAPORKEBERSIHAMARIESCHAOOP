<?php
namespace App\Controllers;

class AuthController
{
    private \Auth $auth;

    public function __construct(?\Auth $auth = null)
    {
        $this->auth = $auth ?? new \Auth();
    }

    public function loginUser(string $username, string $password, string $expectedRole = ''): bool
    {
        return $this->auth->loginUser($username, $password, $expectedRole);
    }

    public function loginPelapor(string $name, string $className, string $password): bool
    {
        return $this->auth->loginPelapor($name, $className, $password);
    }

    public function logout(): void
    {
        $this->auth->logout();
    }
}
