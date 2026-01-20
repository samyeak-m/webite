<?php
class Database
{
    private $host     = "localhost";
    private $db_name  = "mandala";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection()
    {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
                ]
            );
            error_log('✅ Database connected successfully.');

            return $this->conn;
        } catch (PDOException $e) {
            $msg = addslashes($e->getMessage());
            echo "<script>console.error('❌ DB Connection Error: {$msg}');</script>";
            exit;
        }
    }
}
