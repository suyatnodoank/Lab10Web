<?php
// index.php: front controller (gerbang utama) dan router
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

define('APP_RUNNING', true);
define('UPLOAD_DIR', __DIR__ . '/assets/uploads/');

// BASE_URL: lokasi folder project di URL, dipakai untuk link, CSS, dan gambar
$base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', rtrim($base, '/') . '/');
define('UPLOAD_URL', BASE_URL . 'assets/uploads/');

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';
require_once __DIR__ . '/helpers/functions.php';

try {
    $db = new Database();
} catch (RuntimeException $ex) {
    http_response_code(500);
    exit(e($ex->getMessage()));
}

// Membaca path URL, misalnya /artikel/ubah/5
$path     = $_SERVER['PATH_INFO'] ?? '';
$segments = array_values(array_filter(explode('/', trim($path, '/')), 'strlen'));

$module   = $segments[0] ?? 'artikel';
$page     = $segments[1] ?? 'index';
$param    = $segments[2] ?? null;
$routeKey = $module . '/' . $page;

// Whitelist route: hanya route di sini yang boleh diakses.
// 'param' => true berarti route menerima satu segmen tambahan (id).
$routes = [
    'artikel/index'    => ['file' => __DIR__ . '/module/artikel/index.php',   'param' => false],
    'artikel/tambah'   => ['file' => __DIR__ . '/module/artikel/tambah.php',  'param' => false],
    'artikel/ubah'     => ['file' => __DIR__ . '/module/artikel/ubah.php',    'param' => true],
    'artikel/hapus'    => ['file' => __DIR__ . '/module/artikel/hapus.php',   'param' => false],
    'artikel/api-demo' => ['file' => __DIR__ . '/module/artikel/api-demo.php', 'param' => false],
    'barang/index'     => ['file' => __DIR__ . '/module/barang/index.php',    'param' => false],
    'barang/tambah'    => ['file' => __DIR__ . '/module/barang/tambah.php',   'param' => false],
    'barang/ubah'      => ['file' => __DIR__ . '/module/barang/ubah.php',     'param' => true],
    'barang/hapus'     => ['file' => __DIR__ . '/module/barang/hapus.php',    'param' => false],
    'auth/register'    => ['file' => __DIR__ . '/module/auth/register.php',   'param' => false],
    'auth/login'       => ['file' => __DIR__ . '/module/auth/login.php',      'param' => false],
    'auth/logout'      => ['file' => __DIR__ . '/module/auth/logout.php',     'param' => false],
    'dashboard/index'  => ['file' => __DIR__ . '/module/dashboard/index.php', 'param' => false],
    'dashboard/profil' => ['file' => __DIR__ . '/module/dashboard/profil.php', 'param' => false],
    'admin/kelola'     => ['file' => __DIR__ . '/module/admin/kelola.php',    'param' => false],
];

// Route yang mewajibkan login
$protectedRoutes = [
    'dashboard/index',
    'dashboard/profil',
    'barang/tambah',
    'barang/ubah',
    'barang/hapus',
    'artikel/tambah',
    'artikel/ubah',
    'artikel/hapus',
];

// Route yang mewajibkan role tertentu (otomatis juga mewajibkan login)
$roleRoutes = [
    'admin/kelola' => 'admin',
];

$route = $routes[$routeKey] ?? null;
$maksSegmen = ($route !== null && $route['param']) ? 3 : 2;

if ($route === null || count($segments) > $maksSegmen) {
    http_response_code(404);
    $contentFile = __DIR__ . '/template/404.php';
    $routeKey = '';
    $param = null;
} else {
    $perluLogin = in_array($routeKey, $protectedRoutes, true) || isset($roleRoutes[$routeKey]);

    if ($perluLogin) {
        // Halaman terproteksi tidak boleh disimpan cache (mis. tombol Back setelah logout)
        header('Cache-Control: no-store, no-cache, must-revalidate');
        Auth::requireLogin();
    }

    if (isset($roleRoutes[$routeKey]) && !Auth::hasRole($roleRoutes[$routeKey])) {
        http_response_code(403);
        $contentFile = __DIR__ . '/template/403.php';
        $routeKey = '';
    } else {
        $contentFile = $route['file'];
    }
}

// Konten dijalankan dan ditampung dulu supaya modul masih bisa melakukan
// redirect (header Location) sebelum ada output yang dikirim.
ob_start();
require $contentFile;
$content = ob_get_clean();

include __DIR__ . '/template/header.php';
echo $content;
include __DIR__ . '/template/footer.php';
