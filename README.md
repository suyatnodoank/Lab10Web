# Lab10Web: Praktikum 12 Integrasi API dan Web Dinamis

**Mata Kuliah:** Pemrograman Web

**Nama:** Suyatno

**NIM:** 312510129

**Kelas:** I253C

---

## 1. Tujuan Project

Praktikum 12 melanjutkan project `lab10_php_oop` dari Praktikum 10 dan 11 (class library, routing, modul, template, login, dan session). Tujuan yang dicapai:

1. Memahami API, REST, endpoint, request, response, dan JSON.
2. Membangun endpoint REST `api/artikel.php` yang menghasilkan JSON murni dengan status HTTP yang sesuai.
3. Mengambil dan menampilkan data dengan Fetch API tanpa memuat ulang halaman.
4. Mengirim data dari browser dengan method POST, serta mengubah (PUT, PATCH) dan menghapus (DELETE) data sebagai pengayaan.
5. Menerapkan validasi server, autentikasi session, otorisasi, dan perlindungan CSRF pada endpoint yang mengubah data.

## 2. Kebutuhan Perangkat

| Kebutuhan | Keterangan |
|---|---|
| Web server dan database lokal | XAMPP (Apache dan MySQL/MariaDB) |
| Bahasa pemrograman | PHP 8.x dengan ekstensi `mysqli` dan `mysqlnd`, serta JavaScript (Fetch API) |
| Editor kode | Visual Studio Code |
| Browser | Google Chrome dengan DevTools (tab Network dan Console) |
| Alat uji opsional | Postman atau Thunder Client |
| Version control | Git dan GitHub |

## 3. Cara Menjalankan Aplikasi

1. Salin atau clone repository ke `C:\xampp\htdocs\Lab10Web`.
2. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Pastikan database `latihan1` memiliki tabel `data_barang`, `users`, dan `artikel` (skema ada di `lab10_php_oop/database.sql`, tidak ada perubahan skema pada Praktikum 12).
4. Daftar dan login melalui halaman registrasi, karena endpoint yang mengubah data memerlukan login.
5. Buka alamat berikut:

| Bagian | URL |
|---|---|
| Aplikasi (Praktikum 10 dan 11) | `http://localhost/Lab10Web/lab10_php_oop/` |
| Halaman demo Fetch | `http://localhost/Lab10Web/lab10_php_oop/artikel/api-demo` |
| Endpoint API (GET daftar artikel) | `http://localhost/Lab10Web/lab10_php_oop/api/artikel.php` |

Jika tampilan atau perilaku JavaScript tidak berubah setelah file diganti, muat ulang dengan **Ctrl + F5** karena browser dapat menyimpan cache.

## 4. Struktur Direktori

```
Lab10Web/
├── README.md
└── lab10_php_oop/
    ├── .htaccess
    ├── config.php
    ├── database.sql
    ├── index.php                    [UBAH] route artikel/api-demo
    ├── api/
    │   └── artikel.php              [BARU] endpoint REST
    ├── assets/
    │   ├── css/style.css            [UBAH] gaya halaman demo
    │   ├── js/
    │   │   └── artikel-api.js       [BARU] Fetch (GET, POST, PUT, DELETE)
    │   └── uploads/
    ├── class/
    │   ├── Auth.php
    │   ├── Database.php             [UBAH] + getArtikelDetail()
    │   └── Form.php
    ├── helpers/
    │   └── functions.php            [UBAH] + csrfValidHeader()
    ├── module/
    │   ├── admin/
    │   ├── artikel/
    │   │   ├── api-demo.php         [BARU] halaman pemanggil API
    │   │   └── (index, tambah, ubah, hapus dari Praktikum 11)
    │   ├── auth/
    │   ├── barang/
    │   └── dashboard/
    └── template/
        └── sidebar.php              [UBAH] menu "Artikel (API)"
```

