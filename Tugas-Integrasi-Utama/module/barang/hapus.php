<?php
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id > 0) {
    $db = new Database();
    $barang = $db->getBarangById($id);

    if ($barang) {
        if (!empty($barang["gambar"])) {
            $fileGambar = __DIR__ . "/../../gambar/" . basename($barang["gambar"]);
            if (is_file($fileGambar)) {
                unlink($fileGambar);
            }
        }
        $db->deleteBarang($id);
    }
}

header("Location: " . BASE_URL . "/barang/index");
exit;
?>