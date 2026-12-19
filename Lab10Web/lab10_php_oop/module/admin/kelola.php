<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

// Pemeriksaan kedua (pertahanan berlapis): router sudah memeriksa role,
// tetapi modul tetap memastikan sendiri.
Auth::requireRole('admin');

$pageTitle = 'Kelola Pengguna';
$users = $db->getUsers();
?>
<h2>Kelola Pengguna</h2>
<p>Hanya pengguna dengan role admin yang dapat membuka halaman ini.</p>

<div class="tabel">
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int) $u['id'] ?></td>
                <td><?= e($u['nama']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge"><?= e($u['role']) ?></span></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
