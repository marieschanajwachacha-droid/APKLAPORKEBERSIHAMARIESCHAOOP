<?php
abstract class BaseRepository
{
    protected mysqli $db;

    public function __construct(?mysqli $connection = null)
    {
        $this->db = $connection ?? Database::getInstance()->getConnection();
    }

    protected function execute(string $sql, string $types = '', array $params = []): mysqli_stmt
    {
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Gagal menyiapkan query: ' . $this->db->error);
        }
        if ($params !== []) {
            $stmt->bind_param($types, ...$params);
        }
        if (!$stmt->execute()) {
            throw new RuntimeException('Gagal menjalankan query: ' . $stmt->error);
        }
        return $stmt;
    }

    protected function fetchAll(string $sql, string $types = '', array $params = []): array
    {
        $stmt = $this->execute($sql, $types, $params);
        $result = $stmt->get_result();
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    protected function fetchOne(string $sql, string $types = '', array $params = []): ?array
    {
        $rows = $this->fetchAll($sql, $types, $params);
        return $rows[0] ?? null;
    }
}
