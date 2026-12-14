# PRAKTIKUM 12 — INTEGRASI API DAN WEB DINAMIS

## Identitas Mahasiswa

- **Nama:** Febryvia Deya Nur Havidtar Murti Aqsa
- **NIM:** 312510194
- **Kelas:** I251B
- **Program Studi:** Teknik Informatika
- **Perguruan Tinggi:** Universitas Pelita Bangsa
- **Mata Kuliah:** Pemrograman Web
- **Praktikum:** Pertemuan 12
- **Materi:** REST API, JSON, HTTP Method, Fetch/AJAX

---

## 1. Deskripsi Proyek

Proyek ini merupakan lanjutan dari Praktikum 10 (PHP OOP dan Framework Modular) dan Praktikum 11 (Autentikasi dan Manajemen Sesi). Pada Praktikum 12, aplikasi artikel yang sebelumnya hanya menampilkan data lewat halaman PHP diperluas dengan sebuah **REST API sederhana** untuk resource `artikel`.

API tersebut dibuat sebagai file PHP mandiri yang mengeluarkan data dalam format **JSON**. Halaman **Demo API (Fetch)** kemudian memanggil API itu memakai **Fetch API** pada JavaScript, sehingga daftar artikel dapat dimuat, ditambah, diubah, dan dihapus **tanpa memuat ulang halaman**.

Selain itu, praktikum ini menerapkan validasi di sisi server, pemeriksaan login yang menghasilkan status HTTP yang tepat (401, 403, 404, 400, dan 500), serta perlindungan **CSRF** untuk request yang mengubah data.

## 2. Tujuan Praktikum

1. Memahami perbedaan API dan REST API serta fungsi endpoint.
2. Memahami perbedaan HTTP method GET, POST, PUT, PATCH, dan DELETE.
3. Menghasilkan dan membaca data JSON pada PHP (`json_encode()` dan `json_decode()`) serta pada JavaScript (`JSON.stringify()` dan `response.json()`).
4. Menggunakan Fetch API untuk mengambil dan mengirim data tanpa reload halaman.
5. Menerapkan validasi di server, pemeriksaan login, dan token CSRF pada API berbasis session.
6. Membedakan kode status HTTP 400, 401, 403, 404, dan 500 serta menampilkannya dengan benar di sisi pengguna.

## 3. Teknologi dan Perangkat yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman untuk API dan halaman aplikasi |
| MySQL / MariaDB | Database `latihan_oop` |
| JavaScript (Fetch API) | Memanggil API dari browser tanpa reload |
| JSON | Format pertukaran data antara browser dan server |
| HTML dan CSS | Struktur dan tampilan halaman |
| Apache dan XAMPP | Web server dan paket server lokal |
| phpMyAdmin | Memeriksa isi database |
| Google Chrome (DevTools) | Menguji aplikasi dan memeriksa request pada tab Network dan Console |
| Visual Studio Code | Editor kode program |

## 4. Fitur Baru pada Praktikum 12

| Fitur | Keterangan |
|---|---|
| Endpoint `api/artikel.php` | REST API untuk resource artikel (GET, POST, PUT, PATCH, DELETE) |
| Halaman Demo API (Fetch) | Halaman `artikel/api-demo` untuk menampilkan, menambah, mengubah, dan menghapus artikel tanpa reload |
| Validasi server-side | Pemeriksaan judul, isi, kategori, status, dan tag sebelum data disimpan |
| Pemeriksaan login | Request yang mengubah data tanpa login dibalas status 401 dalam bentuk JSON |
| Token CSRF pada API | Request POST, PUT, PATCH, dan DELETE wajib membawa header `X-CSRF-Token` |
| Penanganan error | Setiap kegagalan dibalas dengan status HTTP dan pesan JSON yang sesuai |

## 5. Struktur Folder Proyek

File yang **baru atau berubah** pada Praktikum 12 diberi tanda `(BARU)` atau `(UBAH)`.

