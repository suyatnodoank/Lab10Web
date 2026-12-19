<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Ubah Artikel';
$errors = [];

$id = filter_var($param, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    setFlash('error', 'ID artikel tidak valid.');
    redirect('artikel/index');
}

$artikel = $db->get('artikel', 'id', $id);
if ($artikel === null) {
    setFlash('error', 'Artikel tidak ditemukan.');
    redirect('artikel/index');
}

// Hanya penulis atau admin yang boleh mengubah
if (!bolehKelolaArtikel($artikel)) {
    setFlash('error', 'Anda tidak berhak mengubah artikel ini.');
    redirect('artikel/index');
}

$nilai = [
    'judul'    => $artikel['judul'],
    'kategori' => $artikel['kategori'],
    'status'   => $artikel['status'],
    'tag'      => ((string) $artikel['tag'] !== '') ? explode(',', $artikel['tag']) : [],
    'isi'      => $artikel['isi'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['judul', 'kategori', 'status', 'isi'] as $k) {
        if (is_string($_POST[$k] ?? null)) {
            $nilai[$k] = $_POST[$k];
        }
    }
    $nilai['tag'] = (isset($_POST['tag']) && is_array($_POST['tag']))
        ? array_values(array_filter($_POST['tag'], 'is_string'))
        : [];

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$data, $errors] = validasiArtikel($_POST);

        if (!$errors) {
            $db->update('artikel', $data, 'id', $id);
            setFlash('success', 'Artikel berhasil diubah.');
            redirect('artikel/index');
        }
    }
}

$form = formArtikel(url('artikel/ubah/' . $id), 'Simpan Perubahan', $nilai);
?>
<h2>Ubah Artikel</h2>
<?= renderErrors($errors) ?>
<?php $form->displayForm(); ?>
