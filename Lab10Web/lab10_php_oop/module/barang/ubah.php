<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Ubah Barang';
$errors = [];

// id berasal dari segmen URL (/barang/ubah/5) dan divalidasi sebagai bilangan bulat
$id = filter_var($param, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    setFlash('error', 'ID barang tidak valid.');
    redirect('barang/index');
}

$barang = $db->get('data_barang', 'id_barang', $id);
if ($barang === null) {
    setFlash('error', 'Data barang tidak ditemukan.');
    redirect('barang/index');
}

$nilai = [
    'nama'       => $barang['nama'],
    'kategori'   => $barang['kategori'],
    'harga_jual' => $barang['harga_jual'],
    'harga_beli' => $barang['harga_beli'],
    'stok'       => $barang['stok'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($nilai as $k => $v) {
        if (is_string($_POST[$k] ?? null)) {
            $nilai[$k] = $_POST[$k];
        }
    }

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$data, $errors] = validasiBarang($_POST);
        $gambarBaru = null;

        if (!$errors) {
            $file = $_FILES['file_gambar'] ?? ['error' => UPLOAD_ERR_NO_FILE];
            if ($file['error'] !== UPLOAD_ERR_NO_FILE) {
                $gambarBaru = uploadGambar($file);
                if ($gambarBaru === null) {
                    $errors[] = 'File gambar tidak valid (JPG/PNG/GIF/WEBP, maksimal 2 MB).';
                }
            }
        }

        if (!$errors) {
            if ($gambarBaru !== null) {
                $data['gambar'] = $gambarBaru;
            }
            $db->update('data_barang', $data, 'id_barang', $id);

            if ($gambarBaru !== null) {
                hapusFileGambar($barang['gambar']); // hapus gambar lama
            }

            setFlash('success', 'Barang berhasil diubah.');
            redirect('barang/index');
        }
    }
}

$form = formBarang(url('barang/ubah/' . $id), 'Simpan Perubahan', $nilai, $barang['gambar']);
?>
<h2>Ubah Barang</h2>
<?= renderErrors($errors) ?>
<?php $form->displayForm(); ?>