```text
lab10_php_oop/
├── api/
│   └── artikel.php               (BARU)  Endpoint REST API artikel
├── assets/
│   ├── css/style.css
│   └── js/
│       └── artikel-api.js        (BARU)  Fetch API: GET, POST, PATCH, DELETE
├── class/
│   ├── Auth.php
│   ├── Database.php
│   ├── Form.php
│   └── Helper.php
├── database/
├── module/
│   ├── artikel/
│   │   ├── api-demo.php          (BARU)  Halaman pemanggil API
│   │   └── ...
│   ├── auth/
│   ├── kategori/
│   └── ...
├── screenshots/
│   └── praktikum12/              (BARU)  Dokumentasi tampilan Praktikum 12
├── template/
├── config.php
└── index.php                     (UBAH)  Menambah route artikel/api-demo
```

### Penjelasan File Utama

| File | Fungsi |
|---|---|
| `api/artikel.php` | Menerima request, memeriksa login dan CSRF, memvalidasi input, mengakses database lewat class `Database`, lalu membalas dengan JSON |
| `assets/js/artikel-api.js` | Mengirim request dengan Fetch, memeriksa `response.ok`, mengubah data dengan `JSON.stringify()` dan `response.json()`, serta memperbarui tampilan |
| `module/artikel/api-demo.php` | Menyediakan wadah daftar artikel, form tambah/ubah, serta meneruskan URL API dan token CSRF ke JavaScript melalui atribut `data-*` |
| `index.php` | Menambahkan route `artikel/api-demo` ke dalam daftar route |

## 6. Dokumentasi Endpoint

Alamat dasar: `http://localhost/lab10_php_oop/api/artikel.php`

| Method | Alamat | Fungsi | Login dan CSRF | Status sukses |
|---|---|---|---|---|
| GET | `api/artikel.php` | Mengambil daftar artikel | Tidak wajib | 200 |
| GET | `api/artikel.php?id=5` | Mengambil satu artikel | Tidak wajib | 200 |
| POST | `api/artikel.php` | Membuat artikel baru | Wajib | 201 |
| PUT | `api/artikel.php?id=5` | Mengganti seluruh data artikel | Wajib | 200 |
| PATCH | `api/artikel.php?id=5` | Mengubah sebagian data artikel | Wajib | 200 |
| DELETE | `api/artikel.php?id=5` | Menghapus artikel | Wajib | 200 |

> Catatan: method `PUT` sudah tersedia pada endpoint, tetapi halaman Demo API hanya memakai `PATCH` untuk fitur Ubah, sehingga `PUT` tidak diuji lewat antarmuka.

### Contoh Respons Sukses (GET satu artikel)

```json
{
  "success": true,
  "data": {
    "id": 1,
    "judul": "Mengenal PHP OOP",
    "kategori_id": 1,
    "kategori": "Teknologi",
    "status": "terbit",
    "tag": ["PHP", "OOP"],
    "isi": "Class adalah cetak biru object. Object adalah instance dari class.",
    "created_at": "2026-12-14 15:46:41"
  }
}
```

### Contoh Body Request (POST)

```json
{
  "judul": "Kesehatan",
  "kategori_id": "2",
  "status": "draft",
  "isi": "Pembelajaran kesehatan"
}
```

Request dikirim dengan header `Content-Type: application/json` dan `X-CSRF-Token: <token>`.

### Kode Status yang Digunakan

| Status | Arti | Kapan muncul pada proyek ini |
|---|---|---|
| 200 OK | Berhasil | GET, PUT, PATCH, dan DELETE yang berhasil |
| 201 Created | Data berhasil dibuat | POST yang berhasil |
| 400 Bad Request | Data tidak valid | Body bukan JSON valid, judul atau isi kosong, ID tidak valid, kategori, status, atau tag tidak sesuai |
| 401 Unauthorized | Belum login | POST, PUT, PATCH, atau DELETE tanpa login |
| 403 Forbidden | Ditolak | Token CSRF tidak ada atau tidak cocok |
| 404 Not Found | Tidak ditemukan | Artikel dengan ID yang diminta tidak ada |
| 405 Method Not Allowed | Method tidak didukung | Method di luar GET, POST, PUT, PATCH, DELETE |
| 500 Internal Server Error | Kesalahan server | Kegagalan tak terduga, detailnya hanya dicatat di log server |

