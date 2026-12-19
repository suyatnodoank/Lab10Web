<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

// Penghapusan hanya lewat POST dengan token CSRF yang valid
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfValid()) {
    setFlash('error', 'Permintaan hapus tidak valid.');
    redirect('artikel/index');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    setFlash('error', 'ID artikel tidak valid.');
    redirect('artikel/index');
}

$artikel = $db->get('artikel', 'id', $id);
if ($artikel === null) {
    setFlash('error', 'Artikel tidak ditemukan.');
    redirect('artikel/index');
}

if (!bolehKelolaArtikel($artikel)) {
    setFlash('error', 'Anda tidak berhak menghapus artikel ini.');
    redirect('artikel/index');
}

$db->delete('artikel', 'id', $id);
setFlash('success', 'Artikel berhasil dihapus.');
redirect('artikel/index');