Endpoint API dibuat sebagai file PHP mandiri yang mengirim JSON murni (tanpa header dan footer HTML), terpisah dari router `index.php`. Berkas `.htaccess` tidak mengalihkan `api/artikel.php` karena file tersebut ada secara fisik.

## 5. Daftar Rute dan Endpoint

**Rute halaman baru** (basis `http://localhost/Lab10Web/lab10_php_oop`):

| Rute | File | Metode | Akses |
|---|---|---|---|
| `/artikel/api-demo` | `module/artikel/api-demo.php` | GET | Publik |

**Endpoint API** (`/api/artikel.php`):

| Method | URL | Autentikasi | Body | Status sukses | Fungsi |
|---|---|---|---|---|---|
| GET | `/api/artikel.php` | Publik (tamu hanya melihat artikel `publish`) | - | 200 | Daftar artikel |
| GET | `/api/artikel.php?id=5` | Publik (sama seperti di atas) | - | 200 | Satu artikel |
| POST | `/api/artikel.php` | Login dan token CSRF | JSON | 201 | Membuat artikel |
| PUT | `/api/artikel.php?id=5` | Login, penulis atau admin, token CSRF | JSON lengkap | 200 | Mengganti artikel |
| PATCH | `/api/artikel.php?id=5` | Login, penulis atau admin, token CSRF | JSON sebagian | 200 | Mengubah sebagian field |
| DELETE | `/api/artikel.php?id=5` | Login, penulis atau admin, token CSRF | - | 200 | Menghapus artikel |

**Status error:**

| Status | Kondisi |
|---|---|
| 400 | Body bukan JSON valid, `id` tidak valid atau tidak ada, atau validasi gagal (disertai daftar `errors`) |
| 401 | Request tulis tanpa login |
| 403 | Token CSRF salah, atau pengguna bukan penulis/admin artikel tersebut |
| 404 | Artikel tidak ditemukan (artikel draft juga dianggap tidak ada bagi tamu) |
| 405 | Method selain GET, POST, PUT, PATCH, dan DELETE |
| 413 | Body lebih dari 64 KB |
| 415 | `Content-Type` bukan `application/json` |
| 500 | Kesalahan server atau database (pesan umum, detail hanya di log) |

**Format request dan response:**

Request POST (token CSRF dikirim lewat header `X-CSRF-Token`, nilainya berasal dari session dan disisipkan pada halaman demo):

```
POST /Lab10Web/lab10_php_oop/api/artikel.php
Content-Type: application/json
X-CSRF-Token: <token session>

{"judul":"Belajar REST API","kategori":"Pemrograman","status":"publish","tag":["PHP","Web"],"isi":"REST API memakai HTTP method untuk mengelola resource."}
```

Response sukses (201):

```json
{
  "success": true,
  "message": "Artikel berhasil ditambahkan",
  "id": 7,
  "data": {
    "id": 7,
    "judul": "Belajar REST API",
    "kategori": "Pemrograman",
    "status": "publish",
    "tag": ["PHP", "Web"],
    "isi": "REST API memakai HTTP method untuk mengelola resource.",
    "penulis": "Suyatno",
    "created_at": "2026-12-20 10:15:00",
    "dapat_dikelola": true
  }
}
```

Response gagal validasi (400):

```json
{
  "success": false,
  "message": "Data tidak valid",
  "errors": ["Judul wajib diisi (maksimal 150 karakter)."]
}
```

Response tanpa login (401):

```json
{ "success": false, "message": "Silakan login terlebih dahulu" }
```

**Autentikasi:** API memakai session cookie yang sama dengan aplikasi. Karena cookie dikirim otomatis oleh browser, setiap request yang mengubah data juga wajib membawa token CSRF pada header `X-CSRF-Token`. Respons tidak pernah memuat `password_hash` atau data sensitif lain.

---

## 6. Langkah Praktikum

### Latihan 1: Endpoint GET dan Fetch

