<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . "/../config.php";
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function getAllBarang()
    {
        $sql = "SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok 
                FROM data_barang ORDER BY id_barang DESC";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok 
             FROM data_barang WHERE id_barang = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertBarang($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "sssddi",
            $data["kategori"],
            $data["nama"],
            $data["gambar"],
            $data["harga_beli"],
            $data["harga_jual"],
            $data["stok"]
        );
        return $stmt->execute();
    }

    public function updateBarang($id, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang 
             SET kategori = ?, nama = ?, gambar = ?, harga_beli = ?, harga_jual = ?, stok = ? 
             WHERE id_barang = ?"
        );
        $stmt->bind_param(
            "sssddii",
            $data["kategori"],
            $data["nama"],
            $data["gambar"],
            $data["harga_beli"],
            $data["harga_jual"],
            $data["stok"],
            $id
        );
        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>