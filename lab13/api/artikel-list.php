<?php
require_once __DIR__ . '/../../config.php';
if (!isset($db)) {
    require_once __DIR__ . '/../../class/Database.php';
    $db = new Database();
}
header('Content-Type: application/json; charset=utf-8');

try {
    // Sesuaikan dengan mekanisme koneksi pada proyek Anda.
    $prop = new ReflectionProperty($db, 'conn');
    $conn = $prop->getValue($db);

    $keyword = trim($_GET['q'] ?? '');
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $perPage = 2;

    $page = ($page && $page > 0) ? $page : 1;
    $offset = ($page - 1) * $perPage;
    $like = '%' . $keyword . '%';

    // Hitung seluruh data yang cocok untuk menentukan jumlah halaman.
    $countSql = "SELECT COUNT(*) AS total
                 FROM artikel
                 WHERE judul LIKE ?";
    $countStmt = $conn->prepare($countSql);
    $countStmt->bind_param("s", $like);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $total = (int) $countResult->fetch_assoc()['total'];
    $countStmt->close();

    // Ambil data untuk halaman yang diminta.
    $dataSql = "SELECT id, judul, isi
                FROM artikel
                WHERE judul LIKE ?
                ORDER BY id DESC
                LIMIT ? OFFSET ?";
    $dataStmt = $conn->prepare($dataSql);
    $dataStmt->bind_param("sii", $like, $perPage, $offset);
    $dataStmt->execute();
    $result = $dataStmt->get_result();

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    $dataStmt->close();

    $totalPages = (int) ceil($total / $perPage);

    echo json_encode([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ]);
}