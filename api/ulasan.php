<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Pesanan;
use App\Ulasan;

$db = new Database();
$ulasanModel = new Ulasan($db);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode($ulasanModel->semua());
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $resi = $input['resi'] ?? '';

    $pesananModel = new Pesanan($db);
    $pesanan = $pesananModel->cariByResi($resi);

    if (!$pesanan) {
        http_response_code(400);
        echo json_encode(['error' => 'Resi tidak ditemukan.']);
        exit;
    }
    if ($pesanan['step'] < 2) {
        http_response_code(400);
        echo json_encode(['error' => 'Cucian belum selesai. Ulasan bisa diisi setelah status Selesai.']);
        exit;
    }
    if ($ulasanModel->sudahDiulas($resi)) {
        http_response_code(400);
        echo json_encode(['error' => 'Resi ini sudah pernah diulas.']);
        exit;
    }

    $ulasanModel->tambah($input);
    echo json_encode(['status' => 'ok']);
    exit;
}