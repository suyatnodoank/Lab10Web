<?php
// Halaman penerima POST dari form_input.php (Latihan 2)
function e($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

// Nilai bisa berupa string (field biasa) atau array (checkbox)
function tampil($nilai)
{
    if (is_array($nilai)) {
        $nilai = implode(', ', array_map('strval', array_filter($nilai, 'is_scalar')));
    }
    return e($nilai);
}

$diterima = ($_SERVER['REQUEST_METHOD'] === 'POST');

$label = [
    'nama'          => 'Nama Lengkap',
    'email'         => 'Email',
    'tanggal_lahir' => 'Tanggal Lahir',
    'jenis_kelamin' => 'Jenis Kelamin',
    'agama'         => 'Agama',
    'hobi'          => 'Hobi',
    'alamat'        => 'Alamat Lengkap',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Diterima</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Data yang Diterima</h2>

    <?php if (!$diterima): ?>
        <p class="alert error">Halaman ini hanya menerima data dari form.</p>
    <?php else: ?>
        <table>
            <?php foreach ($label as $key => $judul): ?>
                <tr>
                    <th><?= e($judul) ?></th>
                    <td><?= tampil($_POST[$key] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <th>Password</th>
                <td><em>(tidak ditampilkan)</em></td>
            </tr>
        </table>
    <?php endif; ?>

    <p><a href="form_input.php">Kembali ke form</a></p>
</div>
</body>
</html>
