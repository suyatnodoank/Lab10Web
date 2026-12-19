<?php defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.'); ?>
<nav>
<?php if (Auth::check()): $pengguna = Auth::user(); ?>
    <div class="nav-user">
        <strong><?= e($pengguna['nama']) ?></strong>
        <small><?= e($pengguna['role']) ?></small>
    </div>
    <a href="<?= e(url('dashboard/index')) ?>" class="<?= $routeKey === 'dashboard/index' ? 'active' : '' ?>">Dashboard</a>
    <a href="<?= e(url('dashboard/profil')) ?>" class="<?= $routeKey === 'dashboard/profil' ? 'active' : '' ?>">Profil</a>
<?php endif; ?>

    <a href="<?= e(url('artikel/index')) ?>" class="<?= $routeKey === 'artikel/index' ? 'active' : '' ?>">Daftar Artikel</a>
    <a href="<?= e(url('artikel/api-demo')) ?>" class="<?= $routeKey === 'artikel/api-demo' ? 'active' : '' ?>">Artikel (API)</a>
<?php if (Auth::check()): ?>
    <a href="<?= e(url('artikel/tambah')) ?>" class="<?= $routeKey === 'artikel/tambah' ? 'active' : '' ?>">Tambah Artikel</a>
<?php endif; ?>

    <a href="<?= e(url('barang/index')) ?>" class="<?= $routeKey === 'barang/index' ? 'active' : '' ?>">Daftar Barang</a>
<?php if (Auth::check()): ?>
    <a href="<?= e(url('barang/tambah')) ?>" class="<?= $routeKey === 'barang/tambah' ? 'active' : '' ?>">Tambah Barang</a>
<?php endif; ?>

<?php if (Auth::hasRole('admin')): ?>
    <a href="<?= e(url('admin/kelola')) ?>" class="<?= $routeKey === 'admin/kelola' ? 'active' : '' ?>">Kelola Pengguna</a>
<?php endif; ?>

<?php if (Auth::check()): ?>
    <form method="post" action="<?= e(url('auth/logout')) ?>">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <button type="submit" class="logout">Logout</button>
    </form>
<?php else: ?>
    <a href="<?= e(url('auth/login')) ?>" class="<?= $routeKey === 'auth/login' ? 'active' : '' ?>">Login</a>
    <a href="<?= e(url('auth/register')) ?>" class="<?= $routeKey === 'auth/register' ? 'active' : '' ?>">Registrasi</a>
<?php endif; ?>
</nav>