## 7. Aturan Validasi di Server

Sebelum data disimpan, server memeriksa hal berikut:

1. Body request harus berupa JSON yang valid.
2. `judul` dan `isi` wajib diisi (spasi di awal dan akhir dipotong), dan `judul` maksimal 150 karakter.
3. `kategori_id` harus berupa angka dan benar-benar ada pada tabel kategori.
4. `status` hanya boleh `draft` atau `terbit`.
5. `tag` hanya boleh berisi `PHP`, `OOP`, `Web`, `Database`, atau `Framework`.

Pada method `PATCH`, hanya field yang dikirim yang diperiksa dan diubah, sedangkan field lain tetap seperti semula.

## 8. Keamanan yang Diterapkan

| Ancaman | Perlindungan |
|---|---|
| SQL Injection | Query memakai prepared statement melalui class `Database` |
| XSS | Teks dari server ditampilkan di halaman dengan `textContent`, bukan `innerHTML` |
| CSRF | Token acak per session (`bin2hex(random_bytes(32))`) dikirim lewat header `X-CSRF-Token` dan dibandingkan dengan `hash_equals()` |
| Akses tanpa login | Server membalas 401 dalam bentuk JSON, bukan mengarahkan ke halaman HTML |
| Kebocoran informasi | Detail error hanya masuk ke `error_log`, pengguna hanya menerima pesan umum |
| Merusak keluaran JSON | `display_errors` dimatikan pada endpoint agar warning PHP tidak tercampur ke dalam JSON |

## 9. Alur Kerja Halaman Demo API

1. Halaman `artikel/api-demo` dimuat, lalu JavaScript memanggil `GET api/artikel.php` dan menampilkan daftar artikel.
2. Saat form disimpan, JavaScript mencegah reload (`event.preventDefault()`), mengubah data menjadi teks JSON dengan `JSON.stringify()`, lalu mengirim `POST`.
3. Tombol **Ubah** mengisi form dengan data artikel dan mengubah mode form menjadi "Ubah Artikel #id". Saat disimpan, request yang dikirim adalah `PATCH`.
4. Tombol **Hapus** menampilkan konfirmasi, kemudian mengirim `DELETE`.
5. Setiap respons dibaca dengan `response.json()`, `response.ok` diperiksa terlebih dahulu, dan pesan dari server ditampilkan di halaman.
6. Setelah berhasil, daftar artikel dimuat ulang tanpa reload halaman.

> Form pada halaman demo sengaja memakai atribut `novalidate` agar form kosong tetap terkirim dan penolakan dari server (status 400) dapat diuji.

## 10. Cara Instalasi dan Menjalankan Proyek

### Langkah 1 — Menempatkan Folder Proyek

Salin folder `lab10_php_oop` ke dalam `htdocs` pada folder instalasi XAMPP, misalnya `C:\xampp\htdocs\lab10_php_oop`.

### Langkah 2 — Menjalankan XAMPP

Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.

### Langkah 3 — Menyiapkan Database

1. Buka `http://localhost/phpmyadmin`.
2. Pastikan database `latihan_oop` sudah ada beserta tabel `artikel`, `kategori`, dan `users` (dari Praktikum 10 dan 11).
3. Jika tabel `users` belum memiliki kolom `password_hash` dan `role`, jalankan `database/praktikum11_migrasi.sql`.

### Langkah 4 — Memeriksa Konfigurasi

Buka `config.php` dan sesuaikan dengan lingkungan lokal.

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

### Langkah 5 — Membuka Aplikasi

