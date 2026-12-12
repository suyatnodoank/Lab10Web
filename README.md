# Lab10Web: Praktikum 10 (PHP OOP dan Framework Modular) dan Praktikum 11 (Autentikasi dan Manajemen Sesi PHP)

**Mata Kuliah:** Pemrograman Web

**Nama:** Suyatno

**NIM:** 312510129

**Kelas:** I253C

---

## 1. Tujuan Project

Repository ini berisi hasil Praktikum 10 (PHP OOP dan Framework Modular) dan Praktikum 11 (Autentikasi dan Manajemen Sesi PHP). Praktikum 11 melanjutkan project `lab10_php_oop` dari Praktikum 10, bukan aplikasi baru. Tujuan Praktikum 10 adalah menerapkan konsep pemrograman berorientasi objek pada PHP dan menyusun aplikasi dengan struktur modular, meliputi:

1. Class dan object, termasuk property, method, constructor, dan visibility.
2. Class library `Form` untuk membuat form secara dinamis.
3. Class library `Database` berbasis MySQLi dengan prepared statement.
4. Struktur direktori modular dengan front controller, routing whitelist, halaman 404, dan URL rewrite melalui `.htaccess`.
5. Refactoring aplikasi CRUD (data barang) dari Praktikum 9 menggunakan class `Form` dan `Database`.

Tujuan Praktikum 11 adalah menambahkan autentikasi pada project tersebut, meliputi:

1. Registrasi pengguna dengan password hash (`password_hash()`).
2. Login dan logout dengan `password_verify()`.
3. Manajemen session PHP dan pembatasan akses route berdasarkan status login dan role.
4. Integrasi autentikasi dengan class `Database`, router, modul, dan template Praktikum 10.

## 2. Kebutuhan Perangkat

| Kebutuhan | Keterangan |
|---|---|
| Web server dan database lokal | XAMPP (Apache dan MySQL/MariaDB) |
| Bahasa pemrograman | PHP 8.x dengan ekstensi `mysqli` dan `mysqlnd` |
| Editor kode | Visual Studio Code |
| Browser | Google Chrome (atau browser lain) |
| Version control | Git dan GitHub |

## 3. Cara Menjalankan Aplikasi

1. Clone atau salin repository ini ke dalam folder `htdocs` XAMPP, sehingga path-nya menjadi `C:\xampp\htdocs\Lab10Web`.
2. Jalankan modul **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Siapkan database sesuai bagian "Persiapan database" di bawah.
4. Buka browser dan akses URL berikut:

| Bagian | URL |
|---|---|
| Latihan 1 (Mobil) | `http://localhost/Lab10Web/latihan1/mobil.php` |
| Latihan 1 (Mahasiswa) | `http://localhost/Lab10Web/latihan1/mahasiswa.php` |
| Latihan 2 (Form) | `http://localhost/Lab10Web/latihan2/form_input.php` |
| Latihan 3 (Tes koneksi) | `http://localhost/Lab10Web/latihan3/tes_koneksi.php` |
| Latihan 3 (Data user) | `http://localhost/Lab10Web/latihan3/users.php` |
| Tugas Integrasi (CRUD) | `http://localhost/Lab10Web/lab10_php_oop/` |
| Praktikum 11 (Registrasi) | `http://localhost/Lab10Web/lab10_php_oop/auth/register` |
| Praktikum 11 (Login) | `http://localhost/Lab10Web/lab10_php_oop/auth/login` |

> File PHP harus diakses melalui `localhost`, bukan dengan membuka file secara langsung (`file:///`), karena PHP hanya dieksekusi oleh web server.

**Persiapan database:**

1. **Latihan 3** memakai database `latihan_oop` dengan tabel `users`. Skema ada di `latihan3/database.sql` dan dijalankan melalui phpMyAdmin (tab SQL). Pengaturan koneksi ada di `latihan3/config.php`.

```sql
CREATE DATABASE latihan_oop;
USE latihan_oop;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);
```

2. **Tugas Integrasi** memakai database `latihan1` dengan tabel `data_barang` dari Praktikum 9 (kolom: `id_barang`, `nama`, `kategori`, `harga_jual`, `harga_beli`, `stok`, `gambar`). Pengaturan koneksi ada di `lab10_php_oop/config.php`. Berkas `lab10_php_oop/database.sql` hanya referensi skema jika tabel belum ada.
3. Salin gambar barang lama (jika ada) ke folder `lab10_php_oop/assets/uploads/`.
4. Pastikan `mod_rewrite` aktif dan `AllowOverride` mengizinkan `.htaccess` (default XAMPP sudah sesuai). Nilai `RewriteBase` pada `lab10_php_oop/.htaccess` harus sama dengan URL folder project (`/Lab10Web/lab10_php_oop/`).

**Tambahan persiapan database Praktikum 11:** database `latihan1` kini memakai tiga tabel: `data_barang`, `users`, dan `artikel`. Skema lengkap ada di `lab10_php_oop/database.sql`. Tabel `users` memiliki kolom `id`, `nama`, `email` (UNIQUE), `password_hash` (VARCHAR 255), dan `role` (VARCHAR 20, default `user`). Jika tabel `users` sudah ada dan masih kosong, cukup jalankan:

