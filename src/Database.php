<?php
namespace App;

use PDO;
use PDOException;

class Database {
    private $host = 'localhost';
    private $db   = 'hola_laundry';
    private $user = 'root';
    private $pass = ''; // Default XAMPP kosong
    private $pdo;

    public function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4";
            $this->pdo = new PDO($dsn, $this->user, $this->pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Koneksi database gagal']);
            exit;
        }
    }

    public function getConnection() {
        return $this->pdo;
    }
}