<?php
namespace App;

class Layanan {
    private $db;

    public function __construct(Database $database) {
        $this->db = $database->getConnection();
    }

    public function semua(): array {
        $rows = $this->db->query("SELECT * FROM layanan ORDER BY id ASC")->fetchAll();
        foreach ($rows as &$r) {
            $r['id'] = (int) $r['id'];
            $r['harga_per_kg'] = (int) $r['harga_per_kg'];
        }
        return $rows;
    }

    public function cariById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM layanan WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function tambah(string $nama, int $harga, string $estimasi): bool {
        $stmt = $this->db->prepare("INSERT INTO layanan (nama_layanan, harga_per_kg, estimasi) VALUES (?, ?, ?)");
        return $stmt->execute([$nama, $harga, $estimasi]);
    }

    public function ubah(int $id, string $nama, int $harga, string $estimasi): bool {
        $stmt = $this->db->prepare("UPDATE layanan SET nama_layanan = ?, harga_per_kg = ?, estimasi = ? WHERE id = ?");
        return $stmt->execute([$nama, $harga, $estimasi, $id]);
    }

    public function hapus(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM layanan WHERE id = ?");
        return $stmt->execute([$id]);
    }
}