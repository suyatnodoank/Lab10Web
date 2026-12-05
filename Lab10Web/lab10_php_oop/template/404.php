<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');
$pageTitle = '404 - Halaman tidak ditemukan';
?>
<h2>404 - Modul atau halaman tidak ditemukan</h2>
<p>Alamat yang diminta tidak tersedia.</p>
<p><a href="<?= e(url('barang/index')) ?>">Kembali ke daftar barang</a></p>
