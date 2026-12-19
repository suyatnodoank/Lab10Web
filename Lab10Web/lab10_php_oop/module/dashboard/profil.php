<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Profil';
$user = Auth::user();
?>
<h2>Profil Pengguna</h2>
<dl class="profil">
    <dt>Nama</dt>
    <dd><?= e($user['nama']) ?></dd>
    <dt>Email</dt>
    <dd><?= e($user['email']) ?></dd>
    <dt>Role</dt>
    <dd><?= e($user['role']) ?></dd>
</dl>
