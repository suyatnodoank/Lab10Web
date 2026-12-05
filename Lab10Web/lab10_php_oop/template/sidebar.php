<?php defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.'); ?>
<nav>
    <a href="<?= e(url('barang/index')) ?>" class="<?= $routeKey === 'barang/index' ? 'active' : '' ?>">Daftar Barang</a>
    <a href="<?= e(url('barang/tambah')) ?>" class="<?= $routeKey === 'barang/tambah' ? 'active' : '' ?>">Tambah Barang</a>
</nav>
