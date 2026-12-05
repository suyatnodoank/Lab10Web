<?php
// Latihan 3 (butir 2): uji koneksi class Database
require_once __DIR__ . '/class/Database.php';

$pesan = '';
$ok = false;

try {
    $db = new Database();
    $pesan = "Koneksi database berhasil.";
    $ok = true;
    $db->close();
} catch (RuntimeException $e) {
    $pesan = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tes Koneksi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Tes Koneksi Database</h2>
    <p class="alert <?= $ok ? 'ok' : 'error' ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
    </p>
    <p><a href="users.php">Lanjut ke data user</a></p>
</div>
</body>
</html>