```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Akun admin uji dibuat dengan mendaftar lewat halaman registrasi, lalu mengubah role-nya lewat phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

Akun uji tidak menyertakan password asli di repository.

Sesuaikan `host`, `username`, `password`, dan `db_name` pada `config.php` dengan lingkungan lokal. Kredensial database tidak boleh diunggah ke repository publik.

## 4. Struktur Direktori

```
Lab10Web/
├── latihan1/
│   ├── mobil.php
│   ├── mahasiswa.php
│   └── style.css
├── latihan2/
│   ├── class/
│   │   └── Form.php
│   ├── form_input.php
│   ├── terima.php
│   └── style.css
├── latihan3/
│   ├── class/
│   │   ├── Form.php
│   │   └── Database.php
│   ├── config.php
│   ├── database.sql
│   ├── tes_koneksi.php
│   ├── users.php
│   └── style.css
├── lab10_php_oop/
│   ├── .htaccess
│   ├── config.php
│   ├── database.sql
│   ├── index.php
│   ├── class/
│   │   ├── Database.php
│   │   ├── Form.php
│   │   └── Auth.php                [Praktikum 11]
│   ├── helpers/
│   │   └── functions.php
│   ├── module/
│   │   ├── barang/
│   │   │   ├── index.php
│   │   │   ├── tambah.php
│   │   │   ├── ubah.php
│   │   │   └── hapus.php
│   │   ├── artikel/
│   │   │   ├── index.php
│   │   │   ├── tambah.php
│   │   │   ├── ubah.php
│   │   │   └── hapus.php
│   │   ├── auth/                   [Praktikum 11]
│   │   │   ├── register.php
│   │   │   ├── login.php
│   │   │   └── logout.php
│   │   ├── dashboard/              [Praktikum 11]
│   │   │   ├── index.php
│   │   │   └── profil.php
│   │   └── admin/                  [Praktikum 11]
│   │       └── kelola.php
│   ├── template/
│   │   ├── header.php
│   │   ├── sidebar.php
│   │   ├── footer.php
│   │   ├── 403.php
│   │   └── 404.php
│   └── assets/
│       ├── css/
│       │   └── style.css
│       └── uploads/
└── README.md
```

Setiap folder latihan dibuat mandiri (memiliki salinan `class/` dan `style.css` sendiri) sehingga dapat dijalankan tanpa bergantung pada folder lain.

Tanggung jawab bagian pada Tugas Integrasi (`lab10_php_oop`):

| Bagian | Tanggung jawab |
|---|---|
| `index.php` | Front controller (gerbang utama) dan router |
| `config.php` | Konfigurasi koneksi database |
| `class/` | Class library yang digunakan kembali (`Database`, `Form`, dan `Auth` untuk status login dan role) |
| `helpers/` | Function umum: escaping, CSRF, validasi, upload gambar, pesan notifikasi |
| `module/` | Halaman fitur yang dikelompokkan per modul (`barang`, `artikel`, `auth`, `dashboard`, `admin`) |
| `template/` | Komponen layout bersama (header, sidebar, footer, halaman 403 dan 404) |
| `.htaccess` | Aturan URL rewrite pada Apache |

## 5. Daftar Rute

Latihan 1, 2, dan 3 belum menggunakan router, sehingga halaman diakses langsung melalui nama file. Router digunakan pada Tugas Integrasi (`lab10_php_oop/index.php`) dengan membaca `PATH_INFO`. Basis URL: `http://localhost/Lab10Web/lab10_php_oop`.

| Rute | File yang dimuat | Metode | Akses | Keterangan |
|---|---|---|---|---|
| `/` atau `/artikel/index` | `module/artikel/index.php` | GET | Publik | Daftar artikel (rute default). Tamu hanya melihat artikel berstatus publish |
| `/artikel/tambah` | `module/artikel/tambah.php` | GET, POST | Login | Tambah artikel |
| `/artikel/ubah/{id}` | `module/artikel/ubah.php` | GET, POST | Login (penulis atau admin) | Ubah artikel |
| `/artikel/hapus` | `module/artikel/hapus.php` | POST | Login (penulis atau admin) | Hapus artikel dengan token CSRF |
| `/barang/index` | `module/barang/index.php` | GET | Publik | Daftar barang |
| `/barang/tambah` | `module/barang/tambah.php` | GET, POST | Login | Tambah barang |
| `/barang/ubah/{id}` | `module/barang/ubah.php` | GET, POST | Login | Ubah barang |
| `/barang/hapus` | `module/barang/hapus.php` | POST | Login | Hapus barang dengan token CSRF |
| `/auth/register` | `module/auth/register.php` | GET, POST | Publik | Registrasi (jika sudah login, dialihkan ke dashboard) |
| `/auth/login` | `module/auth/login.php` | GET, POST | Publik | Login (jika sudah login, dialihkan ke dashboard) |
| `/auth/logout` | `module/auth/logout.php` | POST | Login | Logout dengan token CSRF |
| `/dashboard/index` | `module/dashboard/index.php` | GET | Login | Dashboard |
| `/dashboard/profil` | `module/dashboard/profil.php` | GET | Login | Profil dari data session |
| `/admin/kelola` | `module/admin/kelola.php` | GET | Login dan role `admin` | Daftar pengguna. Role lain mendapat 403 |
| *(selain di atas)* | `template/404.php` | | | Rute tidak terdaftar, status HTTP 404 |

