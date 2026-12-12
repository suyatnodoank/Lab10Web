# Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Lanjutan dari base project **Praktikum 10 (PHP OOP dan Framework Modular)**. Aplikasi ini menambahkan fitur registrasi, login, logout, session, pembatasan akses route, dan hak akses berdasarkan role, tanpa membuat aplikasi baru. Modul CRUD artikel dan barang dari praktikum sebelumnya tetap berjalan.

| Identitas | Keterangan |
|---|---|
| Nama | Suyatno |
| NIM | _(isi NIM)_ |
| Kelas | _(isi kelas)_ |
| Mata Kuliah | Pemrograman Web |
| Program Studi | S1 Teknik Informatika |
| Praktikum | 11 |

---

## 1. Fitur

- Registrasi pengguna dengan validasi server dan password di-hash (`password_hash()`).
- Login dengan `password_verify()`, pesan gagal dibuat umum agar tidak membocorkan email yang terdaftar.
- Session dibuat saat login dan dihapus total saat logout (data session, cookie session, dan `session_destroy()`).
- `session_regenerate_id(true)` dipanggil setelah login untuk mencegah session fixation.
- Route terproteksi: pengguna yang belum login dialihkan ke halaman login.
- Hak akses role: route `admin/kelola` hanya bisa dibuka role `admin` (selain itu 403).
- Halaman dashboard dan profil yang menampilkan data dari session.
- Menu sidebar berubah sesuai status login dan role.
- Role `admin` tidak bisa dipilih lewat form registrasi (role selalu `user`).

### Tambahan keamanan di luar modul

- **Token CSRF** pada form registrasi, login, logout, dan hapus data.
- **Logout lewat POST** (tombol di sidebar), bukan link biasa.
- Hapus artikel/barang hanya lewat POST.
- Artikel hanya bisa diubah atau dihapus oleh **penulisnya** atau **admin**.
- Cookie session memakai `httponly` dan `samesite=Lax`.
- Halaman terproteksi dikirim dengan header `Cache-Control: no-store` agar tidak bisa dibuka lewat tombol Back setelah logout.
- Semua query memakai prepared statement, semua output memakai `htmlspecialchars()` (fungsi helper `e()`).
- File internal (`class`, `module`, `template`, `helpers`, `config.php`) tidak bisa diakses langsung lewat URL.

---

## 2. Struktur Direktori

```
lab10_php_oop/
├── .htaccess
├── config.php
├── database.sql
├── index.php                 # front controller + router (whitelist route)
├── assets/
│   ├── css/style.css
│   └── uploads/
├── class/
│   ├── Auth.php              # [BARU] cek login dan role
│   ├── Database.php          # [DIPERLUAS] findUserByEmail, registerUser, getUsers, getArtikelList
│   └── Form.php
├── helpers/
│   └── functions.php         # e(), url(), redirect(), flash, CSRF, validasi
├── module/
│   ├── admin/
│   │   └── kelola.php        # [BARU] khusus role admin
│   ├── artikel/              # dari Praktikum 10 (index, tambah, ubah, hapus)
│   ├── auth/                 # [BARU]
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── barang/               # dari Praktikum 9/10 (index, tambah, ubah, hapus)
│   └── dashboard/            # [BARU]
│       ├── index.php
│       └── profil.php
└── template/
    ├── header.php
    ├── sidebar.php           # [DIPERBARUI] menu sesuai status login
    ├── footer.php
    ├── 403.php
    └── 404.php
```

---

## 3. Konfigurasi dan Cara Menjalankan

**Kebutuhan:** PHP 8.x, Apache dengan `mod_rewrite` aktif, MySQL/MariaDB (XAMPP).

