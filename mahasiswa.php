<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }
}

$mahasiswa1 = new Mahasiswa("312510001", "Andi Pratama", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("312510002", "Siti Rahmawati", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("312510003", "Budi Santoso", "Teknik Industri");

echo "<h3>Data Awal Mahasiswa</h3>";
$mahasiswa1->tampilkanData();
echo "<br>";
$mahasiswa2->tampilkanData();
echo "<br>";
$mahasiswa3->tampilkanData();

$mahasiswa1->ubahProgramStudi("Teknik Elektro");

echo "<h3>Data Setelah Mahasiswa 1 Ubah Program Studi</h3>";
$mahasiswa1->tampilkanData();
echo "<br>";
$mahasiswa2->tampilkanData();
echo "<br>";
$mahasiswa3->tampilkanData();
?>