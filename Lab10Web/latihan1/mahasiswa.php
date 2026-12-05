<?php
// Latihan 1: Class dan Object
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

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, 'UTF-8');
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Tiga object dengan data berbeda (ganti dengan data lo kalau perlu)
$mhs1 = new Mahasiswa("2024001", "Budi Santoso", "Teknik Informatika");
$mhs2 = new Mahasiswa("2024002", "Siti Aminah", "Sistem Informasi");
$mhs3 = new Mahasiswa("2024003", "Andi Pratama", "Teknik Elektro");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latihan 1 - Class dan Object</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Latihan 1: Class Mahasiswa</h2>

    <h3>Data awal</h3>
    <p><strong>Object 1</strong><br><?php $mhs1->tampilkanData(); ?></p>
    <p><strong>Object 2</strong><br><?php $mhs2->tampilkanData(); ?></p>
    <p><strong>Object 3</strong><br><?php $mhs3->tampilkanData(); ?></p>

    <hr>
    <?php $mhs2->ubahProgramStudi("Teknik Informatika"); ?>
    <h3>Setelah program studi Object 2 diubah</h3>
    <p><strong>Object 1</strong> (tidak berubah)<br><?php $mhs1->tampilkanData(); ?></p>
    <p><strong>Object 2</strong> (berubah)<br><?php $mhs2->tampilkanData(); ?></p>
    <p><strong>Object 3</strong> (tidak berubah)<br><?php $mhs3->tampilkanData(); ?></p>

    <p>Hanya Object 2 yang berubah, jadi setiap object menyimpan datanya sendiri (independen).</p>
</div>
</body>
</html>
