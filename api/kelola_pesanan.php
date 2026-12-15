<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../vendor/autoload.php';

use App\Auth;
use App\Database;
use App\Layanan;
use App\Pesanan;

if (!Auth::check()) {
    http_response_code(401);
    echo json_encode(['error' => 'Sesi habis, silakan login ulang.']);
    exit;
}

$db = new Database();
$pesananModel = new Pesanan($db);
$layananModel = new Layanan($db);
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    echo json_encode([
        'pesanan'   => $pesananModel->semua(),
        'ringkasan' => $pesananModel->ringkasan()
    ]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];

if ($method === 'POST') {
    $nama = trim($input['nama'] ?? '');
    $layananId = (int) ($input['layanan_id'] ?? 0);
    $berat = (float) ($input['berat'] ?? 0);
    $lunas = (int) ($input['lunas'] ?? 0);

    $layanan = $layananModel->cariById($layananId);
    if (!$nama || !$layanan || $berat <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Lengkapi nama pelanggan, layanan, dan berat dengan benar.']);
        exit;
    }

    $hasil = $pesananModel->tambah($nama, $layanan['nama_layanan'], (int) $layanan['harga_per_kg'], $berat, $lunas);
    echo json_encode(['status' => 'ok', 'data' => $hasil]);
    exit;
}

if ($method === 'PUT') {
    $id = (int) ($input['id'] ?? 0);
    $step = (int) ($input['step'] ?? 0);
    $lunas = (int) ($input['lunas'] ?? 0);
    $pesananModel->updateStatus($id, $step, $lunas);
    echo json_encode(['status' => 'ok']);
    exit;
}

if ($method === 'DELETE') {
    if (!Auth::isAdmin()) {
        http_response_code(403);
        echo json_encode(['error' => 'Hanya Admin yang boleh menghapus pesanan.']);
        exit;
    }
    $id = (int) ($input['id'] ?? 0);
    $pesananModel->hapus($id);
    echo json_encode(['status' => 'ok']);
    exit;
}