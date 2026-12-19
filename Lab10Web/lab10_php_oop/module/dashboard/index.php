<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Dashboard';
$user = Auth::user();
?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= e($user['nama']) ?>.</p>
<p>Email: <?= e($user['email']) ?></p>
<p>Role: <?= e($user['role']) ?></p>

<p>
    <a class="btn-tambah" href="<?= e(url('artikel/tambah')) ?>">Tulis Artikel</a>
    <a class="btn-tambah" href="<?= e(url('dashboard/profil')) ?>">Lihat Profil</a>
</p>
