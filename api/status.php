<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Pesanan;

$resi = $_GET['resi'] ?? '';
if (!preg_match('/^\d{4}$/', $resi)) {
    http_response_code(400);
    echo json_encode(['error' => 'Resi harus 4 angka.']);
    exit;
}

$db = new Database();
$pesanan = new Pesanan($db);
$hasil = $pesanan->cariByResi($resi);

if (!$hasil) {
    http_response_code(404);
    echo json_encode(['error' => 'Resi tidak ditemukan. Periksa lagi angka di struk nota kamu.']);
    exit;
}

echo json_encode($hasil);