| Halaman | Alamat |
|---|---|
| Daftar Artikel | `http://localhost/lab10_php_oop/artikel/index` |
| Registrasi | `http://localhost/lab10_php_oop/auth/register` |
| Login | `http://localhost/lab10_php_oop/auth/login` |
| Demo API (Fetch) | `http://localhost/lab10_php_oop/artikel/api-demo` |
| Endpoint API | `http://localhost/lab10_php_oop/api/artikel.php` |

Untuk menambah, mengubah, dan menghapus artikel melalui Demo API, pengguna harus **login** terlebih dahulu.

## 11. Skenario Pengujian

| No | Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| 1 | GET semua artikel | Buka `api/artikel.php` | JSON berisi daftar artikel, status 200 |
| 2 | GET satu artikel | Buka `api/artikel.php?id=1` | JSON satu artikel, status 200 |
| 3 | Simpan tanpa login | Logout, isi form Demo API, klik Simpan | Pesan "Silakan login terlebih dahulu", status 401 |
| 4 | Validasi form kosong | Login, kosongkan form, klik Simpan | Pesan "Judul dan isi wajib diisi dengan benar", status 400 |
| 5 | Tambah artikel | Isi form lalu Simpan | Artikel muncul tanpa reload, status 201 |
| 6 | Ubah artikel | Klik Ubah, ganti data, klik Perbarui | Data berubah, status 200 (PATCH) |
| 7 | Hapus artikel | Klik Hapus lalu OK | Artikel hilang dari daftar, status 200 (DELETE) |
| 8 | Artikel tidak ada | Buka `api/artikel.php?id=999` | Pesan "Artikel tidak ditemukan", status 404 |
| 9 | Tanpa token CSRF | Kirim POST dari Console tanpa header `X-CSRF-Token` | Status 403 |
| 10 | Cek database | Buka tabel `artikel` di phpMyAdmin | Isi tabel sesuai hasil operasi |

### Menguji 403 dari Console

Saat sudah login dan berada di halaman Demo API, buka **DevTools → Console**. Chrome menolak paste secara bawaan, sehingga ketik dulu `allow pasting` lalu tekan Enter. Setelah itu jalankan:

```javascript
fetch('/lab10_php_oop/api/artikel.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: '{"judul":"x","isi":"y"}'
}).then(r => r.status).then(console.log)
```

Hasil yang muncul adalah `403` karena request tidak membawa token CSRF.

## 12. Dokumentasi Tampilan Program

Seluruh gambar berada pada folder `screenshots/praktikum12/`.

### 12.1 GET: Mengambil Data

**GET semua artikel (JSON)**

![alt text](<Screenshot Praktikum 12/01 GET semua artikel JSON.png>)

**GET satu artikel (`?id=1`)**

![alt text](<Screenshot Praktikum 12/02 GET satu artikel id 1.png>)

### 12.2 Pengujian Tanpa Login (401)

**Halaman Demo API sebelum login**

![alt text](<Screenshot Praktikum 12/03 Halaman Demo API sebelum login.png>)

**Simpan tanpa login menampilkan pesan 401**

![alt text](<Screenshot Praktikum 12/04 Simpan tanpa login pesan 401.png>)

**Status 401 pada Console**

![alt text](<Screenshot Praktikum 12/05 Status 401 di Console.png>)

**Status 401 pada Network**

![alt text](<Screenshot Praktikum 12/06 Status 401 di Network.png>)

**Login berhasil**

![alt text](<Screenshot Praktikum 12/07 Login berhasil dashboard.png>)

### 12.3 Kondisi Database Sebelum Pengujian

![alt text](<Screenshot Praktikum 12/08 phpMyAdmin tabel artikel sebelum.png>)

### 12.4 Validasi Server (400)

![alt text](<Screenshot Praktikum 12/09 Validasi 400 form kosong.png>)

### 12.5 POST: Menambah Artikel

**POST berhasil dengan status 201**

![alt text](<Screenshot Praktikum 12/10 POST berhasil status 201 di Network.png>)

**Payload JSON yang dikirim**

![alt text](<Screenshot Praktikum 12/11 Payload JSON request POST.png>)