**Tujuan:** membuat endpoint yang menghasilkan JSON, lalu menampilkannya di halaman dengan Fetch.

#### Langkah 1: Menambah struktur direktori

Ditambahkan direktori `api/` untuk endpoint, `assets/js/` untuk JavaScript, dan `module/artikel/api-demo.php` sebagai halaman pemanggil. Route `artikel/api-demo` didaftarkan pada whitelist `index.php` dan menu "Artikel (API)" ditambahkan pada sidebar.

<img width="771" height="839" alt="image" src="https://github.com/user-attachments/assets/2e085aed-88e9-4720-9bf9-0222741a4dae" />

#### Langkah 2: Endpoint GET

`api/artikel.php` mengatur header `Content-Type: application/json; charset=utf-8`, menolak method yang tidak didukung dengan status 405, lalu membaca data melalui method class `Database` (`getArtikelList()` dan `getArtikelDetail()`). Properti koneksi `$conn` bersifat `protected` sehingga tidak diakses langsung dari endpoint, dan enkapsulasi class tetap terjaga. Setiap kesalahan ditangkap dan dijawab dengan status 500 dan pesan umum.

<img width="957" height="567" alt="image" src="https://github.com/user-attachments/assets/431388cd-62eb-4552-a07d-c4e2901a96b3" />

#### Langkah 3: Pengujian pada tab Network

Request GET diperiksa pada DevTools: URL, method, status 200, dan isi response.

<img width="711" height="697" alt="image" src="https://github.com/user-attachments/assets/08e0dfce-91c6-471c-a631-9d7d9740244f" />
<img width="705" height="518" alt="image" src="https://github.com/user-attachments/assets/6ee9121b-982c-414f-9e60-ed98e3874227" />


#### Langkah 4: Fetch dan tampilan data

`assets/js/artikel-api.js` memanggil endpoint dengan `fetch()`, memeriksa `response.ok`, mengurai JSON dengan `response.json()`, dan membangun elemen halaman menggunakan `textContent` agar karakter HTML tidak dieksekusi. Tiga kondisi ditangani: *loading* ("Memuat data..."), *empty* ("Belum ada artikel."), dan *error* ("Gagal memuat data: ...").

<img width="1455" height="1019" alt="image" src="https://github.com/user-attachments/assets/925ca595-2337-4c54-a144-9bef1c4215f4" />
<img width="1448" height="989" alt="image" src="https://github.com/user-attachments/assets/1c09036c-fa8b-4cc1-b163-a335b32d3ef6" />
<img width="1432" height="993" alt="image" src="https://github.com/user-attachments/assets/622cd104-10b0-4e2b-aed8-0ee771436c60" />

**Pemenuhan kriteria:**

- Endpoint GET menghasilkan JSON valid dengan status HTTP yang sesuai.
- Halaman frontend mengambil data dengan Fetch dan menampilkan state loading, empty, dan error.
- Struktur modular Praktikum 10 dan 11 dipertahankan.

---

### Latihan 2: Mengirim Data dengan POST

**Tujuan:** membuat data baru dari browser tanpa memuat ulang halaman, dengan validasi dan autentikasi.

#### Langkah 1: Endpoint POST

Endpoint memeriksa berurutan: login (401), token CSRF pada header (403), `Content-Type` JSON (415), isi JSON (400), lalu validasi field memakai `validasiArtikel()` (400 beserta daftar `errors`). Data disimpan dengan prepared statement melalui `$db->insert()`, penulis diambil dari session (bukan dari body), dan respons berupa status 201 dengan data artikel yang baru dibuat.

#### Langkah 2: Form dan Fetch POST

Form pada halaman demo dikirim dengan `fetch()` method POST, header `Content-Type: application/json`, dan header `X-CSRF-Token`. Setelah berhasil, form dikosongkan dan daftar artikel dimuat ulang tanpa reload halaman.

<img width="1648" height="1024" alt="image" src="https://github.com/user-attachments/assets/3c1b2e4f-10fe-4197-bbcb-0f4a58abe407" />

