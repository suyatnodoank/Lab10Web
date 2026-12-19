<?php
// api/artikel.php: endpoint REST untuk resource artikel (JSON murni, tanpa template HTML)
//
//   GET     api/artikel.php          daftar artikel
//   GET     api/artikel.php?id=5     satu artikel
//   POST    api/artikel.php          membuat artikel   (login + token CSRF)
//   PUT     api/artikel.php?id=5     mengganti artikel (login, penulis/admin, CSRF)
//   PATCH   api/artikel.php?id=5     mengubah sebagian (login, penulis/admin, CSRF)
//   DELETE  api/artikel.php?id=5     menghapus artikel (login, penulis/admin, CSRF)

// Peringatan PHP tidak boleh tercetak ke respons karena akan merusak JSON
ini_set('display_errors', '0');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

define('APP_RUNNING', true);
define('UPLOAD_DIR', dirname(__DIR__) . '/assets/uploads/');
define('BASE_URL', '/');

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';
require_once __DIR__ . '/../helpers/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

/* ---------- Fungsi bantu respons ---------- */

function kirimJson($status, array $isi, array $headerTambahan = [])
{
    http_response_code($status);
    foreach ($headerTambahan as $h) {
        header($h);
    }
    echo json_encode($isi, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function gagal($status, $pesan, array $errors = [])
{
    $isi = ['success' => false, 'message' => $pesan];
    if ($errors) {
        $isi['errors'] = $errors;
    }
    kirimJson($status, $isi);
}

function formatArtikel(array $row)
{
    return [
        'id'             => (int) $row['id'],
        'judul'          => $row['judul'],
        'kategori'       => $row['kategori'],
        'status'         => $row['status'],
        'tag'            => ((string) $row['tag'] !== '') ? explode(',', $row['tag']) : [],
        'isi'            => $row['isi'],
        'penulis'        => $row['penulis'] ?? null,
        'created_at'     => $row['created_at'],
        'dapat_dikelola' => bolehKelolaArtikel($row),
    ];
}

function bacaJson()
{
    $tipe = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($tipe, 'application/json') !== 0) {
        gagal(415, 'Content-Type harus application/json');
    }
    $mentah = file_get_contents('php://input');
    if (strlen($mentah) > 65536) {
        gagal(413, 'Body terlalu besar');
    }
    $data = json_decode($mentah, true);
    if (!is_array($data)) {
        gagal(400, 'Body harus berupa JSON object yang valid');
    }
    return $data;
}

function ambilId($wajib)
{
    if (!isset($_GET['id'])) {
        if ($wajib) {
            gagal(400, 'Parameter id wajib diisi');
        }
        return null;
    }
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        gagal(400, 'ID tidak valid');
    }
    return $id;
}

function wajibLoginDanCsrf()
{
    if (!Auth::check()) {
        gagal(401, 'Silakan login terlebih dahulu');
    }
    if (!csrfValidHeader()) {
        gagal(403, 'Token CSRF tidak valid');
    }
}

/* ---------- Pemrosesan request ---------- */

$method = $_SERVER['REQUEST_METHOD'];

if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    kirimJson(405, ['success' => false, 'message' => 'Method tidak diizinkan'],
        ['Allow: GET, POST, PUT, PATCH, DELETE']);
}

try {
    $db = new Database();

    // ----- GET: membaca data -----
    if ($method === 'GET') {
        $id = ambilId(false);

        if ($id !== null) {
            $row = $db->getArtikelDetail($id);
            // Tamu tidak boleh tahu bahwa artikel draft ada
            if ($row === null || (!Auth::check() && $row['status'] !== 'publish')) {
                gagal(404, 'Artikel tidak ditemukan');
            }
            kirimJson(200, ['success' => true, 'data' => formatArtikel($row)]);
        }

        $baris = $db->getArtikelList(!Auth::check());
        kirimJson(200, ['success' => true, 'data' => array_map('formatArtikel', $baris)]);
    }

    // ----- POST: membuat data -----
    if ($method === 'POST') {
        wajibLoginDanCsrf();

        $input = bacaJson();
        $input['kategori'] = $input['kategori'] ?? 'Umum';
        $input['status']   = $input['status'] ?? 'draft';

        [$data, $errors] = validasiArtikel($input);
        if ($errors) {
            gagal(400, 'Data tidak valid', $errors);
        }

        // Penulis diambil dari session, bukan dari body request
        $data['user_id'] = (int) Auth::user()['id'];
        $idBaru = $db->insert('artikel', $data);

        kirimJson(201, [
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan',
            'id'      => (int) $idBaru,
            'data'    => formatArtikel($db->getArtikelDetail($idBaru)),
        ], ['Location: ' . $_SERVER['SCRIPT_NAME'] . '?id=' . (int) $idBaru]);
    }

    // ----- PUT, PATCH, DELETE: wajib login, id valid, dan hak kelola -----
    wajibLoginDanCsrf();
    $id  = ambilId(true);
    $row = $db->getArtikelDetail($id);

    if ($row === null) {
        gagal(404, 'Artikel tidak ditemukan');
    }
    if (!bolehKelolaArtikel($row)) {
        gagal(403, 'Anda tidak berhak mengelola artikel ini');
    }

    if ($method === 'DELETE') {
        $db->delete('artikel', 'id', $id);
        kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }

    $input = bacaJson();

    if ($method === 'PATCH') {
        // Hanya field yang dikirim yang diubah, sisanya memakai nilai lama
        $kolom = ['judul', 'kategori', 'status', 'tag', 'isi'];
        $dikirim = array_intersect($kolom, array_keys($input));
        if (!$dikirim) {
            gagal(400, 'Tidak ada field yang diubah');
        }
        $gabung = [
            'judul'    => $row['judul'],
            'kategori' => $row['kategori'],
            'status'   => $row['status'],
            'tag'      => ((string) $row['tag'] !== '') ? explode(',', $row['tag']) : [],
            'isi'      => $row['isi'],
        ];
        foreach ($dikirim as $k) {
            $gabung[$k] = $input[$k];
        }
        $input = $gabung;
    }

    // PUT: seluruh field wajib dikirim (resource diganti utuh)
    [$data, $errors] = validasiArtikel($input);
    if ($errors) {
        gagal(400, 'Data tidak valid', $errors);
    }

    $db->update('artikel', $data, 'id', $id);
    kirimJson(200, [
        'success' => true,
        'message' => 'Artikel berhasil diperbarui',
        'data'    => formatArtikel($db->getArtikelDetail($id)),
    ]);
} catch (Throwable $e) {
    // Detail error hanya dicatat di log, tidak dikirim ke client
    error_log($e->getMessage());
    gagal(500, 'Terjadi kesalahan pada server');
}