**Header General: POST dan 201 Created**

![alt text](<Screenshot Praktikum 12/12 Header General POST 201 Created.png>)

**Request Header `Content-Type: application/json`**

![alt text](<Screenshot Praktikum 12/13 Request Header Content-Type application json.png>)

**Request Header `X-CSRF-Token`**

![alt text](<Screenshot Praktikum 12/14 Request Header X-CSRF-Token.png>)

### 12.6 PATCH: Mengubah Artikel

**Form dalam mode Ubah**

![alt text](<Screenshot Praktikum 12/15 Form mode Ubah Artikel.png>)

**Pesan berhasil diperbarui**

![alt text](<Screenshot Praktikum 12/16 PATCH pesan berhasil diperbarui.png>)

**Request PATCH pada Network**

![alt text](<Screenshot Praktikum 12/17 PATCH di Network kolom Method.png>)

### 12.7 DELETE: Menghapus Artikel

**Dialog konfirmasi**

![alt text](<Screenshot Praktikum 12/18 Dialog konfirmasi Hapus.png>)

**Request DELETE pada Network**

![alt text](<Screenshot Praktikum 12/19 DELETE berhasil di Network.png>)

### 12.8 Pengujian Error 404 dan 403

**404: artikel tidak ditemukan**

![alt text](<Screenshot Praktikum 12/20 Error 404 id 999.png>)

**403 pada Console**

![alt text](<Screenshot Praktikum 12/21 Error 403 di Console.png>)

**403 pada Network**

![alt text](<Screenshot Praktikum 12/22 Error 403 di Network.png>)

### 12.9 Kondisi Database Setelah Pengujian

**Setelah operasi hapus**

![alt text](<Screenshot Praktikum 12/23 phpMyAdmin setelah hapus.png>)

**Setelah menambah artikel**

![alt text](<Screenshot Praktikum 12/24 phpMyAdmin setelah tambah artikel.png>)

## 13. Kendala dan Catatan

- Halaman Demo API membutuhkan login. Tanpa login, daftar artikel tetap dapat dibaca, tetapi penyimpanan data ditolak dengan status 401.
- Endpoint memakai **cookie session**, sehingga belum sepenuhnya *stateless* seperti REST murni. Prinsip resource, HTTP method, dan status HTTP tetap diterapkan.
- ID dikirim melalui *query string* (`?id=5`), bukan melalui path (`/artikel/5`), agar implementasi tetap sederhana.
- Form pada halaman demo tidak memiliki input tag, sehingga artikel yang dibuat dari halaman tersebut tidak memiliki tag. Tag tetap dapat dikirim langsung ke API melalui body JSON.
- Pada Praktikum 12 ini, beberapa data uji ditambahkan dan dihapus, sehingga isi tabel `artikel` pada screenshot dapat berbeda dari data awal.

## 14. Kesimpulan

Praktikum 12 menunjukkan bahwa aplikasi web dinamis dapat dipisahkan menjadi dua bagian yang saling berkomunikasi: **backend** berupa REST API yang mengeluarkan JSON, dan **frontend** berupa JavaScript yang memanggilnya melalui Fetch API. Pemilihan HTTP method yang tepat membuat maksud setiap request mudah dipahami, sedangkan kode status HTTP membantu frontend merespons dengan benar saat terjadi kesalahan.

Validasi di server, pemeriksaan login, dan token CSRF terbukti diperlukan karena validasi di browser tidak dapat dijadikan satu-satunya pengaman. Dengan begitu, aplikasi artikel pada Praktikum 12 tidak hanya dapat memperbarui tampilan tanpa reload, tetapi juga tetap aman dan konsisten.

## 15. Informasi Proyek

| Keterangan | Detail |
|---|---|
| Nama Proyek | Integrasi API dan Web Dinamis |
| Praktikum | Pertemuan 12 |
| Bahasa Pemrograman | PHP dan JavaScript |
| Database | MySQL / MariaDB (`latihan_oop`) |
| Web Server | Apache |
| Framework | Tidak menggunakan framework eksternal |
| Editor | Visual Studio Code |
| Lingkungan Pengembangan | XAMPP |

