<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$nama = trim($_POST["nama"] ?? "");
$email = trim($_POST["email"] ?? "");
$pass = $_POST["pass"] ?? "";
$tanggalLahir = $_POST["tanggal_lahir"] ?? "";
$jenisKelamin = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$alamat = trim($_POST["alamat"] ?? "");

$hobiList = [];
if (isset($_POST["hobi"]) && is_array($_POST["hobi"])) {
    foreach ($_POST["hobi"] as $item) {
        $hobiList[] = e($item);
    }
}
$hobiOutput = count($hobiList) > 0 ? implode(", ", $hobiList) : "Tidak ada yang dipilih";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Input Form</title>
</head>
<body>
    <h2>Data Mahasiswa Terkirim</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Field</th>
            <th>Nilai</th>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td><?= e($nama) ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?= e($email) ?></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><?= e($pass) ?></td>
        </tr>
        <tr>
            <td>Tanggal Lahir</td>
            <td><?= e($tanggalLahir) ?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td><?= e($jenisKelamin) ?></td>
        </tr>
        <tr>
            <td>Agama</td>
            <td><?= e($agama) ?></td>
        </tr>
        <tr>
            <td>Hobi</td>
            <td><?= $hobiOutput ?></td>
        </tr>
        <tr>
            <td>Alamat Lengkap</td>
            <td><?= nl2br(e($alamat)) ?></td>
        </tr>
    </table>
    <p><a href="form_input.php">Kembali ke Form</a></p>
</body>
</html>