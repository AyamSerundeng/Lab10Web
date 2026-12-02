<?php
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $hargaJual = (float)($_POST["harga_jual"] ?? 0);
    $hargaBeli = (float)($_POST["harga_beli"] ?? 0);
    $stok = (int)($_POST["stok"] ?? 0);
    $namaGambar = "";

    if ($nama === "" || $kategori === "") {
        $error = "Nama barang dan kategori wajib diisi.";
    } else {
        if (isset($_FILES["file_gambar"]) && $_FILES["file_gambar"]["error"] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES["file_gambar"]["name"], PATHINFO_EXTENSION));
            $allowedExt = ["jpg", "jpeg", "png", "webp"];

            if (!in_array($ext, $allowedExt, true)) {
                $error = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
            } else {
                $namaGambar = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "", basename($_FILES["file_gambar"]["name"]));
                $tujuan = __DIR__ . "/../../gambar/" . $namaGambar;
                if (!move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $tujuan)) {
                    $error = "Gagal mengunggah file gambar ke folder gambar.";
                }
            }
        }

        if ($error === "") {
            try {
                $db = new Database();
                $berhasil = $db->insertBarang([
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
                $error = "Data barang gagal disimpan.";
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $error = "Terjadi kesalahan pada database.";
            }
        }
    }
}

$form = new Form("", "Simpan Barang");
$form->addField("nama", "Nama Barang", "text", [], true, $_POST["nama"] ?? "");
$form->addField("kategori", "Kategori", "select", [
    "Komputer" => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone"
], true, $_POST["kategori"] ?? "Komputer");
$form->addField("harga_jual", "Harga Jual", "number", [], true, $_POST["harga_jual"] ?? "");
$form->addField("harga_beli", "Harga Beli", "number", [], true, $_POST["harga_beli"] ?? "");
$form->addField("stok", "Stok", "number", [], true, $_POST["stok"] ?? "");
$form->addField("file_gambar", "File Gambar", "file", [], false);
?>

<div class="page-header">
    <h2>Tambah Barang</h2>
    <a href="<?= BASE_URL ?>/barang/index" class="btn">Kembali</a>
</div>

<?php if ($error !== ""): ?>
    <p class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>

<?php $form->displayForm(); ?>