Pada Praktikum 11, rute default berubah dari modul barang menjadi `artikel/index`, dan rute yang memerlukan login terdaftar pada `$protectedRoutes` sedangkan rute yang memerlukan role tertentu terdaftar pada `$roleRoutes`.

Alur request: browser mengirim request, Apache menerapkan rewrite melalui `.htaccess` ke `index.php`, router membaca path dan memilih rute, template menyiapkan layout, modul menjalankan fitur, dan class library menyediakan form serta akses database.

---

## 6. Langkah Praktikum

### Latihan 1: Class dan Object

**Tujuan:** memahami class, object, property, method, constructor, dan visibility.

#### Langkah 1: Membuat folder dan file

Dibuat folder `latihan1` beserta `mobil.php`, `mahasiswa.php`, dan `style.css`.

#### Langkah 2: Praktik class Mobil

Class `Mobil` memiliki property `private` (`warna`, `merk`, `harga`), constructor dengan nilai default, method `gantiWarna()`, dan method `tampilkanInfo()`. Dua object (`$mobilA` dan `$mobilB`) dibuat dengan operator `new`.
<img width="1222" height="1004" alt="image" src="https://github.com/user-attachments/assets/bed1a2a3-20c2-434d-a457-d4aacbd06f76" />


#### Langkah 3: Hasil class Mobil

Perubahan warna pada `$mobilA` tidak memengaruhi `$mobilB`, sehingga keduanya terbukti merupakan object yang berbeda.
<img width="958" height="953" alt="image" src="https://github.com/user-attachments/assets/c927edc3-5119-4710-87be-d35007cb3675" />


#### Langkah 4: Class Mahasiswa

Class `Mahasiswa` memiliki property `nim`, `nama`, dan `programStudi` (semuanya `private`), constructor untuk mengisi ketiganya, method `tampilkanData()`, dan method `ubahProgramStudi()`. Tiga object dibuat dengan data berbeda.

#### Langkah 5: Hasil class Mahasiswa

Setelah program studi object kedua diubah, data object pertama dan ketiga tetap sama sehingga terbukti setiap object bersifat independen.

<img width="934" height="1032" alt="1  Latihan 1 mahasiswa php" src="https://github.com/user-attachments/assets/a88e1573-9554-4139-b393-5ddec19d4794" />

**Pemenuhan kriteria:**

- Class memiliki property, constructor, dan method sesuai ketentuan.
- Property dibuat `private` sehingga perubahan hanya dilakukan melalui method.
- Tiga object dengan data berbeda terbukti independen.

---

### Latihan 2: Pengembangan Form

**Tujuan:** membuat class library `Form` yang menghasilkan field text, password, textarea, select, radio, dan checkbox.

#### Langkah 1: Membuat folder dan file

#### Langkah 2: Membuat class `Form.php`

Class `Form` menyimpan daftar field melalui method `addField()` dan mencetak form melalui `displayForm()`. Pengembangan yang dilakukan sesuai Latihan 2:

| Kebutuhan | Implementasi |
|---|---|
| Field tanggal lahir | Tipe baru `date` (input `type="date"`) |
| Atribut `required` | Parameter `["required" => true]` pada `addField()` |
| Nilai default | Parameter `["value" => ...]` untuk text, select, radio, checkbox (array), dan textarea |
| Tipe tambahan | `hidden` dan `file` (otomatis menambahkan `enctype="multipart/form-data"`) |

Seluruh nilai yang dicetak melalui escaping `htmlspecialchars()`.

<img width="1316" height="1001" alt="image" src="https://github.com/user-attachments/assets/c779c2c2-b18d-4eb9-bd73-e455e61606a5" />

#### Langkah 3: Menggunakan class Form dan halaman penerima

`form_input.php` membuat object `Form` dengan tujuh field. `terima.php` menerima data POST dan menampilkannya kembali dengan escaping HTML. Nilai checkbox yang berupa array digabung dengan `implode()`, sedangkan password tidak ditampilkan.

#### Langkah 4: Pengujian

Pengujian dilakukan pada setiap jenis input, termasuk checkbox yang mengirim lebih dari satu nilai.

<img width="1139" height="1017" alt="3  form input" src="https://github.com/user-attachments/assets/bc11f5b8-c3dd-4fab-aa4e-fae796bf6b3b" />

- Field tanggal lahir, atribut `required`, dan nilai default sudah ditambahkan.
- Halaman penerima POST menampilkan kembali data dengan escaping HTML.
- Seluruh jenis input teruji, termasuk checkbox dengan beberapa nilai.

---

### Latihan 3: Class Database

**Tujuan:** mengelola koneksi dan operasi database melalui class `Database` dengan prepared statement.

#### Langkah 1: Membuat folder, database, dan tabel

Dibuat folder `latihan3`, lalu database `latihan_oop` dan tabel `users` melalui phpMyAdmin menggunakan `database.sql`.

#### Langkah 2: Konfigurasi dan class `Database`

Konfigurasi koneksi dipisahkan pada `config.php` dan dimuat oleh constructor class `Database`. Method yang dibuat:

| Method | Fungsi |
|---|---|
| `__construct()` | Membuka koneksi MySQLi. Kegagalan dicatat ke log dan diubah menjadi `RuntimeException` dengan pesan umum |
| `getAllUsers()` | Membaca seluruh data user |
| `insertUser($nama, $email)` | Menyimpan user dengan prepared statement |
| `deleteUser($id)` | Menghapus user dengan prepared statement |
| `query($sql)` | Menjalankan query langsung (tidak untuk input pengguna) |
| `close()` | Menutup koneksi |

