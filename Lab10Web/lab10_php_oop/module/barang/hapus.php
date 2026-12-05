<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

// Penghapusan hanya lewat POST dengan token CSRF yang valid
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfValid()) {
    setFlash('error', 'Permintaan hapus tidak valid.');
    redirect('barang/index');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    setFlash('error', 'ID barang tidak valid.');
    redirect('barang/index');
}

$barang = $db->get('data_barang', 'id_barang', $id);
if ($barang === null) {
    setFlash('error', 'Data barang tidak ditemukan.');
    redirect('barang/index');
}

$db->delete('data_barang', 'id_barang', $id);
hapusFileGambar($barang['gambar']);

setFlash('success', 'Barang berhasil dihapus.');
redirect('barang/index');
