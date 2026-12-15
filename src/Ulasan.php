<?php
namespace App;

class Ulasan {
    private $db;

    public function __construct(Database $database) {
        $this->db = $database->getConnection();
    }

    public function semua() {
        $stmt = $this->db->query("SELECT id, nama, resi_4digit AS resi, rating, kategori, komentar FROM ulasan ORDER BY id DESC");
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $r['id'] = (int) $r['id'];
            $r['rating'] = (int) $r['rating'];
        }
        return $rows;
    }

    public function sudahDiulas(string $resi): bool {
        $stmt = $this->db->prepare("SELECT id FROM ulasan WHERE resi_4digit = ?");
        $stmt->execute([$resi]);
        return (bool) $stmt->fetch();
    }

    public function tambah(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO ulasan (resi_4digit, nama, rating, kategori, komentar) VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['resi'],
            $data['nama'],
            (int) $data['rating'],
            $data['kategori'],
            $data['komentar']
        ]);
    }

    public function hapus(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM ulasan WHERE id = ?");
        return $stmt->execute([$id]);
    }
}