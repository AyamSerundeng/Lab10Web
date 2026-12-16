<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$allowed = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
$writeMethods = ['POST', 'PUT', 'PATCH', 'DELETE'];
$adminOnlyMethods = ['PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $allowed, true)) {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

if (in_array($method, $writeMethods, true)) {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!isset($_SESSION['user'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    $sessionToken = $_SESSION['csrf_token'] ?? '';
    $clientToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if ($sessionToken === '' || !hash_equals($sessionToken, $clientToken)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Token CSRF tidak valid'
        ]);
        exit;
    }

    if (in_array($method, $adminOnlyMethods, true) && (($_SESSION['user']['role'] ?? '') !== 'admin')) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Akses ditolak, hanya admin yang diizinkan'
        ]);
        exit;
    }
}

try {
    $db = new Database();

    if ($method === 'GET') {
        echo json_encode([
            'success' => true,
            'data' => $db->getAllArticles()
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);
            exit;
        }

        $id = $db->insertArtikel($judul, $isi);

        if ($id > 0) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id' => $id
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ]);
        }
        exit;
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
        exit;
    }

    if ($method === 'DELETE') {
        if ($db->findArtikelById($id) === null) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ]);
            exit;
        }

        $deleted = $db->deleteArtikel($id);

        if ($deleted > 0) {
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil dihapus',
                'id' => $id
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menghapus artikel'
            ]);
        }
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $judul = trim($input['judul'] ?? '');
    $isi = trim($input['isi'] ?? '');

    if ($judul === '' || $isi === '') {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Judul dan isi wajib diisi'
        ]);
        exit;
    }

    if ($db->findArtikelById($id) === null) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Artikel tidak ditemukan'
        ]);
        exit;
    }

    $db->updateArtikel($id, $judul, $isi);

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Artikel berhasil diperbarui',
        'id' => $id
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}