<img width="681" height="924" alt="image" src="https://github.com/user-attachments/assets/eceec36f-4b88-4632-87b1-60e9e4a77d19" />
<img width="668" height="650" alt="image" src="https://github.com/user-attachments/assets/11528515-38ad-42c4-b763-d1decd597964" />

<img width="1613" height="899" alt="image" src="https://github.com/user-attachments/assets/58d37570-b0e6-43e9-a7d5-86c49a4ec518" />

#### Langkah 3: Pengujian penolakan

Request yang tidak valid atau tidak berwenang ditolak server dengan JSON, bukan redirect HTML.

<img width="1729" height="935" alt="image" src="https://github.com/user-attachments/assets/d0def5b0-ae21-40a6-ad31-fc8f07654461" />

<img width="1725" height="993" alt="image" src="https://github.com/user-attachments/assets/86942b07-71f4-4915-a4ef-aef12ab20d3d" />

**Pemenuhan kriteria:**

- POST hanya dapat dipakai pengguna yang sudah login.
- Input divalidasi di server dan data tersimpan di database.
- Error dikirim sebagai JSON dengan status 400, 401, dan 405.

---

### Pengayaan: PUT, PATCH, dan DELETE

Method PUT mengganti artikel secara utuh (seluruh field wajib dikirim), PATCH hanya mengubah field yang dikirim (sisanya memakai nilai lama lalu divalidasi ulang), dan DELETE menghapus artikel. ID dikirim lewat query string (`?id=5`) dan divalidasi sebagai bilangan bulat. Ketiga method memakai prepared statement, wajib login dan token CSRF, serta hanya boleh dilakukan penulis artikel atau admin (403 jika bukan). Pada halaman demo, tombol Ubah memakai PUT dan tombol Hapus memakai DELETE.

<img width="1716" height="985" alt="image" src="https://github.com/user-attachments/assets/d1375cc9-d920-4147-a77e-b30f5ebad6ee" />

<img width="1720" height="959" alt="image" src="https://github.com/user-attachments/assets/003d3267-9a6f-41ec-97a8-e5c1347c1baf" />

---

### Pengujian Keamanan Tampilan dan Integrasi

Judul artikel berisi tag HTML (misalnya `<h1></h1>`) harus tampil sebagai teks biasa, bukan dieksekusi. Fitur CRUD dan autentikasi dari Praktikum 10 dan 11 diuji ulang agar tetap berjalan.

<img width="1032" height="907" alt="image" src="https://github.com/user-attachments/assets/426cd94b-08fe-45af-8ab1-b3eb5f8fdc02" />

<img width="1039" height="909" alt="image" src="https://github.com/user-attachments/assets/24221a08-2bc8-4cf9-b6b3-f5653ae7e980" />

### Skenario Pengujian API

| No | Skenario | Cara menguji | Hasil yang diharapkan |
|---|---|---|---|
| 1 | GET endpoint artikel | Buka `/api/artikel.php` | Status 200, JSON daftar artikel |
| 2 | GET saat tabel kosong | Opsional, pada data uji | `data` berupa array kosong |
| 3 | POST tanpa judul/isi | Console (lihat snippet 1) | Status 400 dan pesan validasi |
| 4 | POST tanpa login | Kirim form di jendela incognito | Status 401 dan JSON |
| 5 | POST valid setelah login | Kirim form di halaman demo | Status 201, data tersimpan |
| 6 | Method tidak didukung | Console (lihat snippet 2) | Status 405 |
| 7 | Database tidak tersedia | Matikan MySQL, buka endpoint | Status 500, pesan umum |
| 8 | Fetch gagal jaringan | DevTools Network pilih Offline, jalankan `loadArtikel()` di Console | Pesan "Gagal memuat data" tampil di halaman |
| 9 | Data berisi karakter HTML | Simpan judul `<b>uji</b>` | Tampil sebagai teks |

