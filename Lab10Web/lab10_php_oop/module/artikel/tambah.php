<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Tambah Artikel';
$errors = [];
$nilai = ['judul' => '', 'kategori' => 'Umum', 'status' => 'draft', 'tag' => [], 'isi' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Isi ulang form dengan input terakhir jika ada error
    foreach (['judul', 'kategori', 'status', 'isi'] as $k) {
        $nilai[$k] = is_string($_POST[$k] ?? null) ? $_POST[$k] : $nilai[$k];
    }
    $nilai['tag'] = (isset($_POST['tag']) && is_array($_POST['tag']))
        ? array_values(array_filter($_POST['tag'], 'is_string'))
        : [];

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$data, $errors] = validasiArtikel($_POST);

        if (!$errors) {
            // Penulis diambil dari session, bukan dari input form
            $data['user_id'] = (int) Auth::user()['id'];
            $db->insert('artikel', $data);
            setFlash('success', 'Artikel berhasil ditambahkan.');
            redirect('artikel/index');
        }
    }
}

$form = formArtikel(url('artikel/tambah'), 'Simpan Artikel', $nilai);
?>
<h2>Tambah Artikel</h2>
<?= renderErrors($errors) ?>
<?php $form->displayForm(); ?>
