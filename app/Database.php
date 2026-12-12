<?php
class Database
{
    private static ?Database $instance = null;
    private mysqli $connection;

    private function __construct()
    {
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $database = 'Laporkebersihan-oop';

        mysqli_report(MYSQLI_REPORT_OFF);
        $this->connection = mysqli_connect($host, $user, $pass, $database);
        if (!$this->connection) {
            throw new RuntimeException('Koneksi database gagal: ' . mysqli_connect_error());
        }
        $this->connection->set_charset('utf8mb4');
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): mysqli
    {
        return $this->connection;
    }
}
