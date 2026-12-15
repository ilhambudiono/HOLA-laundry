<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../vendor/autoload.php';

use App\Auth;
use App\Database;
use App\Ulasan;
use App\User;

if (!Auth::isAdmin()) {
    http_response_code(403);
    echo json_encode(['error' => 'Akses ditolak. Khusus Admin.']);
    exit;
}

$db = new Database();
$userModel = new User($db);
$ulasanModel = new Ulasan($db);
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    echo json_encode([
        'users'  => $userModel->semua(),
        'ulasan' => $ulasanModel->semua()
    ]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];

if ($method === 'POST') {
    $username = trim($input['username'] ?? '');
    $password = trim($input['password'] ?? '');
    $nama = trim($input['nama_lengkap'] ?? '');
    $role = ($input['role'] ?? 'kasir') === 'admin' ? 'admin' : 'kasir';

    if (!$username || strlen($password) < 4 || !$nama) {
        http_response_code(400);
        echo json_encode(['error' => 'Username, nama lengkap, dan password (min 4 karakter) wajib diisi.']);
        exit;
    }
    try {
        $userModel->tambah($username, $password, $nama, $role);
        echo json_encode(['status' => 'ok']);
    } catch (\PDOException $e) {
        http_response_code(400);
        echo json_encode(['error' => 'Username sudah digunakan.']);
    }
    exit;
}

if ($method === 'DELETE') {
    $tipe = $input['tipe'] ?? '';
    $id = (int) ($input['id'] ?? 0);

    if ($tipe === 'user') {
        if ($id === Auth::user()['id']) {
            http_response_code(400);
            echo json_encode(['error' => 'Tidak bisa menghapus akun sendiri yang sedang login.']);
            exit;
        }
        $userModel->hapus($id);
        echo json_encode(['status' => 'ok']);
        exit;
    }

    if ($tipe === 'ulasan') {
        $ulasanModel->hapus($id);
        echo json_encode(['status' => 'ok']);
        exit;
    }
}