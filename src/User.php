<?php
namespace App;

class User {
    private $db;

    public function __construct(Database $database) {
        $this->db = $database->getConnection();
        $this->seedDefaultUsers();
    }

    private function seedDefaultUsers(): void {
        $count = (int) $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        if ($count === 0) {
            $this->tambah('admin', 'admin123', 'Administrator Utama', 'admin');
            $this->tambah('kasir', 'kasir123', 'Kasir Gerai 1', 'kasir');
        }
    }

    public function cariByUsername(string $username): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch() ?: null;
    }

    public function semua(): array {
        return $this->db->query("SELECT id, username, nama_lengkap, role FROM users ORDER BY id ASC")->fetchAll();
    }

    public function tambah(string $username, string $password, string $namaLengkap, string $role): bool {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$username, $hash, $namaLengkap, $role]);
    }

    public function hapus(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
}