<img width="1179" height="991" alt="image" src="https://github.com/user-attachments/assets/be8327b6-3e6c-4aad-8a0e-b669f3ee2c3b" />

#### Langkah 3: Operasi data

`users.php` menampilkan daftar user, form tambah (dibuat dengan class `Form`), dan tombol hapus (form POST dengan token CSRF). Pengujian mencakup tambah data valid, email tidak valid, email duplikat (kolom `email` bersifat `UNIQUE`), dan hapus data.

#### Jawaban butir 6: mengapa input tidak boleh langsung digabungkan ke string SQL

Jika SQL disusun dengan menyambung string, misalnya `"DELETE FROM users WHERE id = '$id'"`, penyerang dapat mengirim nilai `1' OR '1'='1`. Query berubah menjadi `WHERE id = '1' OR '1'='1'` yang bernilai benar untuk semua baris, sehingga seluruh data terhapus. Kerentanan ini disebut SQL injection (CWE-89, kategori Injection pada OWASP Top 10). Pada prepared statement, perintah SQL dan data dikirim terpisah sehingga input selalu diperlakukan sebagai nilai dan tidak pernah sebagai bagian perintah. Pemakaian `bind_param("i", ...)` juga memaksa nilai berupa angka.

**Pemenuhan kriteria:**

- Koneksi berhasil diuji dan kegagalan koneksi ditangani dengan pesan yang aman.
- Method membaca, menyimpan, dan menghapus data memakai prepared statement.
- Pesan berhasil atau gagal ditampilkan pada setiap operasi.

---

### Tugas Integrasi Utama: CRUD Modular dengan OOP

**Tujuan:** mengimplementasikan konsep OOP dan framework modular pada aplikasi CRUD data barang dari Praktikum 9, dengan hasil akhir memakai class library dan struktur modular.

#### Langkah 1: Membuat struktur direktori

Project dibuat pada folder `lab10_php_oop` dengan direktori `class`, `module`, `template`, `helpers`, dan `assets`. Modul CRUD diberi nama `barang` sesuai domain data.

Pemetaan dari project Praktikum 9:

| Praktikum 9 | Praktikum 10 |
|---|---|
| `config/database.php` | `config.php` (dipakai oleh class `Database`) |
| `modules/barang/list.php`, `add.php`, `edit.php`, `delete.php` | `module/barang/index.php`, `tambah.php`, `ubah.php`, `hapus.php` |
| `views/header.php`, `footer.php`, `404.php` | `template/header.php`, `sidebar.php`, `footer.php`, `404.php` |
| `helpers/functions.php` | `helpers/functions.php` (disesuaikan dengan URL baru) |
| Query MySQLi langsung di setiap modul | Method class `Database` |
| Form HTML manual | Class `Form` melalui fungsi `formBarang()` |
| Router `?page=barang/list` | Router `PATH_INFO`, misalnya `/barang/index` |

<img width="1169" height="775" alt="image" src="https://github.com/user-attachments/assets/bee5dc2f-5fff-4def-bf11-99b0096d46f1" />

#### Langkah 2: Memindahkan konfigurasi ke `config.php`

Konfigurasi koneksi (`host`, `username`, `password`, `db_name`) disimpan pada `config.php` dan dibaca oleh constructor class `Database`.

#### Langkah 3: Menempatkan class library di `class/`

`class/Database.php` menyediakan koneksi dan method `query()`, `getAll()`, `get()`, `insert()`, `update()`, dan `delete()` yang seluruhnya memakai prepared statement. Nama tabel dibatasi whitelist (`$allowedTables`) dan nama kolom divalidasi dengan regex, karena nama tabel dan kolom tidak dapat dijadikan parameter prepared statement. `class/Form.php` adalah class `Form` dari Latihan 2 yang ditambah teks bantuan (`help`). Function umum (escaping, CSRF, validasi, upload gambar, pesan notifikasi) berada di `helpers/functions.php`.

#### Langkah 4: Membuat front controller, routing, dan `.htaccess`

`index.php` menjadi gerbang utama. Router membaca `PATH_INFO`, memecahnya menjadi segmen modul, halaman, dan parameter, lalu mencocokkannya dengan whitelist rute. Rute yang tidak terdaftar atau memiliki segmen berlebih menghasilkan status 404. Konten modul ditampung dengan `ob_start()` sebelum template dicetak agar redirect setelah tambah, ubah, dan hapus tetap berfungsi.

`.htaccess` meneruskan URL yang bukan file atau direktori fisik ke `index.php`, dan memblokir akses langsung (403) ke `class/`, `module/`, `template/`, `helpers/`, dan `config.php`.

<img width="1155" height="847" alt="forbiden " src="https://github.com/user-attachments/assets/58ec826c-d50e-499c-bfe3-8e5d9b360141" />

#### Langkah 5: Membuat template

Template terdiri dari `header.php` (dokumen HTML, judul, sidebar, dan pesan notifikasi), `sidebar.php` (menu dengan penanda rute aktif), dan `footer.php`. Seluruh tautan dan aset memakai fungsi `url()` berbasis `BASE_URL` sehingga CSS dan gambar tetap termuat pada URL bertingkat.

