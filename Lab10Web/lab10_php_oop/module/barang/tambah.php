<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Tambah Barang';
$errors = [];
$nilai = ['nama' => '', 'kategori' => 'Komputer', 'harga_jual' => '', 'harga_beli' => '', 'stok' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Isi ulang form dengan input terakhir jika ada error
    foreach ($nilai as $k => $v) {
        $nilai[$k] = is_string($_POST[$k] ?? null) ? $_POST[$k] : $v;
    }

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$data, $errors] = validasiBarang($_POST);
        $gambar = '';

        if (!$errors) {
            $file = $_FILES['file_gambar'] ?? ['error' => UPLOAD_ERR_NO_FILE];
            if ($file['error'] !== UPLOAD_ERR_NO_FILE) {
                $gambar = uploadGambar($file);
                if ($gambar === null) {
                    $errors[] = 'File gambar tidak valid (JPG/PNG/GIF/WEBP, maksimal 2 MB).';
                }
            }
        }

        if (!$errors) {
            $data['gambar'] = $gambar;
            $db->insert('data_barang', $data);
            setFlash('success', 'Barang berhasil ditambahkan.');
            redirect('barang/index');
        }
    }
}

$form = formBarang(url('barang/tambah'), 'Simpan', $nilai);
?>
<h2>Tambah Barang</h2>
<?= renderErrors($errors) ?>
<?php $form->displayForm(); ?>
