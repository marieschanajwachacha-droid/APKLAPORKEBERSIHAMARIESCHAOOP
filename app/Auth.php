<?php
class Auth
{
    private Session $session;
    private PelaporRepository $pelapors;
    private UserRepository $users;

    public function __construct()
    {
        $this->session = new Session();
        $this->pelapors = new PelaporRepository();
        $this->users = new UserRepository();
    }

    public function loginPelapor(string $name, string $className, string $password): bool
    {
        $data = $this->pelapors->findByNameClassAndPassword(trim($name), trim($className), trim($password));
        if (!$data) return false;
        $this->session->set('login_pelapor', true);
        $this->session->set('idpelapor', (int)$data['idpelapor']);
        $this->session->set('id_pelapor', (int)$data['idpelapor']);
        $this->session->set('namapelapor', $data['namapelapor']);
        $this->session->set('nama', $data['namapelapor']);
        $this->session->set('kelas', $data['kelas']);
        $this->session->set('role', 'pelapor');
        $this->session->set('status_login', 'aktif');
        return true;
    }

    public function loginUser(string $username, string $password, string $expectedRole = ''): bool
    {
        $data = $this->users->login(trim($username), trim($password));
        if (
            !$data
            || !in_array($data['role'] ?? '', ['admin', 'petugas'], true)
            || ($expectedRole !== '' && $data['role'] !== $expectedRole)
        ) {
            return false;
        }
        $this->session->set('iduser', (int)$data['iduser']);
        $this->session->set('namauser', $data['namauser']);
        $this->session->set('username', $data['username']);
        $this->session->set('role', $data['role']);
        return true;
    }

    public function logout(): void { $this->session->destroy(); }
}
