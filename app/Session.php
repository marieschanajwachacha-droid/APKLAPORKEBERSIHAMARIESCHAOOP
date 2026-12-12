<?php
class Session
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function set(string $key, mixed $value): void { $_SESSION[$key] = $value; }
    public function get(string $key, mixed $default = null): mixed { return $_SESSION[$key] ?? $default; }
    public function has(string $key): bool { return isset($_SESSION[$key]); }
    public function remove(string $key): void { unset($_SESSION[$key]); }
    public function destroy(): void { session_unset(); session_destroy(); }

    public function requireUser(): void
    {
        if (!$this->has('username')) {
            header('Location: /7PHPLAPORKEBERSIHA-OOP/loginuser.php');
            exit;
        }

        $this->requireRole(['admin', 'petugas']);
    }

    public function requireRole(array $roles): void
    {
        if (!$this->has('username')) {
            header('Location: /7PHPLAPORKEBERSIHA-OOP/loginuser.php');
            exit;
        }

        if (!in_array($this->get('role'), $roles, true)) {
            http_response_code(403);
            exit('Anda tidak memiliki izin untuk mengakses halaman ini.');
        }
    }

    public function requirePelapor(): void
    {
        if (!$this->has('idpelapor')) {
            header('Location: /7PHPLAPORKEBERSIHA-OOP/loginpelapor.php');
            exit;
        }
    }

    public function requireAuthenticated(): void
    {
        if (!$this->has('username') && !$this->has('idpelapor')) {
            header('Location: /7PHPLAPORKEBERSIHA-OOP/loginuser.php');
            exit;
        }
    }
}