1. Salin folder project ke `C:\xampp\htdocs\Lab10Web\lab10_php_oop\`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka phpMyAdmin, lalu impor atau jalankan isi `database.sql` (database: `latihan1`).
4. Cek `config.php`:
   ```php
   $config = [
       "host"     => "localhost",
       "username" => "root",
       "password" => "",
       "db_name"  => "latihan1"
   ];
   ```
5. Cek `.htaccess`, pastikan `RewriteBase` sesuai lokasi folder:
   ```
   RewriteBase /Lab10Web/lab10_php_oop/
   ```
6. Buka di browser: `http://localhost/Lab10Web/lab10_php_oop/`

`BASE_URL` dihitung otomatis di `index.php`, jadi link dan CSS tidak perlu diubah manual jika nama folder berbeda (cukup sesuaikan `RewriteBase`).

---

## 4. Skema Database

Database: `latihan1`

### Tabel `users` (diperbarui pada Praktikum 11)

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, PK, AUTO_INCREMENT | |
| `nama` | VARCHAR(100) | NOT NULL |
| `email` | VARCHAR(120) | NOT NULL, **UNIQUE** |
| `password_hash` | VARCHAR(255) | NOT NULL, hasil `password_hash()` |
| `role` | VARCHAR(20) | NOT NULL, default `'user'` |

Jika tabel `users` sudah ada dan masih kosong:

