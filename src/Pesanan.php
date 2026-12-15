<?php
namespace App;

class Pesanan {
    private $db;

    public function __construct(Database $database) {
        $this->db = $database->getConnection();
    }

    public function cariByResi(string $resi) {
        $stmt = $this->db->prepare("SELECT * FROM pesanan WHERE resi_4digit = ?");
        $stmt->execute([$resi]);
        $data = $stmt->fetch();

        if ($data) {
            $data['lunas'] = (bool) $data['lunas'];
            $data['step']  = (int) $data['step'];
            $data['berat'] = (float) $data['berat'];
            $data['total'] = (int) $data['total'];
        }
        return $data ?: null;
    }

    public function semua(): array {
        $rows = $this->db->query("SELECT * FROM pesanan ORDER BY id DESC")->fetchAll();
        foreach ($rows as &$r) {
            $r['id']    = (int) $r['id'];
            $r['lunas'] = (int) $r['lunas'];
            $r['step']  = (int) $r['step'];
            $r['berat'] = (float) $r['berat'];
            $r['total'] = (int) $r['total'];
        }
        return $rows;
    }

    public function tambah(string $nama, string $namaLayanan, int $hargaPerKg, float $berat, int $lunas): array {
        // Generate 4 digit resi unik
        do {
            $resi4 = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
        } while ($this->cariByResi($resi4) !== null);

        $kode = 'HOLA-' . date('dmy') . '-' . $resi4;
        $total = (int) round($berat * $hargaPerKg);

        $stmt = $this->db->prepare(
            "INSERT INTO pesanan (resi_4digit, kode, nama, layanan, berat, total, lunas, step) VALUES (?, ?, ?, ?, ?, ?, ?, 0)"
        );
        $stmt->execute([$resi4, $kode, $nama, $namaLayanan, $berat, $total, $lunas]);

        return ['resi_4digit' => $resi4, 'kode' => $kode, 'total' => $total];
    }

    public function updateStatus(int $id, int $step, int $lunas): bool {
        $stmt = $this->db->prepare("UPDATE pesanan SET step = ?, lunas = ? WHERE id = ?");
        return $stmt->execute([$step, $lunas, $id]);
    }

    public function hapus(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM pesanan WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function ringkasan(): array {
        $lunas = (int) $this->db->query("SELECT COALESCE(SUM(total), 0) FROM pesanan WHERE lunas = 1")->fetchColumn();
        $belum = (int) $this->db->query("SELECT COALESCE(SUM(total), 0) FROM pesanan WHERE lunas = 0")->fetchColumn();
        $totalOrder = (int) $this->db->query("SELECT COUNT(*) FROM pesanan")->fetchColumn();
        $aktif = (int) $this->db->query("SELECT COUNT(*) FROM pesanan WHERE step < 2")->fetchColumn();

        return [
            'pendapatan_lunas' => $lunas,
            'piutang_belum'    => $belum,
            'total_pesanan'    => $totalOrder,
            'pesanan_aktif'    => $aktif
        ];
    }
}