<?php
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$db = new Database();
$barang = $db->getBarangById($id);

if (!$barang) {
    echo "<h2>Data barang tidak ditemukan</h2>";
    echo '<p><a href="' . BASE_URL . '/barang/index">Kembali ke daftar barang</a></p>';
    return;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $hargaJual = (float)($_POST["harga_jual"] ?? 0);
    $hargaBeli = (float)($_POST["harga_beli"] ?? 0);
    $stok = (int)($_POST["stok"] ?? 0);
    $namaGambar = $barang["gambar"];

    if ($nama === "" || $kategori === "") {
        $error = "Nama barang dan kategori wajib diisi.";
    } else {
        if (isset($_FILES["file_gambar"]) && $_FILES["file_gambar"]["error"] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES["file_gambar"]["name"], PATHINFO_EXTENSION));
            $allowedExt = ["jpg", "jpeg", "png", "webp"];

            if (!in_array($ext, $allowedExt, true)) {
                $error = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
            } else {
                $namaBaru = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "", basename($_FILES["file_gambar"]["name"]));
                $tujuan = __DIR__ . "/../../gambar/" . $namaBaru;

                if (move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $tujuan)) {
                    // Hapus file gambar lama jika ada di folder gambar
                    if (!empty($barang["gambar"])) {
                        $fileLama = __DIR__ . "/../../gambar/" . basename($barang["gambar"]);
                        if (is_file($fileLama)) {
                            unlink($fileLama);
                        }
                    }
                    $namaGambar = $namaBaru;
                } else {
                    $error = "Gagal mengunggah gambar baru.";
                }
            }
        }

        if ($error === "") {
            try {
                $berhasil = $db->updateBarang($id, [
                    "kategori" => $kategori,
                    "nama" => $nama,
                    "gambar" => $namaGambar,
                    "harga_beli" => $hargaBeli,
                    "harga_jual" => $hargaJual,
                    "stok" => $stok
                ]);

                if ($berhasil) {
                    header("Location: " . BASE_URL . "/barang/index");
                    exit;
                }
                $error = "Perubahan data gagal disimpan.";
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $error = "Terjadi kesalahan saat memperbarui data.";
            }
        }
    }
}

$form = new Form("", "Simpan Perubahan");
$form->addField("nama", "Nama Barang", "text", [], true, $_POST["nama"] ?? $barang["nama"]);
$form->addField("kategori", "Kategori", "select", [
    "Komputer" => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone"
], true, $_POST["kategori"] ?? $barang["kategori"]);
$form->addField("harga_jual", "Harga Jual", "number", [], true, $_POST["harga_jual"] ?? $barang["harga_jual"]);
$form->addField("harga_beli", "Harga Beli", "number", [], true, $_POST["harga_beli"] ?? $barang["harga_beli"]);
$form->addField("stok", "Stok", "number", [], true, $_POST["stok"] ?? $barang["stok"]);
$form->addField("file_gambar", "Ganti Gambar (Opsional)", "file", [], false);
?>

<div class="page-header">
    <h2>Ubah Barang</h2>
    <a href="<?= BASE_URL ?>/barang/index" class="btn">Kembali</a>
</div>

<?php if ($error !== ""): ?>
    <p class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>

<?php if (!empty($barang["gambar"])): ?>
    <div class="current-image">
        <p>Gambar saat ini:</p>
        <img src="<?= BASE_URL ?>/gambar/<?= htmlspecialchars(basename($barang["gambar"]), ENT_QUOTES, "UTF-8") ?>" alt="Gambar barang" class="thumb">
    </div>
<?php endif; ?>

<?php $form->displayForm(); ?>