```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

### Tabel lain

- `data_barang` (`id_barang`, `nama`, `kategori`, `harga_jual`, `harga_beli`, `stok`, `gambar`)
- `artikel` (`id`, `user_id` FK ke `users.id`, `judul`, `kategori`, `status`, `tag`, `isi`, `created_at`)

### Membuat akun admin uji

Daftar dulu lewat halaman registrasi, lalu ubah role lewat phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

---

## 5. Daftar Route

URL berbentuk `/{modul}/{halaman}` (contoh: `/auth/login`). Route yang tidak terdaftar menghasilkan **404**.

| Route | Modul | Akses |
|---|---|---|
| `/artikel/index` | Daftar artikel (tamu hanya melihat yang berstatus publish) | Publik |
| `/artikel/tambah` | Tambah artikel | Login |
| `/artikel/ubah/{id}` | Ubah artikel | Login (penulis/admin) |
| `/artikel/hapus` | Hapus artikel (POST) | Login (penulis/admin) |
| `/barang/index` | Daftar barang | Publik |
| `/barang/tambah` | Tambah barang | Login |
| `/barang/ubah/{id}` | Ubah barang | Login |
| `/barang/hapus` | Hapus barang (POST) | Login |
| `/auth/register` | Registrasi | Publik (login → dialihkan ke dashboard) |
| `/auth/login` | Login | Publik (login → dialihkan ke dashboard) |
| `/auth/logout` | Logout (POST + CSRF) | Login |
| `/dashboard/index` | Dashboard | Login |
| `/dashboard/profil` | Profil dari session | Login |
| `/admin/kelola` | Kelola pengguna | Login + role `admin` (selain itu 403) |

---

## 6. Alur Autentikasi

1. Pengguna mengisi form login (email dan password) beserta token CSRF.
2. Server mencari akun dengan `findUserByEmail()` (prepared statement).
3. `password_verify()` memeriksa password terhadap `password_hash`.
4. Jika cocok, `Auth::login()` memanggil `session_regenerate_id(true)` dan menyimpan `id`, `nama`, `email`, `role` ke `$_SESSION["user"]`. Password dan hash tidak disimpan di session.
5. Pengguna diarahkan ke dashboard. Pada setiap request ke route terproteksi, router memanggil `Auth::requireLogin()` (dan `Auth::hasRole()` untuk route role).
6. Saat logout, session dikosongkan, cookie session dihapus, dan `session_destroy()` dipanggil.

---

## 7. Pengujian

| No | Skenario | Hasil yang diharapkan | Hasil | Screenshot |
|---|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | _(isi)_ | _(isi)_ |
| 2 | Registrasi data kosong / email tidak valid | Validasi server menolak | _(isi)_ | _(isi)_ |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak | _(isi)_ | _(isi)_ |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar" | _(isi)_ | _(isi)_ |
| 5 | Registrasi valid | Data tersimpan, password berupa hash | _(isi)_ | _(isi)_ |
| 6 | Login password salah | Ditolak dengan pesan umum | _(isi)_ | _(isi)_ |
| 7 | Login benar | Session dibuat, dashboard terbuka | _(isi)_ | _(isi)_ |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login | _(isi)_ | _(isi)_ |
| 9 | Refresh dashboard | Status login tetap aktif | _(isi)_ | _(isi)_ |
| 10 | Logout lalu akses dashboard | Session berakhir, akses ditolak | _(isi)_ | _(isi)_ |
| 11 | Akses route tak terdaftar | Halaman 404 | _(isi)_ | _(isi)_ |
| 12 | Role `user` membuka `/admin/kelola` | Ditolak dengan 403 | _(isi)_ | _(isi)_ |

Isi kolom **Hasil** dan tempel screenshot setelah pengujian dilakukan.

### Bukti password di-hash

Kolom `password_hash` pada tabel `users` berisi hash (awalan `$2y$`), bukan password asli.

_(tempel screenshot phpMyAdmin di sini)_

---

## 8. Kendala dan Solusi

**1. Kolom email pada form registrasi tidak ter-style dan label berantakan**

- **Gejala:** kolom Nama dan Password sudah memakai gaya CSS, tetapi kolom Email tampil polos dan label sejajar menyamping.
- **Penyebab:** browser masih memakai `style.css` versi lama dari cache, sehingga aturan `input[type=email]` dan `.form-auth` belum terbaca.
- **Solusi:** hard refresh (`Ctrl + F5`), memastikan `style.css` di folder htdocs sudah versi terbaru, dan menambahkan parameter versi pada link CSS di `template/header.php`:
  ```php
  <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
  ```

**2.** _(isi kendala kedua dan solusinya, contoh: "Headers already sent", 404 pada route auth karena `RewriteBase`, atau login selalu gagal karena kolom hash)_

---

## 9. Daftar Berkas yang Diubah

| Berkas | Perubahan |
|---|---|
| `class/Database.php` | Tambah `findUserByEmail()`, `registerUser()`, `getUsers()`, `getArtikelList()` |
| `class/Auth.php` | Baru: `check`, `user`, `hasRole`, `login`, `logout`, `requireLogin`, `requireRole` |
| `index.php` | `session_start()`, memuat `Auth.php`, whitelist route, `protectedRoutes`, `roleRoutes` |
| `module/auth/*` | Baru: register, login, logout |
| `module/dashboard/*` | Baru: dashboard dan profil |
| `module/admin/kelola.php` | Baru: pengelolaan pengguna khusus admin |
| `template/sidebar.php` | Menu menyesuaikan status login dan role |
| `helpers/functions.php` | Tambah flash message, CSRF, dan helper validasi |
| `database.sql` | Skema `users`, `artikel`, `data_barang` |

---

## 10. Kode Program

Berikut isi berkas-berkas yang dibuat atau diubah pada Praktikum 11.

### 10.1 Database.php (diperluas: `findUserByEmail`, `registerUser`, `getUsers`, `getArtikelList`)

`class/Database.php`

```php
<?php
// Mode exception: kegagalan koneksi dan query dapat ditangkap dengan try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class Database
{
    protected $conn;

    // Hanya tabel dalam daftar ini yang boleh dipakai method get/insert/update/delete
    private $allowedTables = ['data_barang', 'users', 'artikel'];

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            // Detail error hanya dicatat di log
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    // Nama tabel/kolom tidak dapat dijadikan parameter prepared statement,
    // sehingga harus divalidasi ketat sebelum dimasukkan ke SQL.
    private function identifier($name)
    {
        if (!is_string($name) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Nama tabel/kolom tidak valid.");
        }
        return '`' . $name . '`';
    }

    private function table($table)
    {
        if (!in_array($table, $this->allowedTables, true)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        return $this->identifier($table);
    }

    // Menentukan tipe bind_param (i, d, s) dari tipe nilai PHP
    private function types(array $values)
    {
        $types = '';
        foreach ($values as $v) {
            if (is_int($v)) {
                $types .= 'i';
            } elseif (is_float($v)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        return $types;
    }

    // Menjalankan SQL dengan prepared statement. Gunakan tanda ? untuk nilai input.
    public function query($sql, array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $params = array_values($params);
            $stmt->bind_param($this->types($params), ...$params);
        }
        $stmt->execute();
        return $stmt;
    }

    // Membaca semua baris dari tabel
    public function getAll($table, $orderBy, $arah = 'DESC')
    {
        $arah = (strtoupper($arah) === 'ASC') ? 'ASC' : 'DESC';
        $sql = "SELECT * FROM " . $this->table($table)
            . " ORDER BY " . $this->identifier($orderBy) . " " . $arah;
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Membaca satu baris berdasarkan kolom, return array atau null
    public function get($table, $kolom, $nilai)
    {
        $sql = "SELECT * FROM " . $this->table($table)
            . " WHERE " . $this->identifier($kolom) . " = ? LIMIT 1";
        $row = $this->query($sql, [$nilai])->get_result()->fetch_assoc();
        return $row ?: null;
    }

    // Menyimpan data, return id baris baru
    public function insert($table, array $data)
    {
        $kolom = [];
        foreach (array_keys($data) as $k) {
            $kolom[] = $this->identifier($k);
        }
        $placeholder = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO " . $this->table($table)
            . " (" . implode(', ', $kolom) . ") VALUES (" . $placeholder . ")";
        $this->query($sql, array_values($data));
        return $this->conn->insert_id;
    }

    // Mengubah data berdasarkan kolom id
    public function update($table, array $data, $kolomId, $id)
    {
        $set = [];
        foreach (array_keys($data) as $k) {
            $set[] = $this->identifier($k) . " = ?";
        }
        $sql = "UPDATE " . $this->table($table)
            . " SET " . implode(', ', $set)
            . " WHERE " . $this->identifier($kolomId) . " = ?";
        $params = array_values($data);
        $params[] = $id;
        $this->query($sql, $params);
        return true;
    }

    // Menghapus data berdasarkan kolom id, return true jika ada baris terhapus
    public function delete($table, $kolomId, $id)
    {
        $sql = "DELETE FROM " . $this->table($table)
            . " WHERE " . $this->identifier($kolomId) . " = ?";
        return $this->query($sql, [$id])->affected_rows > 0;
    }

    // ---------- Autentikasi (Praktikum 11) ----------

    // Mencari pengguna berdasarkan email, return array atau null
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    // Menyimpan pengguna baru. Role selalu "user" dan tidak berasal dari input.
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    // Daftar pengguna tanpa password_hash (untuk halaman admin)
    public function getUsers()
    {
        return $this->conn
            ->query("SELECT id, nama, email, role FROM users ORDER BY id ASC")
            ->fetch_all(MYSQLI_ASSOC);
    }

    // ---------- Artikel ----------

    // Daftar artikel beserta nama penulis. Tamu hanya melihat yang berstatus publish.
    public function getArtikelList($hanyaPublish = true)
    {
        $sql = "SELECT a.id, a.user_id, a.judul, a.kategori, a.status, a.tag,
                       a.isi, a.created_at, u.nama AS penulis
                FROM artikel a
                LEFT JOIN users u ON u.id = a.user_id";
        if ($hanyaPublish) {
            $sql .= " WHERE a.status = 'publish'";
        }
        $sql .= " ORDER BY a.id DESC";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function close()
    {
        $this->conn->close();
    }
}
```

### 10.2 Auth.php (baru)

`class/Auth.php`

```php
<?php
// Memusatkan pemeriksaan status login dan role.
// Class ini mengasumsikan session sudah dimulai oleh index.php.
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function hasRole($role)
    {
        return self::check() && (($_SESSION["user"]["role"] ?? "") === $role);
    }

    // Membuat session login. Password dan hash tidak disimpan ke session.
    public static function login(array $user)
    {
        session_regenerate_id(true); // mencegah session fixation
        $_SESSION["user"] = [
            "id"    => (int) $user["id"],
            "nama"  => $user["nama"],
            "email" => $user["email"],
            "role"  => $user["role"],
        ];
    }

    // Menghapus data session, cookie session, dan menghentikan session
    public static function logout()
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), "",
                time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            setFlash('error', 'Silakan login terlebih dahulu.');
            redirect('auth/login');
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (!self::hasRole($role)) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
```

### 10.3 index.php (front controller dan router)

`index.php`

```php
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
```

### 10.4 module/auth/register.php

`module/auth/register.php`

```php
<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

// Pengguna yang sudah login tidak perlu registrasi lagi
if (Auth::check()) {
    redirect('dashboard/index');
}

$pageTitle = 'Registrasi';
$errors = [];
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = is_string($_POST['nama'] ?? null) ? trim($_POST['nama']) : '';
    $email      = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password   = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $konfirmasi = is_string($_POST['konfirmasi'] ?? null) ? $_POST['konfirmasi'] : '';

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        if ($nama === '' || mb_strlen($nama) > 100) {
            $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
            $errors[] = 'Email harus valid (maksimal 120 karakter).';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password minimal 8 karakter.';
        } elseif (strlen($password) > 72) {
            // bcrypt hanya memproses 72 byte pertama
            $errors[] = 'Password maksimal 72 karakter.';
        } elseif (!hash_equals($password, $konfirmasi)) {
            $errors[] = 'Konfirmasi password tidak sama.';
        }

        if (!$errors) {
            try {
                if ($db->findUserByEmail($email)) {
                    $errors[] = 'Email sudah terdaftar.';
                } else {
                    // Password asli tidak pernah disimpan, hanya hash-nya
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $db->registerUser($nama, $email, $hash);
                    setFlash('success', 'Registrasi berhasil. Silakan login.');
                    redirect('auth/login');
                }
            } catch (Throwable $ex) {
                error_log($ex->getMessage());
                // Kode 1062 = duplicate entry (email sudah ada, mis. dua request bersamaan)
                $errors[] = ($ex instanceof mysqli_sql_exception && $ex->getCode() === 1062)
                    ? 'Email sudah terdaftar.'
                    : 'Terjadi kesalahan pada proses registrasi.';
            }
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?= renderErrors($errors) ?>
<form method="post" action="<?= e(url('auth/register')) ?>" class="form-auth">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="8" required>

    <label for="konfirmasi">Konfirmasi Password</label>
    <input type="password" id="konfirmasi" name="konfirmasi" minlength="8" required>

    <button type="submit">Daftar</button>
</form>
<p><a href="<?= e(url('auth/login')) ?>">Sudah punya akun? Login</a></p>
```

### 10.5 module/auth/login.php

`module/auth/login.php`

```php
<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

if (Auth::check()) {
    redirect('dashboard/index');
}

$pageTitle = 'Login';
$pesan = '';
$email = '';

// Hash tiruan: password_verify tetap dijalankan walau email tidak ditemukan,
// agar waktu proses tidak membedakan email terdaftar dan tidak terdaftar.
$hashTiruan = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!csrfValid()) {
        $pesan = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        try {
            $user  = $db->findUserByEmail($email);
            $valid = password_verify($password, $user['password_hash'] ?? $hashTiruan);

            if ($user && $valid) {
                Auth::login($user);
                setFlash('success', 'Login berhasil. Selamat datang, ' . $user['nama'] . '.');
                redirect('dashboard/index');
            }
            // Pesan umum: tidak membocorkan apakah email terdaftar
            $pesan = 'Email atau password tidak sesuai.';
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesan = 'Terjadi kesalahan saat login.';
        }
    }
}
?>
<h2>Login</h2>
<?= renderErrors($pesan !== '' ? [$pesan] : []) ?>
<form method="post" action="<?= e(url('auth/login')) ?>" class="form-auth">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Login</button>
</form>
<p><a href="<?= e(url('auth/register')) ?>">Belum punya akun? Registrasi</a></p>
```

### 10.6 module/auth/logout.php

`module/auth/logout.php`

```php
<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

// Logout mengubah state, jadi hanya diterima lewat POST dengan token CSRF.
// Membuka URL ini langsung (GET) tidak mengeluarkan pengguna.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfValid()) {
    redirect(Auth::check() ? 'dashboard/index' : 'auth/login');
}

Auth::logout();

// Mulai session baru (kosong) hanya untuk membawa pesan notifikasi
session_start();
session_regenerate_id(true);
setFlash('success', 'Anda telah logout.');
redirect('auth/login');
```

### 10.7 module/dashboard/index.php

`module/dashboard/index.php`

```php
<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Dashboard';
$user = Auth::user();
?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= e($user['nama']) ?>.</p>
<p>Email: <?= e($user['email']) ?></p>
<p>Role: <?= e($user['role']) ?></p>

<p>
    <a class="btn-tambah" href="<?= e(url('artikel/tambah')) ?>">Tulis Artikel</a>
    <a class="btn-tambah" href="<?= e(url('dashboard/profil')) ?>">Lihat Profil</a>
</p>
```

### 10.8 module/dashboard/profil.php

`module/dashboard/profil.php`

```php
<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Profil';
$user = Auth::user();
?>
<h2>Profil Pengguna</h2>
<dl class="profil">
    <dt>Nama</dt>
    <dd><?= e($user['nama']) ?></dd>
    <dt>Email</dt>
    <dd><?= e($user['email']) ?></dd>
    <dt>Role</dt>
    <dd><?= e($user['role']) ?></dd>
</dl>
```

### 10.9 module/admin/kelola.php

`module/admin/kelola.php`

```php
<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

// Pemeriksaan kedua (pertahanan berlapis): router sudah memeriksa role,
// tetapi modul tetap memastikan sendiri.
Auth::requireRole('admin');

$pageTitle = 'Kelola Pengguna';
$users = $db->getUsers();
?>
<h2>Kelola Pengguna</h2>
<p>Hanya pengguna dengan role admin yang dapat membuka halaman ini.</p>

<div class="tabel">
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int) $u['id'] ?></td>
                <td><?= e($u['nama']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge"><?= e($u['role']) ?></span></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
```

### 10.10 template/sidebar.php

`template/sidebar.php`

```php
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
```

### 10.11 database.sql

`database.sql`

```sql
-- Referensi skema database project lab10_php_oop (database: latihan1).
-- Jalankan hanya bagian yang belum ada. Sesuaikan jika skema lo berbeda.
CREATE DATABASE IF NOT EXISTS latihan1;
USE latihan1;

-- Praktikum 9 dan 10: data barang
CREATE TABLE IF NOT EXISTS data_barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga_jual INT NOT NULL DEFAULT 0,
    harga_beli INT NOT NULL DEFAULT 0,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255) NOT NULL DEFAULT ''
);

-- Praktikum 11: pengguna (autentikasi)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);
-- Jika tabel users sudah ada (dari Latihan 3) dan masih kosong, gunakan ini:
-- ALTER TABLE users
--     ADD COLUMN password_hash VARCHAR(255) NOT NULL,
--     ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Praktikum 10 (pengayaan) dan 11: artikel
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    judul VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    tag VARCHAR(255) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Menjadikan akun uji sebagai admin (daftar dulu lewat halaman registrasi):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

---

## 11. Repository

URL repository: _(isi URL repository, branch `praktikum-11`)_
