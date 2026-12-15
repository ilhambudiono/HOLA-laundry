<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../vendor/autoload.php';

use App\Auth;
use App\Database;
use App\Layanan;

if (!Auth::check()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$db = new Database();
$layananModel = new Layanan($db);
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    echo json_encode($layananModel->semua());
    exit;
}

if (!Auth::isAdmin()) {
    http_response_code(403);
    echo json_encode(['error' => 'Hanya Admin yang dapat mengubah data layanan.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];

if ($method === 'POST') {
    $nama = trim($input['nama_layanan'] ?? '');
    $harga = (int) ($input['harga_per_kg'] ?? 0);
    $estimasi = trim($input['estimasi'] ?? '');
    if (!$nama || $harga <= 0 || !$estimasi) {
        http_response_code(400);
        echo json_encode(['error' => 'Semua kolom layanan wajib diisi.']);
        exit;
    }
    $layananModel->tambah($nama, $harga, $estimasi);
    echo json_encode(['status' => 'ok']);
    exit;
}

if ($method === 'PUT') {
    $id = (int) ($input['id'] ?? 0);
    $nama = trim($input['nama_layanan'] ?? '');
    $harga = (int) ($input['harga_per_kg'] ?? 0);
    $estimasi = trim($input['estimasi'] ?? '');
    $layananModel->ubah($id, $nama, $harga, $estimasi);
    echo json_encode(['status' => 'ok']);
    exit;
}

if ($method === 'DELETE') {
    $id = (int) ($input['id'] ?? 0);
    $layananModel->hapus($id);
    echo json_encode(['status' => 'ok']);
    exit;
}