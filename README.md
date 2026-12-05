# Lab10Web: Praktikum 10 PHP OOP dan Framework Modular

**Mata Kuliah:** Pemrograman Web

**Nama:** Suyatno

**NIM:** 312510129

**Kelas:** I253C
---

## 1. Tujuan Project

Repository ini berisi hasil Praktikum 10 (PHP OOP dan Framework Modular). Tujuannya adalah menerapkan konsep pemrograman berorientasi objek pada PHP dan menyusun aplikasi dengan struktur modular, meliputi:

1. Class dan object, termasuk property, method, constructor, dan visibility.
2. Class library `Form` untuk membuat form secara dinamis.
3. Class library `Database` berbasis MySQLi dengan prepared statement.
4. Struktur direktori modular dengan front controller, routing whitelist, halaman 404, dan URL rewrite melalui `.htaccess`.
5. Refactoring aplikasi CRUD (data barang) dari Praktikum 9 menggunakan class `Form` dan `Database`.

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
│   │   └── Form.php
│   ├── helpers/
│   │   └── functions.php
│   ├── module/
│   │   └── barang/
│   │       ├── index.php
│   │       ├── tambah.php
│   │       ├── ubah.php
│   │       └── hapus.php
│   ├── template/
│   │   ├── header.php
│   │   ├── sidebar.php
│   │   ├── footer.php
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
| `class/` | Class library yang digunakan kembali (`Database`, `Form`) |
| `helpers/` | Function umum: escaping, CSRF, validasi, upload gambar, pesan notifikasi |
| `module/` | Halaman fitur yang dikelompokkan per modul (`barang`) |
| `template/` | Komponen layout bersama (header, sidebar, footer, halaman 404) |
| `.htaccess` | Aturan URL rewrite pada Apache |

## 5. Daftar Rute

Latihan 1, 2, dan 3 belum menggunakan router, sehingga halaman diakses langsung melalui nama file. Router digunakan pada Tugas Integrasi (`lab10_php_oop/index.php`) dengan membaca `PATH_INFO`. Basis URL: `http://localhost/Lab10Web/lab10_php_oop`.

| Rute | File yang dimuat | Metode | Keterangan |
|---|---|---|---|
| `/` atau `/barang/index` | `module/barang/index.php` | GET | Daftar barang (rute default) |
| `/barang/tambah` | `module/barang/tambah.php` | GET, POST | Form dan proses tambah barang |
| `/barang/ubah/{id}` | `module/barang/ubah.php` | GET, POST | Form dan proses ubah barang |
| `/barang/hapus` | `module/barang/hapus.php` | POST | Proses hapus barang (hanya POST dengan token CSRF) |
| *(selain di atas)* | `template/404.php` | | Rute tidak terdaftar, status HTTP 404 |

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

## 7. Kendala dan Cara Mengatasinya

| No | Kendala | Penyebab | Solusi |
|---|---|---|---|
| 1 | `Fatal error: Uncaught mysqli_sql_exception` saat koneksi database gagal (Latihan 3) | Pada PHP 8.1 ke atas, `new mysqli()` melempar exception, sedangkan contoh modul hanya memeriksa `connect_error` | Membungkus pembuatan koneksi dengan `try/catch` dan melempar `RuntimeException` dengan pesan umum. Detail error dicatat ke log |
| 2 | Form ubah tidak menampilkan data lama, dan file gambar tidak terkirim | Class `Form` pada contoh modul belum mendukung nilai awal dan tidak menambahkan `enctype="multipart/form-data"` | Menambah parameter `value` pada `addField()`, tipe `file` dan `hidden`, serta `enctype` otomatis jika ada field `file` |
| 3 | URL `/barang/index` menghasilkan 404 dari Apache (bukan dari router) | `RewriteBase` tidak sama dengan folder project, atau `mod_rewrite` dan `AllowOverride` belum aktif | Menyesuaikan `RewriteBase` menjadi `/Lab10Web/lab10_php_oop/`, mengaktifkan `mod_rewrite`, memastikan `AllowOverride All`, lalu me-restart Apache |

## 8. Kesimpulan

Pendekatan OOP mengelompokkan data dan perilaku dalam class sehingga kode lebih terorganisasi dan dapat dipakai ulang. Class library `Form` dan `Database` memisahkan pembuatan form dan akses data dari halaman aplikasi, sedangkan front controller dengan routing whitelist memusatkan pengaturan alur permintaan. Pada Tugas Integrasi, aplikasi CRUD dari Praktikum 9 berhasil dipindahkan ke struktur `class`, `module`, dan `template` tanpa mengubah fiturnya, dan penambahan fitur baru cukup dilakukan dengan membuat modul baru serta mendaftarkan rutenya.