## 16. Landasan Teori

### 16.1 Application Programming Interface (API)

Application Programming Interface (API) merupakan mekanisme yang memungkinkan dua aplikasi atau sistem saling berkomunikasi. API menyediakan aturan dan format tertentu agar suatu aplikasi dapat meminta atau mengirimkan data kepada aplikasi lain.

Pada proyek ini, API digunakan sebagai penghubung antara halaman web dengan server PHP untuk mengelola data artikel.

### 16.2 REST API

REST API merupakan pendekatan pengembangan API yang menggunakan prinsip Representational State Transfer. REST API memanfaatkan HTTP method untuk menjalankan operasi terhadap suatu resource.

Pada Praktikum 12, resource yang digunakan adalah artikel. Setiap operasi memiliki HTTP method sesuai dengan kebutuhan, seperti GET untuk mengambil data dan POST untuk menambahkan data.

### 16.3 JSON

JavaScript Object Notation (JSON) merupakan format pertukaran data yang menggunakan struktur pasangan key dan value. Format ini digunakan untuk mengirimkan data antara browser dan server.

Dalam PHP, fungsi `json_encode()` digunakan untuk mengubah data menjadi JSON, sedangkan `json_decode()` digunakan untuk membaca data JSON.

### 16.4 Fetch API

Fetch API merupakan fitur JavaScript yang digunakan untuk mengirimkan request HTTP dan menerima respons dari server. Fetch API memungkinkan halaman web berkomunikasi dengan backend tanpa harus memuat ulang seluruh halaman.

Pada proyek ini, Fetch API digunakan untuk mengambil, menambahkan, mengubah, dan menghapus artikel.

## 17. Alur Komunikasi Sistem

Proses komunikasi pada aplikasi dimulai ketika pengguna membuka halaman Demo API. JavaScript kemudian mengirimkan request kepada endpoint `api/artikel.php`.

Server PHP menerima request tersebut, memeriksa method yang digunakan, melakukan validasi, dan mengakses database apabila diperlukan. Setelah proses selesai, server mengirimkan respons dalam format JSON.

JavaScript menerima respons tersebut dan memperbarui tampilan halaman sesuai hasil yang diberikan oleh server.

## 18. Perbedaan HTTP Method

| Method | Kegunaan |
|---|---|
| GET | Mengambil data artikel |
| POST | Menambahkan artikel baru |
| PUT | Mengganti seluruh data artikel |
| PATCH | Mengubah sebagian data artikel |
| DELETE | Menghapus artikel |

Penggunaan HTTP method yang sesuai membantu membedakan tujuan setiap request sehingga pengelolaan data menjadi lebih terstruktur.

## 19. Evaluasi Hasil Praktikum

Berdasarkan skenario pengujian yang telah dilakukan, endpoint REST API dapat digunakan untuk mengambil dan mengelola data artikel. Operasi penambahan, perubahan, dan penghapusan data dilakukan melalui Fetch API tanpa memuat ulang halaman.

Pengujian juga mencakup validasi data, pemeriksaan autentikasi, token CSRF, serta penanganan berbagai kode status HTTP. Hasil pengujian tersebut menunjukkan bahwa setiap request dapat ditangani berdasarkan aturan yang telah diterapkan pada server.

## 20. Pengembangan Selanjutnya

Aplikasi ini masih dapat dikembangkan dengan menambahkan beberapa fitur, seperti:

1. Pencarian artikel berdasarkan judul atau kategori.
2. Fitur pagination untuk membagi daftar artikel menjadi beberapa halaman.
3. Dokumentasi API yang lebih terstruktur.
4. Pengelolaan tag artikel melalui antarmuka.
5. Pengujian otomatis untuk setiap endpoint API.

Pengembangan tersebut dapat meningkatkan kemudahan penggunaan dan pemeliharaan aplikasi pada tahap berikutnya.