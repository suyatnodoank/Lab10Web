<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');
$pageTitle = '403 - Akses ditolak';
?>
<h2>403 - Akses ditolak</h2>
<p>Anda tidak memiliki hak akses ke halaman ini.</p>
<p><a href="<?= e(url('artikel/index')) ?>">Kembali ke daftar artikel</a></p>