#### Langkah 6: Membuat modul CRUD di `module/barang/`

| Modul | Penjelasan |
|---|---|
| `index.php` | Membaca data melalui `$db->getAll()` dan menampilkannya dalam tabel |
| `tambah.php` | Validasi input, unggah gambar, lalu `$db->insert()`. Form dibuat dengan class `Form` |
| `ubah.php` | Mengambil data melalui `$db->get()`, form terisi nilai lama, lalu `$db->update()`. Gambar lama dihapus jika diganti |
| `hapus.php` | Hanya menerima POST dengan token CSRF, lalu `$db->delete()` |

#### Langkah 7: Pengujian CRUD

| Pengujian | Hasil yang diharapkan |
|---|---|
| Membuka `/lab10_php_oop/` | Daftar barang tampil (rute default) |
| Upload file bukan gambar | Ditolak dengan pesan error |
| Ubah barang dan ganti gambar | Data berubah, gambar lama terhapus |
| Hapus barang | Muncul konfirmasi, data terhapus |
| Membuka `/admin/rahasia` | Halaman 404 |

<img width="952" height="970" alt="image" src="https://github.com/user-attachments/assets/18444ac8-cffe-4755-a279-dedb2c37155d" />

<img width="943" height="906" alt="image" src="https://github.com/user-attachments/assets/5762ff70-7ccf-4f30-831c-1774782922e1" />

<img width="945" height="956" alt="image" src="https://github.com/user-attachments/assets/7f853460-4f3b-45e6-8095-c2a8adef0f01" />

<img width="1164" height="1037" alt="6  404 not found" src="https://github.com/user-attachments/assets/b17e3533-a547-456c-bfd1-5a0c7d13eb36" />

**Pemenuhan kriteria:**

- Class `Form.php` dan `Database.php` berada di `class/`, dan konfigurasi koneksi dipindahkan ke `config.php`.
- Form tambah dan ubah dibangun dengan class `Form`, sedangkan seluruh operasi data memakai class `Database`.
- Halaman CRUD dikelompokkan pada `module/barang/` dan memakai template bersama (header, sidebar, footer).
- `index.php` berperan sebagai front controller dengan routing whitelist dan halaman 404.
- `.htaccess` membuat URL tidak perlu menuliskan `index.php`.
- Seluruh operasi CRUD, navigasi, dan penanganan halaman tidak ditemukan teruji.

**Penyesuaian dari contoh modul dan peningkatan keamanan:**

| Penyesuaian | Alasan |
|---|---|
| Constructor `Database` dibungkus `try/catch` | Pada PHP 8.1 ke atas, kegagalan koneksi melempar `mysqli_sql_exception` sehingga pengecekan `connect_error` saja tidak cukup dan pesan error mentah dapat tampil ke pengguna |
| `Database` generik dengan whitelist tabel dan validasi nama kolom | Nama tabel dan kolom tidak dapat diparameterkan sehingga harus dibatasi |
| `BASE_URL` dan fungsi `url()` | Pada URL bertingkat (`/barang/ubah/5`), path relatif ke CSS dan gambar akan salah |
| `ob_start()` pada router | Modul melakukan redirect dengan `header()`, yang gagal jika template sudah mencetak output (*headers already sent*) |
| Penghapusan lewat form POST dengan token CSRF | Mencegah data terhapus hanya karena URL dibuka |
| Upload gambar divalidasi (`getimagesize()`, whitelist tipe, batas 2 MB, nama file diacak) | Mencegah unggahan file berbahaya |
| Seluruh output melalui `e()` | Mencegah XSS |
| `.htaccess` memblokir akses langsung ke direktori internal | Mencegah eksekusi file di luar router |

---

### Praktikum 11: Autentikasi dan Manajemen Sesi PHP

**Tujuan:** menambahkan registrasi, login, logout, session, pembatasan akses route, dan hak akses berdasarkan role pada project `lab10_php_oop`. Struktur modular, routing whitelist, class `Form`, dan class `Database` dari Praktikum 10 dipertahankan.

#### Langkah 1: Persiapan database

Tabel `users` diperbarui dengan kolom `password_hash` (VARCHAR 255) dan `role` (VARCHAR 20, default `user`). Kolom `email` bersifat UNIQUE. Tabel `artikel` ditambahkan dengan kolom `user_id` yang berelasi ke `users.id` sehingga setiap artikel memiliki penulis. Skema lengkap ada pada `lab10_php_oop/database.sql`.

<img width="958" height="903" alt="image" src="https://github.com/user-attachments/assets/37a0a979-6401-4756-ae1d-80a8f3e4182e" />


#### Langkah 2: Memperluas class `Database`

Constructor, properti koneksi, `config.php`, dan method CRUD dari Praktikum 10 tetap dipertahankan. Method yang ditambahkan:

| Method | Fungsi |
|---|---|
| `findUserByEmail($email)` | Mengambil satu user berdasarkan email dengan prepared statement |
| `registerUser($nama, $email, $passwordHash)` | Menyimpan user baru dengan role `user` |
| `getUsers()` | Mengambil daftar user untuk halaman admin (tanpa kolom hash) |
| `getArtikelList($hanyaPublish)` | Mengambil daftar artikel beserta nama penulis |

#### Langkah 3: Membuat class `Auth`