Snippet untuk Console pada halaman demo (setelah login):

```js
// Snippet 1: POST dengan judul dan isi kosong (harus 400)
const app = document.getElementById('artikel-app');
fetch(app.dataset.api, {
  method: 'POST',
  headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': app.dataset.csrf },
  body: JSON.stringify({ judul: '', isi: '' })
}).then(r => r.json().then(j => console.log(r.status, j)));

// Snippet 2: method yang tidak didukung (harus 405)
fetch(app.dataset.api, { method: 'OPTIONS' }).then(r => console.log(r.status));
```

### Penyesuaian dari Contoh Modul

| Penyesuaian | Alasan |
|---|---|
| Endpoint memakai method `Database` (`getArtikelList()`, `getArtikelDetail()`, `insert()`, `update()`, `delete()`), bukan `$db->conn` | `$conn` bersifat `protected`, dan enkapsulasi class dipertahankan |
| Validasi memakai `validasiArtikel()` yang sama dengan form biasa | Aturan validasi konsisten antara halaman web dan API |
| Token CSRF dikirim lewat header `X-CSRF-Token` | API memakai session cookie yang rawan CSRF, dan request JSON tidak punya field form |
| Endpoint menolak `Content-Type` selain JSON (415) dan body lebih dari 64 KB (413) | Pemeriksaan input sebelum diproses |
| `display_errors` dimatikan pada endpoint | Peringatan PHP yang tercetak akan merusak format JSON |
| URL API dan token dibaca dari atribut `data-*` yang dibuat PHP | Nama folder project tidak ditulis langsung di JavaScript |
| Artikel draft disembunyikan dari tamu (404) | Tamu tidak boleh mengetahui keberadaan artikel yang belum terbit |
| Hanya penulis atau admin yang boleh PUT, PATCH, dan DELETE | Mencegah pengguna lain mengubah artikel dengan menebak ID |

---

## 7. Kendala dan Cara Mengatasinya

| No | Kendala | Penyebab | Solusi |
|---|---|---|---|
| 1 | `Cannot access protected property Database::$conn` saat memakai kode contoh modul | Contoh modul memakai `$db->conn`, padahal properti tersebut `protected` | Menambah method publik pada `Database` dan memanggilnya dari endpoint |
| 2 | Respons API diawali pesan peringatan PHP sehingga `response.json()` gagal | `display_errors` aktif dan peringatan tercetak sebelum JSON | Mematikan `display_errors` pada endpoint dan mencatat error ke log |
| 3 | POST dari form selalu dijawab 403 "Token CSRF tidak valid" | Token tidak ikut dikirim pada request Fetch | Menyisipkan token ke atribut `data-csrf` dan mengirimnya lewat header `X-CSRF-Token` |
| 4 | Fetch ke `/Lab10Web/api/artikel.php` menghasilkan 404 | Prefix URL pada contoh modul tidak sesuai dengan folder project (`lab10_php_oop`) | Membuat URL API dengan `url()` di PHP dan membacanya dari atribut `data-api` |
| 5 | Perubahan pada `artikel-api.js` tidak terlihat di browser | File JavaScript lama masih tersimpan di cache browser | Memuat ulang dengan Ctrl + F5 atau mencentang Disable cache pada DevTools |

## 8. Kesimpulan

REST API memisahkan penyediaan data dari tampilan: server menghasilkan JSON dengan status HTTP yang jelas, sedangkan browser mengambil dan menampilkan data dengan Fetch tanpa memuat ulang halaman. Pada praktikum ini, endpoint `api/artikel.php` memakai ulang class `Database`, validasi, dan sistem login dari Praktikum 10 dan 11. Endpoint yang mengubah data wajib melewati autentikasi, otorisasi, validasi server, dan perlindungan CSRF, sedangkan tampilan di sisi browser memakai `textContent` agar data pengguna tidak dieksekusi sebagai HTML.
