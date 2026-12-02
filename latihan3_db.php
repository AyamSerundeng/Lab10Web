<?php
require_once __DIR__ . '/class/Database.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

try {
    $db = new Database();
    echo "<p><strong>Status Koneksi:</strong> Koneksi database berhasil.</p>";

    $namaBaru = "Andi Pratama";
    $emailBaru = "andi.pratama@example.com";
    $insertBerhasil = $db->insertUser($namaBaru, $emailBaru);

    if ($insertBerhasil) {
        echo "<p><strong>Status Insert:</strong> Data user (" . e($namaBaru) . ") berhasil ditambahkan.</p>";
    } else {
        echo "<p><strong>Status Insert:</strong> Data user gagal ditambahkan.</p>";
    }

    $daftarUser = $db->getAllUsers();
    echo "<h3>Daftar User Setelah Insert</h3>";
    echo "<table border='1' cellpadding='6' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Email</th></tr>";

    $idUntukDihapus = null;
    foreach ($daftarUser as $user) {
        echo "<tr>";
        echo "<td>" . e($user["id"]) . "</td>";
        echo "<td>" . e($user["nama"]) . "</td>";
        echo "<td>" . e($user["email"]) . "</td>";
        echo "</tr>";

        if ($user["email"] === $emailBaru) {
            $idUntukDihapus = (int)$user["id"];
        }
    }
    echo "</table>";

    if ($idUntukDihapus !== null) {
        $deleteBerhasil = $db->deleteUser($idUntukDihapus);
        if ($deleteBerhasil) {
            echo "<p><strong>Status Delete:</strong> Data user dengan ID " . e($idUntukDihapus) . " berhasil dihapus.</p>";
        } else {
            echo "<p><strong>Status Delete:</strong> Data user gagal dihapus.</p>";
        }
    }

    $sisaUser = $db->getAllUsers();
    echo "<h3>Daftar User Setelah Delete</h3>";
    if (count($sisaUser) === 0) {
        echo "<p>Tabel users kosong.</p>";
    } else {
        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>ID</th><th>Nama</th><th>Email</th></tr>";
        foreach ($sisaUser as $user) {
            echo "<tr>";
            echo "<td>" . e($user["id"]) . "</td>";
            echo "<td>" . e($user["nama"]) . "</td>";
            echo "<td>" . e($user["email"]) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    $db->close();
} catch (Throwable $e) {
    echo "<p><strong>Operasi Gagal:</strong> " . e($e->getMessage()) . "</p>";
}
?>