`class/Auth.php` memusatkan pemeriksaan status login dan role. Class ini mengasumsikan session sudah dimulai oleh `index.php`.

| Method | Fungsi |
|---|---|
| `check()` | Memeriksa apakah ada session login |
| `user()` | Mengambil data user dari session |
| `hasRole($role)` | Memeriksa role user yang sedang login |
| `login($user)` | Memanggil `session_regenerate_id(true)` lalu menyimpan `id`, `nama`, `email`, `role` ke session. Password dan hash tidak disimpan |
| `logout()` | Mengosongkan session, menghapus cookie session, dan `session_destroy()` |
| `requireLogin()` | Mengalihkan ke halaman login jika belum login |
| `requireRole($role)` | Menolak dengan status 403 jika role tidak sesuai |

#### Langkah 4: Memperbarui front controller dan routing

Pada `index.php`, `session_start()` dipanggil paling awal sebelum template mengeluarkan output, dengan cookie session `httponly` dan `samesite=Lax`. `Auth.php` dimuat, lalu route autentikasi didaftarkan ke whitelist. Dua daftar baru dipakai oleh router:

- `$protectedRoutes`: route yang mewajibkan login (dashboard, profil, tambah/ubah/hapus barang, tambah/ubah/hapus artikel).
- `$roleRoutes`: route yang mewajibkan role tertentu (`admin/kelola` untuk role `admin`).

Router memeriksa akses di sisi server sebelum modul dijalankan. Route terproteksi dikirim dengan header `Cache-Control: no-store` agar tidak bisa dibuka kembali lewat tombol Back setelah logout. Jika role tidak sesuai, router menampilkan `template/403.php` dengan status 403.

#### Langkah 5: Modul registrasi

`module/auth/register.php` menerima nama, email, password, dan konfirmasi password. Validasi dilakukan di server: nama wajib diisi, email valid, password 8 sampai 72 karakter, dan konfirmasi harus sama. Email yang sudah terdaftar ditolak (diperiksa dengan `findUserByEmail()` dan dijaga lagi oleh indeks UNIQUE). Password disimpan sebagai hasil `password_hash()`, dan role selalu `user` karena tidak ada pilihan role pada form.

<img width="960" height="941" alt="image" src="https://github.com/user-attachments/assets/767ee4ee-b060-48b5-bd15-e98f79d85cee" />


#### Langkah 6: Modul login

`module/auth/login.php` mengambil user berdasarkan email lalu memeriksa password dengan `password_verify()`. Jika benar, `Auth::login()` membuat session dan pengguna diarahkan ke dashboard. Pesan gagal dibuat umum ("Email atau password tidak sesuai.") agar tidak membocorkan apakah email terdaftar. `password_verify()` tetap dijalankan terhadap hash tiruan saat email tidak ditemukan supaya waktu proses tidak membedakan email terdaftar dan tidak terdaftar.

<img width="962" height="965" alt="image" src="https://github.com/user-attachments/assets/8ad5e90f-2710-471f-9142-b554cf7e3f3a" />


<img width="957" height="995" alt="image" src="https://github.com/user-attachments/assets/029e4c23-3c2a-4281-aec5-31869ff407d1" />


#### Langkah 7: Dashboard, profil, dan logout

`module/dashboard/index.php` menampilkan nama, email, dan role dari session. `module/dashboard/profil.php` menampilkan data profil yang sama dalam bentuk daftar. Keduanya masuk `$protectedRoutes`. `module/auth/logout.php` hanya menerima POST dengan token CSRF, lalu memanggil `Auth::logout()` (session dikosongkan, cookie dihapus, session dihancurkan) dan mengarahkan ke halaman login dengan pesan "Anda telah logout."

<img width="961" height="976" alt="image" src="https://github.com/user-attachments/assets/6200372f-274a-4db8-99ad-9380b4c9678c" />
<img width="953" height="898" alt="image" src="https://github.com/user-attachments/assets/9afcb8ab-a6ce-430e-b639-43031f82e86b" />
<img width="960" height="877" alt="image" src="https://github.com/user-attachments/assets/effed6e5-dc16-47a1-85e2-6254d5281f59" />



#### Langkah 8: Menyesuaikan navigasi template

`template/sidebar.php` menampilkan menu sesuai status login. Pengguna yang belum login melihat menu Login dan Registrasi. Pengguna yang sudah login melihat nama dan role, menu Dashboard, Profil, Tambah Artikel, Tambah Barang, dan tombol Logout. Menu Kelola Pengguna hanya muncul untuk role `admin`. Menyembunyikan menu bukan pengganti pemeriksaan akses, karena pembatasan sebenarnya tetap dilakukan oleh router.

#### Langkah 9: Pengayaan role admin

Route `admin/kelola` didaftarkan ke whitelist dan `$roleRoutes`. Modulnya memanggil `Auth::requireRole('admin')` sekali lagi sebagai pemeriksaan kedua (pertahanan berlapis). Role akun uji diatur lewat phpMyAdmin dan tidak ada pilihan admin pada form registrasi publik.

<img width="939" height="886" alt="image" src="https://github.com/user-attachments/assets/13495ebc-e0ff-454c-947d-71961081e426" />

#### Langkah 10: Integrasi dengan modul yang sudah ada

