<?php
// Latihan 2: Pengembangan Form
require_once __DIR__ . '/class/Form.php';

$form = new Form("terima.php", "Simpan Data");

// required: wajib diisi (validasi sisi browser, tetap divalidasi lagi di server)
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);

// Field baru: tanggal lahir (input type date)
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], ["required" => true]);

$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], ["required" => true]);

// Nilai default select: Islam
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
], ["value" => "Islam"]);

// Default checkbox: Coding terpilih, bisa memilih lebih dari satu
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
], ["value" => ["Coding"]]);

// Nilai default textarea
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["value" => "Jl. Contoh No. 1"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Form Input Mahasiswa</h2>
    <?php $form->displayForm(); ?>
</div>
</body>
</html>
