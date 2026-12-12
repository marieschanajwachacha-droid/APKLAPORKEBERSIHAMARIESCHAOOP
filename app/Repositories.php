<?php
class PelaporRepository extends BaseRepository
{
    public function findByNameClassAndPassword(string $name, string $className, string $password): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM pelapor WHERE namapelapor = ? AND kelas = ? AND password = ? LIMIT 1',
            'sss',
            [$name, $className, $password]
        );
    }

    public function findByNameAndClass(string $name, string $className): ?array
    {
        return $this->fetchOne('SELECT * FROM pelapor WHERE namapelapor = ? AND kelas = ? LIMIT 1', 'ss', [$name, $className]);
    }

    public function create(string $name, string $className, string $password = '123456', string $photo = ''): int
    {
        $stmt = $this->execute(
            'INSERT INTO pelapor (namapelapor, kelas, password, foto) VALUES (?, ?, ?, ?)',
            'ssss',
            [$name, $className, $password, $photo]
        );
        return $stmt->insert_id;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->execute('DELETE FROM pelapor WHERE idpelapor = ?', 'i', [$id]);
        return $stmt->affected_rows > 0;
    }
}

class UserRepository extends BaseRepository
{
    public function login(string $username, string $password): ?array
    {
        return $this->fetchOne('SELECT * FROM user WHERE username = ? AND password = ? LIMIT 1', 'ss', [$username, $password]);
    }

    public function all(): array
    {
        return $this->fetchAll('SELECT * FROM user ORDER BY iduser DESC');
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM user WHERE iduser = ? LIMIT 1', 'i', [$id]);
    }

    public function create(string $name, string $username, string $password, string $phone, string $address, string $photo = '', string $role = 'petugas'): bool
    {
        $stmt = $this->execute('INSERT INTO user (namauser, username, password, nohp, alamat, role, foto) VALUES (?, ?, ?, ?, ?, ?, ?)', 'sssssss', [$name, $username, $password, $phone, $address, $role, $photo]);
        return $stmt->affected_rows > 0;
    }

    public function update(int $id, string $name, string $username, string $phone, string $address, string $role, ?string $password = null): bool
    {
        if ($password !== null && $password !== '') {
            $stmt = $this->execute(
                'UPDATE user SET namauser = ?, username = ?, nohp = ?, alamat = ?, role = ?, password = ? WHERE iduser = ?',
                'ssssssi',
                [$name, $username, $phone, $address, $role, $password, $id]
            );
        } else {
            $stmt = $this->execute(
                'UPDATE user SET namauser = ?, username = ?, nohp = ?, alamat = ?, role = ? WHERE iduser = ?',
                'sssssi',
                [$name, $username, $phone, $address, $role, $id]
            );
        }
        return $stmt->affected_rows >= 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->execute('DELETE FROM user WHERE iduser = ?', 'i', [$id]);
        return $stmt->affected_rows > 0;
    }
}

class KategoriRepository extends BaseRepository
{
    public function all(): array { return $this->fetchAll('SELECT * FROM kategori ORDER BY idkategori DESC'); }
    public function find(int $id): ?array { return $this->fetchOne('SELECT * FROM kategori WHERE idkategori = ? LIMIT 1', 'i', [$id]); }
    public function findOrCreateByName(string $name): int
    {
        $row = $this->fetchOne('SELECT idkategori FROM kategori WHERE namakategori = ? LIMIT 1', 's', [$name]);
        if ($row) return (int)$row['idkategori'];
        $stmt = $this->execute('INSERT INTO kategori (namakategori, deskripsi) VALUES (?, ?)', 'ss', [$name, 'Ditambahkan dari laporan pelapor']);
        return $stmt->insert_id;
    }
    public function create(string $name, string $description): bool
    {
        $stmt = $this->execute('INSERT INTO kategori (namakategori, deskripsi) VALUES (?, ?)', 'ss', [$name, $description]);
        return $stmt->affected_rows > 0;
    }
    public function delete(int $id): bool
    {
        $stmt = $this->execute('DELETE FROM kategori WHERE idkategori = ?', 'i', [$id]);
        return $stmt->affected_rows > 0;
    }
}

class LokasiRepository extends BaseRepository
{
    public function all(): array { return $this->fetchAll('SELECT * FROM lokasi ORDER BY idlokasi DESC'); }
    public function find(int $id): ?array { return $this->fetchOne('SELECT * FROM lokasi WHERE idlokasi = ? LIMIT 1', 'i', [$id]); }
    public function findOrCreateByName(string $name): int
    {
        $row = $this->fetchOne('SELECT idlokasi FROM lokasi WHERE namalokasi = ? LIMIT 1', 's', [$name]);
        if ($row) return (int)$row['idlokasi'];
        $stmt = $this->execute('INSERT INTO lokasi (namalokasi, deskripsi, alamatlengkap) VALUES (?, ?, ?)', 'sss', [$name, 'Ditambahkan dari laporan pelapor', '-']);
        return $stmt->insert_id;
    }
    public function create(string $name, string $description, string $address): bool
    {
        $stmt = $this->execute('INSERT INTO lokasi (namalokasi, deskripsi, alamatlengkap) VALUES (?, ?, ?)', 'sss', [$name, $description, $address]);
        return $stmt->affected_rows > 0;
    }
    public function delete(int $id): bool
    {
        $stmt = $this->execute('DELETE FROM lokasi WHERE idlokasi = ?', 'i', [$id]);
        return $stmt->affected_rows > 0;
    }
}

class PelaporanRepository extends BaseRepository
{
    public function create(int $pelaporId, int $kategoriId, int $lokasiId, string $description, string $photo, string $status = 'Pending'): bool
    {
        $stmt = $this->execute('INSERT INTO pelaporan (idpelapor, idkategori, idlokasi, deskripsilengkap, foto, status) VALUES (?, ?, ?, ?, ?, ?)', 'iiisss', [$pelaporId, $kategoriId, $lokasiId, $description, $photo, $status]);
        return $stmt->affected_rows > 0;
    }

    public function updateResponse(int $id, string $status, string $response): bool
    {
        $stmt = $this->execute('UPDATE pelaporan SET status = ?, tanggapan = ? WHERE idpelaporan = ?', 'ssi', [$status, $response, $id]);
        return $stmt->affected_rows >= 0;
    }
}