Halaman tambah, ubah, dan hapus data pada modul `barang` dan `artikel` dimasukkan ke `$protectedRoutes`, sedangkan halaman daftar tetap publik. Pada modul `artikel`, tamu hanya melihat artikel berstatus publish, dan hanya penulis artikel atau admin yang boleh mengubah atau menghapusnya (fungsi `bolehKelolaArtikel()`).

#### Langkah 11: Pengujian

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil |
| 2 | Registrasi data kosong atau email tidak valid | Validasi server menolak data |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar" |
| 5 | Registrasi valid | Data tersimpan, password berupa hash |
| 6 | Login dengan password salah | Login ditolak dengan pesan umum |
| 7 | Login benar | Session dibuat dan dashboard terbuka |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login |
| 9 | Refresh dashboard | Status login tetap aktif |
| 10 | Logout lalu akses dashboard | Session berakhir dan akses ditolak |
| 11 | Akses route tak terdaftar | Halaman 404 |
| 12 | Role `user` membuka `/admin/kelola` | Ditolak dengan 403 |

1. Form registrasi tampil
<img width="958" height="850" alt="image" src="https://github.com/user-attachments/assets/7398b709-fe22-44f3-bacb-e9cc1ade0dff" />
2. Validasi server menolak data
<img width="959" height="898" alt="image" src="https://github.com/user-attachments/assets/7261124b-741a-4889-9029-60c554b279cd" />
3. Registrasi ditolak
<img width="959" height="945" alt="image" src="https://github.com/user-attachments/assets/c00fc006-133f-4d79-9b4c-b76a8a04e6c7" />
4. Pesan "Email sudah terdaftar"
<img width="956" height="930" alt="image" src="https://github.com/user-attachments/assets/4c314b74-4b3a-4439-aabc-2492e6926806" />
5. Registrasi valid
<img width="957" height="895" alt="image" src="https://github.com/user-attachments/assets/9b873cff-1b0b-43bf-9115-2d6f73e84359" />
6. Login dengan password salah
<img width="959" height="851" alt="image" src="https://github.com/user-attachments/assets/8d46a812-cf12-45dc-b3ac-77917aa7433a" />
7. Login benar
<img width="952" height="814" alt="image" src="https://github.com/user-attachments/assets/fdf75ee0-59e6-45eb-9472-3b386649191d" />
8. Akses dashboard tanpa login
<img width="963" height="827" alt="image" src="https://github.com/user-attachments/assets/d3fbb66e-ffec-4669-a30b-5ef5303ef92f" />
9. Refresh dashboard
<img width="961" height="819" alt="image" src="https://github.com/user-attachments/assets/5559f2e2-4e11-40f5-b5dd-fcf3636be53f" />
10. Logout lalu akses dashboard
<img width="959" height="832" alt="image" src="https://github.com/user-attachments/assets/4d45b2f7-c8f9-4d10-9023-60305906e3c0" />
<img width="962" height="610" alt="image" src="https://github.com/user-attachments/assets/58cca9e3-c7de-4060-9849-241c6b0f8db6" />
<img width="955" height="949" alt="image" src="https://github.com/user-attachments/assets/4918b030-bdc9-4802-bd0e-60b00220d828" />
11. Akses route tak terdaftar
<img width="957" height="752" alt="image" src="https://github.com/user-attachments/assets/f4af809a-827f-4e20-b0c9-ffdb9920a7e8" />
12. Role `user` membuka `/admin/kelola`
<img width="939" height="886" alt="image" src="https://github.com/user-attachments/assets/13495ebc-e0ff-454c-947d-71961081e426" />


#### Jawaban pertanyaan pemahaman

1. **Autentikasi dan otorisasi.** Autentikasi memastikan identitas pengguna (siapa dia), sedangkan otorisasi menentukan apa yang boleh dilakukan pengguna tersebut.
2. **Alasan password tidak disimpan sebagai teks biasa.** Jika database bocor, semua password langsung terbaca dan dapat dipakai di layanan lain. Dengan hash, password asli tidak dapat dibaca langsung.
3. **`password_hash()` dan `password_verify()`.** `password_hash()` membuat hash satu arah (dengan salt acak) saat registrasi. `password_verify()` memeriksa apakah password yang diketik cocok dengan hash tersimpan saat login.
4. **Fungsi `session_start()`.** Memulai atau melanjutkan session dan mengirim cookie session ke browser. Harus dipanggil sebelum output karena header HTTP tidak dapat dikirim setelah ada output (*headers already sent*).
5. **`session_regenerate_id(true)` setelah login.** Mengganti ID session agar ID yang dipakai sebelum login tidak bisa dimanfaatkan penyerang (session fixation). Parameter `true` menghapus session lama.
6. **Data yang layak disimpan ke session.** Data identitas yang tidak sensitif seperti `id`, `nama`, `email`, dan `role`. Password dan hash tidak boleh disimpan.
7. **Alasan pemeriksaan di sisi server.** Pengguna dapat membuka URL mana pun secara langsung. Hanya server yang tidak bisa dimanipulasi pengguna, sehingga pemeriksaan di browser atau tampilan saja tidak aman.
8. **Menyembunyikan menu dan membatasi route.** Menyembunyikan menu hanya mengubah tampilan, sedangkan URL tetap bisa diketik. Membatasi route membuat server menolak permintaan tanpa hak akses.
9. **Alasan role tidak boleh dipilih saat registrasi.** Jika boleh dipilih, siapa pun bisa mendaftar sebagai admin (privilege escalation). Role admin hanya diberikan lewat database oleh pengelola.
10. **Alur login sampai dashboard.** Browser mengirim email dan password melalui form POST beserta token CSRF. Server memvalidasi token, mencari akun lewat `findUserByEmail()`, memeriksa password dengan `password_verify()`, lalu `Auth::login()` meregenerasi ID session dan menyimpan data user ke `$_SESSION`. Pengguna diarahkan ke `dashboard/index`. Router memeriksa `Auth::requireLogin()` pada request tersebut, dan jika lolos, modul dashboard menampilkan data dari session.

