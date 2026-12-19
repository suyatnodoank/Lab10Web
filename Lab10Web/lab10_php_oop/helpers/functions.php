<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

/* ---------- URL dan tampilan ---------- */

function e($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

// Membentuk URL absolut dari root project, misalnya url('barang/tambah')
function url($path = '')
{
    return BASE_URL . ltrim($path, '/');
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

function formatRupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function renderErrors(array $errors)
{
    if (!$errors) {
        return '';
    }
    $html = '<div class="alert error"><ul>';
    foreach ($errors as $err) {
        $html .= '<li>' . e($err) . '</li>';
    }
    return $html . '</ul></div>';
}

/* ---------- Pesan notifikasi ---------- */

function setFlash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function getFlash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/* ---------- CSRF ---------- */

function csrfToken()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfValid()
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && is_string($_POST['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

/* ---------- Validasi data barang ---------- */

function daftarKategori()
{
    return ['Komputer', 'Elektronik', 'Hand Phone'];
}

// Return: [data_bersih, daftar_error]
function validasiBarang(array $input)
{
    $errors = [];
    $ambil  = function ($k) use ($input) {
        return is_string($input[$k] ?? null) ? trim($input[$k]) : '';
    };
    $opsi = ['options' => ['min_range' => 0, 'max_range' => 999999999]];

    $nama      = $ambil('nama');
    $kategori  = $ambil('kategori');
    $hargaJual = filter_var($ambil('harga_jual'), FILTER_VALIDATE_INT, $opsi);
    $hargaBeli = filter_var($ambil('harga_beli'), FILTER_VALIDATE_INT, $opsi);
    $stok      = filter_var($ambil('stok'), FILTER_VALIDATE_INT, $opsi);

    if ($nama === '' || mb_strlen($nama) > 100) {
        $errors[] = 'Nama barang wajib diisi (maksimal 100 karakter).';
    }
    if (!in_array($kategori, daftarKategori(), true)) {
        $errors[] = 'Kategori tidak valid.';
    }
    if ($hargaJual === false) {
        $errors[] = 'Harga jual harus berupa angka bulat (0 atau lebih).';
    }
    if ($hargaBeli === false) {
        $errors[] = 'Harga beli harus berupa angka bulat (0 atau lebih).';
    }
    if ($stok === false) {
        $errors[] = 'Stok harus berupa angka bulat (0 atau lebih).';
    }

    $data = [
        'nama'       => $nama,
        'kategori'   => $kategori,
        'harga_jual' => $hargaJual,
        'harga_beli' => $hargaBeli,
        'stok'       => $stok,
    ];
    return [$data, $errors];
}

/* ---------- Upload gambar ---------- */

// Return nama file baru jika sukses, null jika tidak valid
function uploadGambar(array $file)
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return null;
    }

    $info = @getimagesize($file['tmp_name']);
    if ($info === false) {
        return null;
    }
    $daftar = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];
    if (!isset($daftar[$info[2]])) {
        return null;
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    $namaBaru = bin2hex(random_bytes(8)) . '.' . $daftar[$info[2]];

    return move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $namaBaru) ? $namaBaru : null;
}

function hapusFileGambar($nama)
{
    if (empty($nama)) {
        return;
    }
    $path = UPLOAD_DIR . basename($nama);
    if (is_file($path)) {
        unlink($path);
    }
}

/* ---------- Form barang (dipakai tambah dan ubah) ---------- */

function formBarang($action, $tombol, array $nilai, $gambarSaatIni = null)
{
    $kategori = [];
    foreach (daftarKategori() as $k) {
        $kategori[$k] = $k;
    }

    $bantuan = $gambarSaatIni
        ? 'Gambar saat ini: ' . $gambarSaatIni . ' (kosongkan jika tidak ingin mengganti)'
        : 'JPG, PNG, GIF, atau WEBP, maksimal 2 MB';

    $form = new Form($action, $tombol);
    $form->addField("csrf", "", "hidden", [], ["value" => csrfToken()]);
    $form->addField("nama", "Nama Barang", "text", [], ["required" => true, "value" => $nilai["nama"]]);
    $form->addField("kategori", "Kategori", "select", $kategori, ["value" => $nilai["kategori"]]);
    $form->addField("harga_jual", "Harga Jual", "text", [], ["required" => true, "value" => $nilai["harga_jual"]]);
    $form->addField("harga_beli", "Harga Beli", "text", [], ["required" => true, "value" => $nilai["harga_beli"]]);
    $form->addField("stok", "Stok", "text", [], ["required" => true, "value" => $nilai["stok"]]);
    $form->addField("file_gambar", "File Gambar", "file", [], ["help" => $bantuan]);
    return $form;
}

/* ---------- Artikel (Praktikum 11) ---------- */

function daftarKategoriArtikel()
{
    return ['Teknologi', 'Pemrograman', 'Keamanan', 'Umum'];
}

function daftarTagArtikel()
{
    return ['PHP', 'MySQL', 'OOP', 'Keamanan', 'Web'];
}

function daftarStatusArtikel()
{
    return ['draft' => 'Draft', 'publish' => 'Publish'];
}

function ringkasTeks($teks, $batas = 120)
{
    $teks = (string) $teks;
    if (mb_strlen($teks) <= $batas) {
        return $teks;
    }
    return rtrim(mb_substr($teks, 0, $batas)) . '...';
}

// Return: [data_bersih, daftar_error]
function validasiArtikel(array $input)
{
    $errors = [];
    $ambil  = function ($k) use ($input) {
        return is_string($input[$k] ?? null) ? trim($input[$k]) : '';
    };

    $judul    = $ambil('judul');
    $kategori = $ambil('kategori');
    $status   = $ambil('status');
    $isi      = $ambil('isi');

    // Tag berasal dari checkbox (array); nilai di luar daftar diabaikan
    $tag = [];
    $tagInput = (isset($input['tag']) && is_array($input['tag'])) ? $input['tag'] : [];
    foreach ($tagInput as $t) {
        if (is_string($t) && in_array($t, daftarTagArtikel(), true) && !in_array($t, $tag, true)) {
            $tag[] = $t;
        }
    }

    if ($judul === '' || mb_strlen($judul) > 150) {
        $errors[] = 'Judul wajib diisi (maksimal 150 karakter).';
    }
    if (!in_array($kategori, daftarKategoriArtikel(), true)) {
        $errors[] = 'Kategori tidak valid.';
    }
    if (!array_key_exists($status, daftarStatusArtikel())) {
        $errors[] = 'Status harus dipilih.';
    }
    if (mb_strlen($isi) < 10 || mb_strlen($isi) > 10000) {
        $errors[] = 'Isi artikel wajib diisi (10 sampai 10.000 karakter).';
    }

    $data = [
        'judul'    => $judul,
        'kategori' => $kategori,
        'status'   => $status,
        'tag'      => implode(',', $tag),
        'isi'      => $isi,
    ];
    return [$data, $errors];
}

// Hanya penulis artikel atau admin yang boleh mengubah/menghapus
function bolehKelolaArtikel(array $artikel)
{
    if (!Auth::check()) {
        return false;
    }
    if (Auth::hasRole('admin')) {
        return true;
    }
    return $artikel['user_id'] !== null
        && (int) $artikel['user_id'] === (int) Auth::user()['id'];
}

function formArtikel($action, $tombol, array $nilai)
{
    $kategori = [];
    foreach (daftarKategoriArtikel() as $k) {
        $kategori[$k] = $k;
    }
    $tag = [];
    foreach (daftarTagArtikel() as $t) {
        $tag[$t] = $t;
    }

    $form = new Form($action, $tombol);
    $form->addField("csrf", "", "hidden", [], ["value" => csrfToken()]);
    $form->addField("judul", "Judul", "text", [], ["required" => true, "value" => $nilai["judul"]]);
    $form->addField("kategori", "Kategori", "select", $kategori, ["value" => $nilai["kategori"]]);
    $form->addField("status", "Status", "radio", daftarStatusArtikel(), ["required" => true, "value" => $nilai["status"]]);
    $form->addField("tag", "Tag", "checkbox", $tag, ["value" => $nilai["tag"]]);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true, "value" => $nilai["isi"]]);
    return $form;
}

/* ---------- CSRF untuk API (Praktikum 12) ---------- */

// Request JSON tidak punya field form, jadi token dikirim lewat header X-CSRF-Token
function csrfValidHeader()
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return isset($_SESSION['csrf'])
        && is_string($token)
        && $token !== ''
        && hash_equals($_SESSION['csrf'], $token);
}
