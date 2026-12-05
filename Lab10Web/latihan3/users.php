<?php
// Latihan 3: baca, tambah, dan hapus data user dengan class Database
session_start();
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

function e($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$pesan = '';
$tipe = 'ok';
$users = [];

try {
    $db = new Database();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $csrfOk = isset($_POST['csrf']) && is_string($_POST['csrf'])
            && hash_equals($_SESSION['csrf'], $_POST['csrf']);
        $aksi = is_string($_POST['aksi'] ?? null) ? $_POST['aksi'] : '';

        if (!$csrfOk) {
            $pesan = 'Token keamanan tidak valid.';
            $tipe = 'error';
        } elseif ($aksi === 'tambah') {
            $nama  = is_string($_POST['nama'] ?? null) ? trim($_POST['nama']) : '';
            $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';

            if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = 'Nama wajib diisi dan email harus valid.';
                $tipe = 'error';
            } else {
                try {
                    $db->insertUser($nama, $email);
                    $pesan = 'Data berhasil disimpan.';
                } catch (mysqli_sql_exception $ex) {
                    // Kode 1062 = duplicate entry (email sudah ada)
                    $pesan = ($ex->getCode() === 1062)
                        ? 'Email sudah terdaftar.'
                        : 'Data gagal disimpan.';
                    $tipe = 'error';
                    error_log($ex->getMessage());
                }
            }
        } elseif ($aksi === 'hapus') {
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($id === false || $id === null) {
                $pesan = 'ID tidak valid.';
                $tipe = 'error';
            } else {
                $db->deleteUser($id);
                $pesan = 'Data berhasil dihapus.';
            }
        }
    }

    $users = $db->getAllUsers();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = 'Terjadi kesalahan pada database.';
    $tipe = 'error';
}

// Form tambah user dibuat dengan class Form
$form = new Form("users.php", "Tambah User");
$form->addField("aksi", "", "hidden", [], ["value" => "tambah"]);
$form->addField("csrf", "", "hidden", [], ["value" => $_SESSION['csrf']]);
$form->addField("nama", "Nama", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Data User (class Database)</h2>

    <?php if ($pesan !== ''): ?>
        <p class="alert <?= e($tipe) ?>"><?= e($pesan) ?></p>
    <?php endif; ?>

    <h3>Tambah User</h3>
    <?php $form->displayForm(); ?>

    <h3>Daftar User</h3>
    <table>
        <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
        <?php if ($users): ?>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int) $u['id'] ?></td>
                    <td><?= e($u['nama']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td>
                        <form method="post" action="users.php"
                              onsubmit="return confirm('Yakin hapus user ini?')">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <button type="submit" class="hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Belum ada data</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