**Pemenuhan kriteria:**

- Registrasi memvalidasi input, email unik, dan password disimpan sebagai hash.
- Login memakai `password_verify()`, session dibuat saat login dan dihapus saat logout.
- Route terproteksi menolak akses tanpa login, dan pembatasan role dilakukan di sisi server.
- Class `Database`, `Form`, router, modul CRUD, dan template Praktikum 10 tetap dipakai.

**Penyesuaian dari contoh modul dan peningkatan keamanan:**

| Penyesuaian | Alasan |
|---|---|
| Redirect memakai fungsi `redirect()` dan `url()` berbasis `BASE_URL` | Contoh modul menulis `/Lab10Web/...` langsung sehingga gagal jika nama folder berbeda |
| Token CSRF pada form registrasi, login, logout, dan hapus | Mencegah permintaan palsu dari situs lain |
| Logout hanya lewat POST | Operasi yang mengubah state tidak boleh dipicu hanya dengan membuka URL |
| Password dibatasi 8 sampai 72 karakter | bcrypt hanya memproses 72 byte pertama |
| `password_verify()` terhadap hash tiruan saat email tidak ditemukan | Waktu respons tidak membedakan email terdaftar dan tidak terdaftar |
| Kegagalan duplikat email (kode MySQL 1062) ditangani | Menutup kemungkinan dua request bersamaan dengan email yang sama |
| Cookie session `httponly` dan `samesite=Lax` | Mengurangi risiko pencurian session lewat JavaScript dan CSRF |
| Header `Cache-Control: no-store` pada route terproteksi | Halaman tidak bisa dibuka lewat tombol Back setelah logout |
| Pemeriksaan role ganda (router dan modul `admin/kelola`) | Pertahanan berlapis |

---

## 7. Kendala dan Cara Mengatasinya

| No | Kendala | Penyebab | Solusi |
|---|---|---|---|
| 1 | `Fatal error: Uncaught mysqli_sql_exception` saat koneksi database gagal (Latihan 3) | Pada PHP 8.1 ke atas, `new mysqli()` melempar exception, sedangkan contoh modul hanya memeriksa `connect_error` | Membungkus pembuatan koneksi dengan `try/catch` dan melempar `RuntimeException` dengan pesan umum. Detail error dicatat ke log |
| 2 | Form ubah tidak menampilkan data lama, dan file gambar tidak terkirim | Class `Form` pada contoh modul belum mendukung nilai awal dan tidak menambahkan `enctype="multipart/form-data"` | Menambah parameter `value` pada `addField()`, tipe `file` dan `hidden`, serta `enctype` otomatis jika ada field `file` |
| 3 | URL `/barang/index` menghasilkan 404 dari Apache (bukan dari router) | `RewriteBase` tidak sama dengan folder project, atau `mod_rewrite` dan `AllowOverride` belum aktif | Menyesuaikan `RewriteBase` menjadi `/Lab10Web/lab10_php_oop/`, mengaktifkan `mod_rewrite`, memastikan `AllowOverride All`, lalu me-restart Apache |
| 4 | Kolom email pada form registrasi tidak ter-style dan label berantakan (Praktikum 11) | Browser masih memakai `style.css` versi lama dari cache sehingga aturan `input[type=email]` dan `.form-auth` belum terbaca | Hard refresh (`Ctrl + F5`), memastikan `style.css` di folder htdocs sudah versi terbaru, dan menambahkan parameter versi pada link CSS di `template/header.php` (`?v=<?= filemtime(...) ?>`) |

## 8. Kesimpulan

Pendekatan OOP mengelompokkan data dan perilaku dalam class sehingga kode lebih terorganisasi dan dapat dipakai ulang. Class library `Form` dan `Database` memisahkan pembuatan form dan akses data dari halaman aplikasi, sedangkan front controller dengan routing whitelist memusatkan pengaturan alur permintaan. Pada Tugas Integrasi, aplikasi CRUD dari Praktikum 9 berhasil dipindahkan ke struktur `class`, `module`, dan `template` tanpa mengubah fiturnya, dan penambahan fitur baru cukup dilakukan dengan membuat modul baru serta mendaftarkan rutenya.

Pada Praktikum 11, fitur autentikasi ditambahkan ke struktur modular yang sama: class `Auth` memusatkan pemeriksaan login dan role, class `Database` diperluas untuk pengelolaan pengguna, dan router memeriksa hak akses di sisi server sebelum modul dijalankan. Password disimpan sebagai hash, session dibuat dan dihapus dengan benar, dan role admin hanya dapat diberikan lewat database. Hasilnya membuktikan bahwa struktur modular memudahkan penambahan fitur baru tanpa mengubah modul CRUD yang sudah ada.

---
