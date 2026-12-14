# PRAKTIKUM 10, 11, 12

## Praktikum 10 — PHP OOP DAN FRAMEWORK MODULAR

## Identitas Mahasiswa

- **Nama:** Febryvia Deya Nur Havidtar Murti Aqsa
- **NIM:** 312510194
- **Kelas:** I251B
- **Mata Kuliah:** Pemrograman Web
- **Praktikum:** Pertemuan 10
- **Materi:** PHP OOP dan Framework Modular

---

## 1. Deskripsi Proyek

Proyek ini merupakan hasil pengerjaan Praktikum 10 Pemrograman Web yang membahas penerapan konsep Object-Oriented Programming (OOP) menggunakan bahasa pemrograman PHP.

Praktikum ini berfokus pada pemahaman konsep pemrograman berbasis objek, pembuatan class dan object, penggunaan property dan method, constructor, serta pengaturan visibility dalam sebuah class.

Selain mempelajari konsep dasar OOP, praktikum ini juga membahas pembuatan class library yang dapat digunakan kembali dalam beberapa halaman program. Class yang digunakan dalam praktikum ini meliputi class Form untuk membangun elemen formulir secara dinamis dan class Database untuk mengelola koneksi serta operasi database.

Pada tahap selanjutnya, konsep tersebut dikembangkan menjadi aplikasi modular sederhana. Aplikasi disusun menggunakan pemisahan direktori class, module, dan template. Proses navigasi halaman dikelola melalui routing dengan menggunakan satu file utama sebagai gerbang aplikasi.

Melalui proyek ini, setiap latihan disusun untuk menunjukkan penerapan konsep PHP OOP secara bertahap, mulai dari pembuatan objek sederhana hingga integrasi form, database, dan struktur aplikasi modular.

## 2. Tujuan Praktikum

Tujuan dari pelaksanaan Praktikum 10 adalah:

1. Memahami konsep dasar Object-Oriented Programming (OOP) pada PHP.
2. Memahami hubungan antara class dan object.
3. Mengetahui penggunaan property dan method dalam sebuah class.
4. Memahami fungsi constructor dalam proses pembuatan object.
5. Menerapkan visibility public, private, dan protected.
6. Membuat class dan object menggunakan operator `new`.
7. Membuat class library yang dapat digunakan kembali.
8. Mengembangkan class Form untuk menghasilkan elemen formulir.
9. Menggunakan berbagai jenis input seperti text, password, textarea, select, radio, dan checkbox.
10. Memahami proses pengiriman data menggunakan metode POST.
11. Membuat koneksi database menggunakan MySQLi.
12. Mengelola data melalui operasi database.
13. Mengintegrasikan class Form dengan class Database.
14. Memahami konsep modularisasi pada aplikasi PHP.
15. Menerapkan routing menggunakan front controller.
16. Memisahkan tampilan aplikasi menggunakan template.
17. Memahami penggunaan file `.htaccess` untuk URL rewrite.
18. Menerapkan konsep OOP dalam pengembangan aplikasi web yang lebih terstruktur.

## 3. Teknologi dan Perangkat yang Digunakan

Beberapa teknologi dan perangkat lunak yang digunakan dalam pengerjaan proyek ini adalah:

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman untuk membangun aplikasi web |
| MySQL | Sistem manajemen database |
| MariaDB | Alternatif sistem database MySQL |
| HTML | Membuat struktur halaman web |
| CSS | Mengatur tampilan dan desain halaman |
| Apache | Web server untuk menjalankan aplikasi PHP |
| XAMPP | Paket server lokal untuk pengembangan web |
| phpMyAdmin | Mengelola database melalui antarmuka web |
| Visual Studio Code | Editor kode program |
| Google Chrome | Browser untuk menguji aplikasi |

## 4. Konsep Dasar Object-Oriented Programming (OOP)

Object-Oriented Programming merupakan pendekatan pemrograman yang menyusun program berdasarkan objek. Setiap objek memiliki data dan perilaku yang didefinisikan melalui class.

Dalam PHP, class digunakan sebagai cetak biru untuk membuat object. Class dapat memiliki property sebagai tempat menyimpan data dan method sebagai fungsi yang menjalankan suatu tindakan.

### 4.1 Class

Class merupakan struktur dasar yang digunakan untuk mendefinisikan property dan method suatu objek.

Contohnya adalah class `Mobil` yang memiliki informasi seperti merk, warna, dan harga.

### 4.2 Object

Object merupakan hasil pembuatan atau instance dari sebuah class.

Object dibuat menggunakan operator `new`.

Contoh:

```php
$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
```

### 4.3 Property

Property merupakan variabel yang berada di dalam class dan digunakan untuk menyimpan informasi atau karakteristik suatu objek.

Contohnya:

```php
private $warna;
private $merk;
private $harga;
```

### 4.4 Method

Method merupakan fungsi yang berada di dalam class dan digunakan untuk menjalankan tindakan tertentu.

Contohnya:

```php
public function tampilkanInfo()
{
    // Menampilkan informasi mobil
}
```

### 4.5 Constructor

Constructor merupakan method khusus yang dijalankan secara otomatis ketika object dibuat.

Dalam PHP, constructor ditulis menggunakan `__construct()`.

Constructor digunakan untuk memberikan nilai awal pada property suatu objek.

### 4.6 Visibility

Visibility digunakan untuk mengatur tingkat akses terhadap property dan method dalam sebuah class.

Jenis visibility yang digunakan dalam PHP meliputi:

- **Public:** Dapat diakses dari luar maupun dari dalam class.
- **Private:** Hanya dapat diakses dari dalam class yang mendefinisikannya.
- **Protected:** Dapat diakses dari class itu sendiri dan class turunannya.

Penggunaan visibility membantu menjaga pengelolaan data agar lebih teratur.

## 5. Struktur Folder Proyek

Proyek ini disusun menggunakan pemisahan file berdasarkan fungsi dan kebutuhan masing-masing bagian.

```text
lab10_php_oop/
│
├── .htaccess
├── index.php
├── config.php
├── database.sql
│
├── mobil.php
├── latihan1_mahasiswa.php
├── form_input.php
├── latihan2_form.php
├── test_koneksi.php
├── latihan3_database.php
├── form_user.php
├── pengayaan_A_produk.php
│
├── class/
│   ├── Form.php
│   └── Database.php
│
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
└── assets/
    └── css/
        └── style.css
```

### Penjelasan Struktur Folder

**1. `.htaccess`**

File yang digunakan untuk mengatur URL rewrite pada Apache. Dengan konfigurasi yang sesuai, alamat halaman dapat diarahkan melalui file utama aplikasi.

**2. `index.php`**

File utama yang berfungsi sebagai front controller. File ini menjadi gerbang masuk aplikasi dan mengatur halaman yang akan ditampilkan berdasarkan route yang diterima.

**3. `config.php`**

File konfigurasi yang digunakan untuk menyimpan pengaturan koneksi database, seperti host, username, password, dan nama database apabila digunakan oleh class Database.

**4. `database.sql`**

File SQL yang digunakan sebagai sumber perintah atau struktur database untuk kebutuhan proyek.

**5. `class/`**

Direktori yang menyimpan class library agar dapat digunakan kembali oleh halaman aplikasi.

- `Form.php`: Mengelola pembuatan elemen formulir.
- `Database.php`: Mengelola koneksi dan operasi database.

**6. `module/`**

Direktori yang digunakan untuk mengelompokkan halaman berdasarkan fitur atau modul aplikasi.

Pada proyek ini terdapat modul artikel yang terdiri dari halaman daftar, tambah, dan ubah.

**7. `template/`**

Direktori yang berisi bagian tampilan yang digunakan bersama oleh halaman aplikasi.

- `header.php`: Bagian atas halaman.
- `sidebar.php`: Menu navigasi.
- `footer.php`: Bagian bawah halaman.

**8. `assets/`**

Direktori yang digunakan untuk menyimpan file pendukung tampilan aplikasi, seperti CSS.

## 6. Daftar Praktik dan Latihan

### 6.1 Praktik Class dan Object Mobil

Latihan ini membahas pembuatan class `Mobil` menggunakan PHP.

Class Mobil memiliki beberapa property, yaitu warna, merk, dan harga. Property tersebut digunakan untuk menyimpan informasi kendaraan.

Selain property, class Mobil juga memiliki beberapa method, seperti:

- `__construct()`: Memberikan nilai awal pada object.
- `gantiWarna()`: Mengubah warna kendaraan.
- `tampilkanInfo()`: Menampilkan informasi kendaraan.

Dalam latihan ini dibuat dua object menggunakan class yang sama, yaitu mobil pertama dan mobil kedua.

Setelah object dibuat, dilakukan perubahan warna pada salah satu object untuk mengetahui bahwa setiap object memiliki data masing-masing.

**Konsep yang dipelajari:**

- Pembuatan class.
- Pembuatan object.
- Property dan method.
- Constructor.
- Visibility private dan public.
- Penggunaan `$this`.

### 6.2 Latihan Class dan Object Mahasiswa

Latihan ini membahas pembuatan class `Mahasiswa` dengan beberapa property yang digunakan untuk menyimpan identitas mahasiswa.

Property yang digunakan meliputi:

- NIM.
- Nama.
- Program studi.

Class Mahasiswa dilengkapi dengan constructor untuk mengisi data awal serta method untuk menampilkan dan mengubah program studi.

Selanjutnya dibuat beberapa object mahasiswa dengan data yang berbeda.

**Konsep yang dipelajari:**

- Membuat class Mahasiswa.
- Membuat beberapa object dari satu class.
- Mengisi property melalui constructor.
- Menampilkan data object.
- Mengubah nilai property menggunakan method.
- Memahami bahwa setiap object memiliki data yang independen.

### 6.3 Praktik Class Form

Latihan ini membahas pembuatan class Form yang digunakan untuk menghasilkan elemen formulir HTML melalui kode PHP.

Dengan menggunakan class Form, elemen formulir dapat dibuat secara lebih terstruktur tanpa harus menuliskan seluruh kode HTML secara berulang.

Class Form digunakan untuk menambahkan field dan menampilkan formulir berdasarkan data yang telah ditentukan.

**Konsep yang dipelajari:**

- Membuat class library.
- Membuat object dari class Form.
- Menggunakan constructor.
- Menambahkan field formulir.
- Menampilkan formulir menggunakan method.

### 6.4 Latihan Pengembangan Form

Latihan ini merupakan pengembangan dari penggunaan class Form.

Pada bagian ini, formulir dikembangkan dengan berbagai jenis input yang dapat digunakan untuk menerima data dari pengguna.

Jenis elemen formulir yang dipelajari meliputi:

1. Text untuk memasukkan teks.
2. Password untuk memasukkan kata sandi.
3. Textarea untuk memasukkan teks yang lebih panjang.
4. Select untuk memilih salah satu pilihan.
5. Radio untuk memilih satu pilihan dari beberapa opsi.
6. Checkbox untuk memilih satu atau beberapa opsi.

Formulir juga dapat menggunakan atribut tambahan seperti `required` dan nilai default.

Data yang dimasukkan dapat dikirim menggunakan metode POST untuk diproses oleh halaman penerima.

**Konsep yang dipelajari:**

- Form HTML.
- Elemen input.
- Atribut formulir.
- Metode POST.
- Pengolahan data dari `$_POST`.
- Validasi input.
- Penggunaan class Form secara dinamis.

### 6.5 Praktik Class Database

Latihan ini membahas pembuatan class Database yang digunakan untuk mengelola koneksi aplikasi dengan database MySQL atau MariaDB.

Class Database membantu memisahkan proses koneksi dan operasi database dari halaman aplikasi.

Beberapa fungsi yang dipelajari meliputi:

- Membuat koneksi database.
- Menjalankan query.
- Mengambil data dari tabel.
- Menambahkan data.
- Menghapus data.
- Menutup koneksi database.

Koneksi database dilakukan menggunakan ekstensi MySQLi.

**Konsep yang dipelajari:**

- Class Database.
- Constructor untuk koneksi.
- Object database.
- MySQLi.
- Query SQL.
- Operasi SELECT.
- Operasi INSERT.
- Operasi DELETE.

### 6.6 Praktik Pengujian Koneksi Database

Pada latihan ini dilakukan pengujian untuk memastikan aplikasi PHP dapat terhubung dengan database.

Pengujian dilakukan dengan memanggil class Database dan mencoba membuat koneksi ke database yang telah dikonfigurasi.

Apabila koneksi berhasil, aplikasi dapat menampilkan informasi bahwa koneksi berhasil dilakukan.

Sebaliknya, apabila koneksi gagal, perlu dilakukan pemeriksaan terhadap konfigurasi database maupun layanan MySQL.

### 6.7 Latihan Pengolahan Data Pengguna

Latihan ini membahas penggunaan class Database untuk mengelola data pengguna.

Data pengguna yang digunakan dalam contoh meliputi nama dan email.

Proses pengolahan data melibatkan beberapa tahap, yaitu:

1. Mengambil data pengguna dari database.
2. Menampilkan data pengguna.
3. Memasukkan data baru melalui formulir.
4. Memproses data yang dikirim menggunakan POST.
5. Menyimpan data ke database.
6. Menghapus data pengguna.

Latihan ini menggabungkan penggunaan class Form dan Database untuk menunjukkan bagaimana formulir dapat digunakan sebagai media input data sebelum disimpan ke database.

### 6.8 Praktik Integrasi Form dan Database

Bagian ini membahas penggabungan class Form dan class Database dalam satu alur program.

Class Form digunakan untuk membuat formulir, sedangkan class Database digunakan untuk menghubungkan aplikasi dengan database dan menjalankan operasi penyimpanan.

Data yang dimasukkan melalui formulir diproses terlebih dahulu, kemudian diteruskan ke database apabila memenuhi ketentuan yang ditetapkan.

Pemisahan tugas tersebut membuat struktur program lebih mudah dipahami dan dikembangkan.

### 6.9 Pengayaan Class Produk

Latihan pengayaan ini membahas pembuatan class `Produk` dengan property yang digunakan untuk menyimpan informasi produk.

Property yang digunakan meliputi:

- Kode produk.
- Nama produk.
- Harga produk.
- Stok produk.

Class Produk dikembangkan menggunakan constructor dan beberapa method, seperti:

- `ubahHarga()`: Mengubah harga produk.
- `tambahStok()`: Menambahkan jumlah stok.
- `tampilkanInfo()`: Menampilkan informasi produk.

Latihan ini digunakan untuk memperdalam pemahaman mengenai penggunaan class, object, property, method, dan visibility.

### 6.10 Praktik Aplikasi Modular

Pada tahap ini, konsep OOP dikembangkan menjadi struktur aplikasi modular sederhana.

Aplikasi menggunakan beberapa direktori yang memiliki tanggung jawab berbeda, yaitu class, module, dan template.

File `index.php` berfungsi sebagai gerbang utama aplikasi. Permintaan halaman diproses oleh router untuk menentukan modul yang akan ditampilkan.

Sementara itu, template digunakan untuk menyusun tampilan yang dapat digunakan kembali pada beberapa halaman.

Pada proyek ini, modul artikel memiliki beberapa halaman:

- `index.php`: Halaman daftar artikel.
- `tambah.php`: Halaman penambahan artikel.
- `ubah.php`: Halaman perubahan artikel.

**Konsep yang dipelajari:**

- Modularisasi aplikasi.
- Front controller.
- Routing.
- Pemisahan file.
- Template.
- Penggunaan `include` dan `require`.
- Penggunaan `require_once`.

## 7. Konsep Routing dan Front Controller

Routing merupakan proses menentukan halaman yang akan ditampilkan berdasarkan alamat atau path yang diterima aplikasi.

Pada proyek ini, file `index.php` digunakan sebagai front controller yang mengatur seluruh permintaan halaman modular.

Proses routing dilakukan dengan membaca nilai `PATH_INFO`, kemudian memisahkan path menjadi beberapa bagian.

Bagian tersebut digunakan untuk menentukan nama modul dan halaman yang diminta.

Contoh route:

```text
/artikel/index
/artikel/tambah
/artikel/ubah
```

Setelah route diketahui, aplikasi mencocokkannya dengan daftar route yang telah ditentukan.

Apabila route tersedia, file modul yang sesuai akan dipanggil.

Apabila route tidak ditemukan, aplikasi menampilkan halaman 404.

Penggunaan routing membantu mengatur navigasi aplikasi agar lebih terstruktur.

## 8. Penggunaan Template

Template digunakan untuk memisahkan bagian tampilan yang digunakan secara berulang.

Pada proyek ini terdapat tiga bagian utama template.

### 8.1 Header

Header merupakan bagian atas halaman yang berisi judul aplikasi.

Bagian ini digunakan bersama oleh halaman-halaman dalam aplikasi modular.

### 8.2 Sidebar

Sidebar merupakan bagian navigasi yang berisi tautan menuju halaman aplikasi.

Pada bagian ini, pengguna dapat berpindah ke halaman yang tersedia sesuai dengan route yang telah dibuat.

### 8.3 Footer

Footer merupakan bagian bawah halaman yang berisi informasi praktikum.

Penggunaan template membuat tampilan antarhalaman memiliki susunan yang konsisten dan mengurangi penulisan kode HTML yang berulang.

## 9. Konfigurasi URL Rewrite

File `.htaccess` digunakan untuk mengatur URL rewrite pada Apache.

Tujuannya adalah mengarahkan permintaan halaman menuju file utama aplikasi tanpa harus menuliskan nama file modul secara langsung.

Contoh konfigurasi:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /lab10_php_oop/

    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d

    RewriteRule ^(.*)$ index.php/$1 [QSA,L]
</IfModule>
```

Konfigurasi tersebut digunakan apabila modul `mod_rewrite` telah aktif dan konfigurasi Apache mengizinkan penggunaan `.htaccess`.

Pengaturan `RewriteBase` harus disesuaikan dengan nama folder proyek yang digunakan.

## 10. Cara Instalasi dan Menjalankan Proyek

Berikut langkah-langkah untuk menjalankan proyek PHP OOP menggunakan XAMPP.

### Langkah 1 — Persiapan Perangkat

Pastikan perangkat telah memiliki:

- XAMPP.
- Visual Studio Code.
- Browser.
- PHP.
- MySQL atau MariaDB.

### Langkah 2 — Menempatkan Folder Proyek

Salin folder `lab10_php_oop` ke dalam direktori `htdocs`.

Contoh lokasi:

```text
C:\xampp\htdocs\lab10_php_oop
```

### Langkah 3 — Menjalankan XAMPP

Buka XAMPP Control Panel.

Jalankan layanan:

- Apache.
- MySQL.

Pastikan kedua layanan berjalan dengan baik.

### Langkah 4 — Mengatur Database

Buka phpMyAdmin melalui alamat:

```text
http://localhost/phpmyadmin
```

Siapkan database sesuai dengan konfigurasi proyek.

Jika menggunakan file `database.sql`, lakukan import melalui menu Import di phpMyAdmin.

### Langkah 5 — Memeriksa Konfigurasi

Buka file `config.php`.

Periksa pengaturan berikut:

- Host database.
- Username database.
- Password database.
- Nama database.

Sesuaikan nilainya dengan konfigurasi MySQL atau MariaDB pada komputer yang digunakan.

### Langkah 6 — Menjalankan Aplikasi

Buka browser dan masukkan alamat:

```text
http://localhost/lab10_php_oop/
```

Untuk membuka halaman modular artikel melalui `PATH_INFO`, gunakan:

```text
http://localhost/lab10_php_oop/index.php/artikel/index
```

Jika URL rewrite telah aktif, halaman juga dapat diakses melalui route:

```text
http://localhost/lab10_php_oop/artikel/index
```

Alamat tersebut mengasumsikan folder proyek berada langsung di dalam `htdocs`.

## 11. Pengujian Program

Pengujian dilakukan untuk memastikan setiap latihan dan halaman dapat dijalankan sesuai fungsinya.

Berikut beberapa alamat halaman yang dapat digunakan untuk pengujian.

### 11.1 Pengujian Class dan Object

```text
http://localhost/lab10_php_oop/mobil.php
```

```text
http://localhost/lab10_php_oop/latihan1_mahasiswa.php
```

### 11.2 Pengujian Form

```text
http://localhost/lab10_php_oop/form_input.php
```

```text
http://localhost/lab10_php_oop/latihan2_form.php
```

### 11.3 Pengujian Database

```text
http://localhost/lab10_php_oop/test_koneksi.php
```

```text
http://localhost/lab10_php_oop/latihan3_database.php
```

```text
http://localhost/lab10_php_oop/form_user.php
```

### 11.4 Pengujian Class Produk

```text
http://localhost/lab10_php_oop/pengayaan_A_produk.php
```

### 11.5 Pengujian Aplikasi Modular

```text
http://localhost/lab10_php_oop/index.php/artikel/index
```

```text
http://localhost/lab10_php_oop/index.php/artikel/tambah
```

```text
http://localhost/lab10_php_oop/index.php/artikel/ubah
```

Pengujian dilakukan dengan memperhatikan apakah halaman dapat dibuka, data dapat diproses, dan navigasi dapat berjalan sesuai dengan route yang telah ditentukan.

## 12. Dokumentasi Tampilan Program praktikum 11

Dokumentasi berikut berisi hasil implementasi dari setiap latihan yang telah dikerjakan pada Praktikum 10. Screenshot digunakan sebagai bukti bahwa program telah dibuat dan dijalankan melalui browser.

### 12.1 Tampilan Praktik Class dan Object Mobil

Pada bagian ini ditampilkan hasil program class Mobil yang memperlihatkan informasi objek kendaraan, seperti warna, merk, dan harga.

![alt text](<lab10_php_oop/screenshots/tampilan mobil.png>)

### 12.2 Tampilan Latihan Class Mahasiswa

Screenshot ini menunjukkan hasil pembuatan object mahasiswa beserta informasi identitas yang dimiliki setiap object.

![alt text](<lab10_php_oop/screenshots/tampilan data.png>)

### 12.3 Tampilan Praktik Form Input

Bagian ini menampilkan formulir yang dibuat menggunakan class Form untuk menerima masukan dari pengguna.

![alt text](<lab10_php_oop/screenshots/tampilan form input.png>)

![alt text](<lab10_php_oop/screenshots/tampilan isi form input.png>)

![alt text](<lab10_php_oop/screenshots/tampilan hasil form input.png>)

### 12.4 Tampilan Form Dinamis

Screenshot ini memperlihatkan penggunaan berbagai elemen formulir, seperti text, password, textarea, select, radio button, dan checkbox.

![alt text](<lab10_php_oop/screenshots/tampilan form 2.png>)

![alt text](<lab10_php_oop/screenshots/tampilan isi 2.png>)

![alt text](<lab10_php_oop/screenshots/tampilan hasil 2.png>)

### 12.5 Tampilan Pengujian Koneksi Database

Pada bagian ini ditampilkan hasil pengujian koneksi antara aplikasi PHP dengan database MySQL atau MariaDB.

![alt text](lab10_php_oop/screenshots/koneksi.png)

### 12.6 Tampilan Pengolahan Data Pengguna

Screenshot ini menunjukkan halaman pengolahan data pengguna yang menggunakan formulir dan database.

![alt text](<lab10_php_oop/screenshots/tampilan hasil class database.png>)

![alt text](<lab10_php_oop/screenshots/tampilan isi database.png>)

![alt text](<lab10_php_oop/screenshots/tampilan hasil class database.png>)

### 12.7 Tampilan Pengayaan Class Produk

Bagian ini menampilkan hasil penerapan class Produk beserta informasi produk dan method yang digunakan untuk mengelola data produk.

![alt text](<lab10_php_oop/screenshots/tampilan pengayaan.png>)

### 12.8 Tampilan Daftar Artikel

![alt text](<lab10_php_oop/screenshots/routing artikel index.png>)

![alt text](<lab10_php_oop/screenshots/artikel tambah form.png>)

![alt text](<lab10_php_oop/screenshots/kategori ubah.png>)

![alt text](<lab10_php_oop/screenshots/artikel validasi error.png>)

![alt text](<lab10_php_oop/screenshots/kategori index.png>)

![alt text](<lab10_php_oop/screenshots/user tambah.png>)

![alt text](<lab10_php_oop/screenshots/user validasi email.png>)

![alt text](<lab10_php_oop/screenshots/routing 404.png>)

### 12.9 Tampilan PHP Myadmin

![alt text](<lab10_php_oop/screenshots/tampilan database.png>)

![alt text](<lab10_php_oop/screenshots/tampilan Myphp (1).png>)

![alt text](<lab10_php_oop/screenshots/tampilan Myphp (2).png>)

![alt text](<lab10_php_oop/screenshots/tampilan Myphp (3).png>)

![alt text](<lab10_php_oop/screenshots/tampilan Myphp (4).png>)

### 12.10 Keterangan Dokumentasi

Seluruh screenshot disimpan dalam folder `screenshots` agar dokumentasi proyek tersusun secara teratur. Nama file dibuat berdasarkan urutan latihan sehingga setiap gambar lebih mudah ditemukan dan disesuaikan dengan penjelasan pada README.

---


## 13. Manfaat Penerapan OOP dan Modularisasi

Penerapan OOP dan modularisasi memberikan beberapa manfaat dalam pengembangan aplikasi web.

1. **Kode lebih terorganisasi.** Program dibagi berdasarkan class dan fungsi masing-masing.
2. **Penggunaan ulang kode.** Class library dapat digunakan oleh beberapa halaman tanpa harus membuat ulang fungsi yang sama.
3. **Pemeliharaan lebih mudah.** Perubahan pada bagian tertentu dapat dilakukan tanpa harus mengubah seluruh aplikasi.
4. **Pengelolaan data lebih terstruktur.** Property dan method membantu mengatur data serta perilaku object.
5. **Pemisahan tanggung jawab.** Class, module, dan template memiliki fungsi masing-masing.
6. **Navigasi lebih teratur.** Routing membantu menentukan halaman yang akan ditampilkan.
7. **Pengembangan lebih fleksibel.** Struktur modular dapat dikembangkan dengan menambahkan modul dan fitur baru.

## 14. Kesimpulan

Berdasarkan pelaksanaan Praktikum 10, dapat dipahami bahwa Object-Oriented Programming merupakan salah satu pendekatan pemrograman yang membantu menyusun kode menjadi lebih terstruktur melalui penggunaan class dan object.

Melalui latihan yang telah dilakukan, konsep property, method, constructor, visibility, serta pembuatan object dapat diterapkan menggunakan bahasa pemrograman PHP.

Praktikum ini juga memberikan pemahaman mengenai pembuatan class library, khususnya class Form dan Database. Kedua class tersebut dapat digunakan untuk membantu proses pembuatan formulir serta pengelolaan koneksi dan operasi database.

Pada tahap pengembangan aplikasi modular, pemisahan direktori class, module, dan template membantu membuat susunan proyek menjadi lebih terorganisasi. Penggunaan front controller dan routing juga memberikan pemahaman mengenai cara mengatur permintaan halaman dalam sebuah aplikasi web.

Secara keseluruhan, Praktikum 10 memberikan dasar pemahaman mengenai penerapan konsep OOP, penggunaan database, pembuatan formulir dinamis, dan modularisasi aplikasi PHP yang dapat digunakan sebagai bekal untuk mengembangkan aplikasi web dengan struktur yang lebih baik.

---

## 15. Informasi Proyek

| Keterangan | Detail |
|---|---|
| Nama Proyek | PHP OOP dan Framework Modular |
| Praktikum | Pertemuan 10 |
| Bahasa Pemrograman | PHP |
| Database | MySQL / MariaDB |
| Web Server | Apache |
| Framework | Tidak menggunakan framework eksternal |
| Editor | Visual Studio Code |
| Lingkungan Pengembangan | XAMPP |
| Browser | Google Chrome |

---

**Dibuat untuk memenuhi tugas Praktikum 10 Mata Kuliah Pemrograman Web.**

## 13. Pertanyaan Pemahaman dan Jawaban

### 1. Jelaskan perbedaan class dan object dengan contoh.

**Jawaban:**

Class dan object merupakan dua konsep dasar dalam Object-Oriented Programming (OOP) yang memiliki hubungan erat, tetapi mempunyai pengertian yang berbeda. Class merupakan cetak biru atau rancangan yang digunakan untuk mendefinisikan karakteristik dan perilaku suatu objek. Di dalam class terdapat property untuk menyimpan data serta method untuk menjalankan tindakan tertentu.

Sementara itu, object merupakan hasil implementasi atau instance yang dibuat berdasarkan class. Setiap object dapat memiliki nilai property yang berbeda meskipun berasal dari class yang sama.

Sebagai contoh, terdapat class `Mobil` yang memiliki property berupa merk, warna, dan harga. Dari class tersebut dapat dibuat dua object, yaitu mobil pertama dengan merk Toyota berwarna hitam dan mobil kedua dengan merk Honda berwarna putih. Keduanya menggunakan rancangan class yang sama, tetapi memiliki informasi yang berbeda.

Dengan demikian, class berfungsi sebagai rancangan, sedangkan object merupakan bentuk nyata dari rancangan tersebut yang digunakan dalam program.

### 2. Apa fungsi constructor dan kapan `__construct()` dijalankan?

**Jawaban:**

Constructor merupakan method khusus di dalam class PHP yang digunakan untuk melakukan proses inisialisasi atau memberikan nilai awal kepada property ketika sebuah object dibuat. Constructor umumnya digunakan agar object dapat langsung memiliki data yang diperlukan sejak pertama kali dibuat.

Dalam PHP, constructor ditulis menggunakan nama method `__construct()`. Method ini akan dijalankan secara otomatis ketika program membuat object baru menggunakan operator `new`. Oleh karena itu, constructor tidak perlu dipanggil secara manual seperti method biasa.

Sebagai contoh, pada class `Mobil`, constructor dapat digunakan untuk mengisi nilai awal berupa merk, warna, dan harga kendaraan. Ketika object Mobil dibuat, nilai tersebut langsung diteruskan ke constructor sehingga object memiliki informasi sesuai dengan data yang diberikan.

Penggunaan constructor membuat proses pembuatan object menjadi lebih praktis, terstruktur, dan mengurangi kebutuhan untuk mengisi property satu per satu setelah object dibuat.

### 3. Jelaskan perbedaan public, private, dan protected.

**Jawaban:**

Public, private, dan protected merupakan tiga jenis visibility atau tingkat akses yang digunakan untuk mengatur hak akses terhadap property dan method di dalam sebuah class PHP.

Perbedaannya terletak pada bagian program yang diperbolehkan mengakses suatu property atau method.

1. **Public** merupakan tingkat akses yang paling terbuka. Property atau method dengan visibility public dapat diakses dari dalam class maupun dari luar class melalui object.
2. **Private** merupakan tingkat akses yang lebih terbatas. Property atau method dengan visibility private hanya dapat diakses dari dalam class tempat property atau method tersebut didefinisikan.
3. **Protected** merupakan tingkat akses yang dapat digunakan di dalam class itu sendiri maupun class turunannya melalui konsep inheritance. Namun, akses langsung dari luar class tidak diperbolehkan.

Sebagai contoh, property harga pada class Produk dapat dibuat private agar nilainya tidak diubah secara langsung dari luar class. Perubahan harga dapat dilakukan melalui method public yang telah disediakan.

Penggunaan visibility bertujuan untuk menjaga keamanan dan konsistensi data serta mengatur bagaimana bagian lain dari program berinteraksi dengan suatu class.

### 4. Apa fungsi `$this` di dalam method class?

**Jawaban:**

`$this` merupakan variabel khusus dalam PHP yang digunakan untuk merujuk pada object yang sedang menjalankan suatu method. Dengan menggunakan `$this`, sebuah method dapat mengakses property maupun method lain yang dimiliki oleh object tersebut.

Penggunaan `$this` biasanya diperlukan ketika sebuah class memiliki property dan method yang saling berhubungan. Contohnya, pada class Mobil terdapat property `$merk` dan `$warna`. Untuk mengakses atau mengubah nilai kedua property tersebut dari dalam method, dapat digunakan `$this->merk` dan `$this->warna`.

Contoh penggunaannya adalah ketika method `gantiWarna()` dipanggil, program dapat mengubah warna kendaraan melalui `$this->warna`.

Dengan demikian, `$this` membantu program mengenali bahwa data atau method yang digunakan merupakan bagian dari object yang sedang diproses, bukan variabel biasa yang berada di luar class.

### 5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?

**Jawaban:**

Class library tidak langsung menghasilkan halaman ketika file class dibuka karena fungsi utamanya adalah menyediakan kumpulan definisi class, property, dan method yang dapat digunakan oleh bagian lain dari aplikasi. File class pada dasarnya berisi rancangan serta fungsi yang belum tentu dijalankan secara otomatis.

Sebagai contoh, file `Form.php` berisi class Form yang digunakan untuk membuat elemen formulir HTML. Ketika file tersebut hanya dibuka atau dimuat menggunakan `require_once`, PHP akan membaca definisi class, tetapi belum tentu menghasilkan tampilan formulir.

Agar formulir dapat ditampilkan, program perlu membuat object dari class Form, menambahkan field yang diperlukan, kemudian memanggil method yang bertugas menghasilkan kode HTML.

Hal tersebut juga berlaku pada class Database. File `Database.php` menyediakan fungsi untuk mengelola koneksi dan operasi database, tetapi penggunaannya bergantung pada proses pemanggilan class dan method dari halaman aplikasi.

Pemisahan antara definisi class dan proses penggunaannya membuat kode lebih mudah digunakan kembali, dipelihara, serta dikembangkan tanpa harus menuliskan fungsi yang sama berulang kali.

### 6. Jelaskan alur penggunaan class Form dari membuat object hingga menghasilkan form.

**Jawaban:**

Class Form digunakan untuk membantu proses pembuatan elemen formulir HTML melalui kode PHP. Alur penggunaannya dimulai dengan memuat file class menggunakan `require_once`, kemudian membuat object dari class Form.

Setelah object dibuat, program dapat menambahkan elemen formulir sesuai kebutuhan melalui method yang telah disediakan. Elemen tersebut dapat berupa input teks, password, textarea, select, radio button, maupun checkbox.

Setiap field yang ditambahkan akan disimpan atau diproses oleh object Form berdasarkan implementasi class yang digunakan. Setelah seluruh elemen formulir ditentukan, program memanggil method untuk menampilkan hasil formulir dalam bentuk kode HTML.

Secara umum, alurnya dapat dijelaskan sebagai berikut:

1. Memuat file `Form.php` menggunakan `require_once`.
2. Membuat object dari class Form menggunakan operator `new`.
3. Menentukan field atau elemen formulir yang dibutuhkan.
4. Menambahkan atribut seperti nama field, jenis input, dan nilai awal apabila diperlukan.
5. Memanggil method untuk menghasilkan atau menampilkan formulir.
6. Browser menampilkan formulir HTML yang dihasilkan oleh PHP.

Dengan alur tersebut, pembuatan formulir menjadi lebih terstruktur karena setiap elemen dapat dikelola melalui class Form. Selain itu, penggunaan class library dapat mengurangi penulisan kode HTML yang berulang pada beberapa halaman.

### 7. Apa tanggung jawab class Database?

**Jawaban:**

Class Database bertanggung jawab untuk mengelola kebutuhan komunikasi antara aplikasi PHP dengan database. Class ini menjadi bagian yang menangani proses koneksi serta operasi terhadap data yang tersimpan di dalam database.

Dalam proyek ini, class Database menggunakan MySQLi untuk menghubungkan aplikasi dengan MySQL atau MariaDB. Informasi koneksi seperti host, username, password, dan nama database digunakan untuk membangun hubungan antara aplikasi dengan server database.

Selain mengelola koneksi, class Database juga menyediakan method untuk menjalankan operasi terhadap data. Operasi tersebut dapat meliputi mengambil data menggunakan perintah SELECT, menambahkan data menggunakan INSERT, serta menghapus data menggunakan DELETE.

Dengan adanya class Database, halaman aplikasi tidak perlu menuliskan proses koneksi database secara berulang. Halaman cukup menggunakan object Database dan memanggil method yang sesuai dengan kebutuhan.

Pemisahan tanggung jawab tersebut membuat kode program lebih terorganisasi, memudahkan pemeliharaan, serta membantu penggunaan kembali fungsi database pada berbagai bagian aplikasi.

### 8. Mengapa konfigurasi koneksi dipisahkan dari class Database?

**Jawaban:**

Konfigurasi koneksi dipisahkan dari class Database agar pengaturan aplikasi dan proses pengelolaan database memiliki tanggung jawab yang berbeda. Konfigurasi biasanya berisi informasi yang dibutuhkan untuk melakukan koneksi, seperti alamat host, username, password, dan nama database. Sementara itu, class Database bertanggung jawab menjalankan proses koneksi serta operasi terhadap data.

Pemisahan ini memberikan beberapa keuntungan. Pertama, perubahan informasi koneksi dapat dilakukan melalui satu bagian konfigurasi tanpa harus mengubah banyak bagian kode program. Kedua, penggunaan konfigurasi yang terpisah membuat class Database lebih fleksibel karena dapat digunakan kembali dengan pengaturan yang berbeda.

Selain itu, pemisahan konfigurasi membantu menjaga keteraturan struktur proyek dan mengurangi penulisan informasi koneksi secara berulang.

Dari sisi keamanan, informasi sensitif seperti password database juga lebih mudah dikelola apabila tidak dicampurkan secara langsung ke dalam logika pengolahan data. File konfigurasi tetap harus dilindungi agar tidak dapat diakses secara langsung oleh pihak yang tidak berwenang.

### 9. Apa perbedaan module dan template?

**Jawaban:**

Module dan template merupakan dua bagian aplikasi yang memiliki fungsi berbeda, tetapi saling mendukung dalam proses penyusunan halaman web.

Module merupakan bagian aplikasi yang berisi fitur atau proses tertentu sesuai dengan kebutuhan sistem. Module biasanya menangani isi halaman dan fungsi yang berkaitan dengan fitur tersebut. Sebagai contoh, pada proyek ini terdapat module artikel yang terdiri dari halaman daftar artikel, tambah artikel, dan ubah artikel.

Sementara itu, template merupakan bagian yang digunakan untuk menyusun tampilan umum aplikasi agar memiliki struktur yang konsisten. Template dapat berisi bagian header, sidebar, dan footer yang digunakan bersama oleh beberapa halaman.

Dengan demikian, module lebih berfokus pada isi dan fungsi suatu fitur, sedangkan template lebih berfokus pada susunan tampilan yang digunakan secara berulang.

Pemisahan keduanya membuat aplikasi lebih mudah dikembangkan karena perubahan pada tampilan umum tidak harus dilakukan satu per satu pada setiap module.

### 10. Apa fungsi index.php sebagai front controller?

**Jawaban:**

File `index.php` berfungsi sebagai front controller, yaitu titik masuk utama yang menerima dan mengatur permintaan halaman dari pengguna. Dalam struktur aplikasi modular, permintaan halaman tidak langsung diarahkan ke setiap file module, tetapi terlebih dahulu diproses melalui file utama tersebut.

Pada proyek ini, `index.php` membaca informasi path dari permintaan pengguna melalui variabel `$_SERVER["PATH_INFO"]`. Path tersebut kemudian dipisahkan menjadi bagian modul dan halaman menggunakan fungsi PHP seperti `explode()` dan `array_filter()`.

Setelah itu, program membentuk route key dan mencocokkannya dengan daftar route yang telah ditentukan. Jika route ditemukan, file module yang sesuai akan dipanggil menggunakan `require`. Jika route tidak ditemukan, aplikasi memberikan respons halaman 404.

Sebelum dan sesudah module diproses, file template header dan footer juga dimuat agar halaman memiliki susunan tampilan yang konsisten.

Penggunaan front controller membantu mengatur alur aplikasi melalui satu pintu masuk, menyederhanakan pengelolaan routing, serta membuat struktur proyek lebih terorganisasi.

### 11. Bagaimana .htaccess meneruskan URL ke index.php?

**Jawaban:**

File `.htaccess` digunakan untuk mengatur konfigurasi tertentu pada web server Apache, salah satunya adalah URL rewriting. Melalui konfigurasi tersebut, alamat URL yang dimasukkan pengguna dapat diarahkan ke file utama aplikasi tanpa harus menuliskan lokasi file module secara langsung.

Pada aplikasi modular, `.htaccess` dapat menggunakan fitur `mod_rewrite` untuk mengubah permintaan URL menjadi permintaan yang diarahkan ke `index.php`.

Sebagai contoh, ketika pengguna membuka alamat:

`http://localhost/lab10_php_oop/artikel/index`

Apache dapat meneruskan permintaan tersebut ke `index.php` dengan informasi path yang sesuai. Selanjutnya, `index.php` membaca path tersebut dan menentukan module yang harus ditampilkan.

Aturan seperti `RewriteCond %{REQUEST_FILENAME} !-f` dan `RewriteCond %{REQUEST_FILENAME} !-d` digunakan untuk memastikan bahwa permintaan yang bukan file atau direktori fisik dapat diproses oleh aturan rewrite.

Dengan demikian, `.htaccess` membantu menyederhanakan alamat URL dan mendukung mekanisme routing pada aplikasi modular. Penggunaannya memerlukan konfigurasi Apache yang sesuai, termasuk mengaktifkan `mod_rewrite` dan mengizinkan penggunaan `.htaccess`.

### 12. Mengapa router perlu whitelist route?

**Jawaban:**

Router perlu menggunakan whitelist route agar aplikasi hanya mengizinkan halaman atau module yang telah ditentukan untuk diakses. Whitelist merupakan daftar alamat atau route yang dianggap valid dan diperbolehkan oleh aplikasi.

Pada proyek ini, daftar route disimpan dalam sebuah array yang menghubungkan nama route dengan lokasi file module yang sesuai. Ketika pengguna meminta suatu halaman, router akan memeriksa apakah route tersebut tersedia dalam daftar.

Jika route ditemukan, aplikasi akan memuat file yang telah ditentukan. Sebaliknya, jika route tidak ditemukan, aplikasi menampilkan respons 404.

Penggunaan whitelist route penting untuk keamanan karena aplikasi tidak boleh sembarangan memuat file berdasarkan input URL pengguna. Tanpa pembatasan, input yang dimanipulasi berpotensi digunakan untuk mencoba mengakses file di luar direktori aplikasi atau memuat file yang tidak seharusnya dijalankan.

Oleh karena itu, whitelist route membantu membatasi akses halaman, mengurangi risiko penyalahgunaan input URL, dan menjaga agar proses routing berjalan sesuai dengan struktur aplikasi.

### 13. Apa risiko SQL Injection dan bagaimana prepared statement membantu menguranginya?

**Jawaban:**

SQL Injection merupakan salah satu bentuk serangan terhadap aplikasi yang menggunakan database. Serangan ini terjadi ketika input dari pengguna dimasukkan ke dalam perintah SQL tanpa pengamanan yang memadai sehingga input tersebut dapat memengaruhi struktur atau tujuan query.

Sebagai contoh, apabila aplikasi menggabungkan input pengguna secara langsung ke dalam perintah SQL, seseorang dapat memasukkan karakter atau perintah tertentu yang menyebabkan query berjalan tidak sesuai dengan tujuan awal.

Risiko SQL Injection dapat berupa akses data tanpa izin, perubahan data, penghapusan data, hingga penyalahgunaan informasi yang tersimpan di dalam database.

Salah satu cara untuk mengurangi risiko tersebut adalah menggunakan prepared statement. Prepared statement memisahkan struktur perintah SQL dari nilai input yang diberikan oleh pengguna. Query disiapkan terlebih dahulu, kemudian nilai input dimasukkan melalui parameter yang telah ditentukan.

Dengan pendekatan tersebut, input pengguna diperlakukan sebagai nilai data, bukan sebagai bagian dari perintah SQL yang dapat mengubah struktur query.

Dalam PHP MySQLi, prepared statement dapat digunakan melalui method seperti `prepare()`, `bind_param()`, dan `execute()`.

Meskipun demikian, prepared statement tetap perlu didukung oleh validasi input, pengaturan hak akses database, serta pengelolaan error yang tepat agar keamanan aplikasi lebih terjaga.

### 14. Jelaskan alur request browser hingga konten modul ditampilkan.

**Jawaban:**

Proses penampilan konten modul dimulai ketika pengguna memasukkan alamat URL atau mengklik tautan navigasi pada browser. Permintaan tersebut kemudian dikirimkan ke web server Apache yang bertugas menerima dan memproses permintaan dari browser.

Pada aplikasi modular yang menggunakan URL rewrite, Apache terlebih dahulu memeriksa aturan pada file `.htaccess`. Jika permintaan memenuhi kondisi rewrite, permintaan akan diteruskan ke file utama `index.php`.

Setelah `index.php` dijalankan, PHP membaca informasi path permintaan melalui `$_SERVER["PATH_INFO"]`. Informasi tersebut kemudian diolah untuk menentukan nama module dan halaman yang diminta pengguna.

Selanjutnya, router membentuk route key dan mencocokkannya dengan daftar whitelist route yang tersedia. Jika route sesuai, aplikasi memuat template header, kemudian menjalankan file module yang dituju. Setelah konten module selesai diproses, template footer dimuat untuk melengkapi struktur halaman.

PHP kemudian menghasilkan dokumen HTML dari gabungan template dan konten module. Hasil tersebut dikirimkan kembali oleh web server kepada browser untuk ditampilkan sebagai halaman web.

Secara berurutan, alur permintaan dapat dijelaskan sebagai berikut:

1. Pengguna membuka URL atau mengklik menu navigasi pada browser.
2. Browser mengirimkan HTTP request ke web server Apache.
3. Apache memeriksa aturan URL rewrite pada `.htaccess`, jika digunakan.
4. Permintaan diteruskan ke file `index.php`.
5. PHP membaca dan mengolah informasi path menggunakan `PATH_INFO`.
6. Router menentukan module dan halaman yang diminta.
7. Router memeriksa route melalui daftar whitelist.
8. Aplikasi memuat template header.
9. File module yang sesuai dijalankan dan menghasilkan konten halaman.
10. Aplikasi memuat template footer.
11. PHP menghasilkan dokumen HTML dan mengirimkan respons kepada browser.
12. Browser menerima serta menampilkan halaman web kepada pengguna.

Melalui alur tersebut, setiap permintaan halaman dapat dikelola secara terpusat oleh front controller. Pendekatan ini membuat proses navigasi dan pengelolaan halaman menjadi lebih terstruktur serta memudahkan pengembangan aplikasi modular.

.

.

.

.

# PRAKTIKUM 11 — AUTENTIKASI DAN MANAJEMEN SESI PHP

## Identitas Mahasiswa

- **Nama:** Febryvia Deya Nur Havidtar Murti Aqsa
- **NIM:** 312510194
- **Kelas:** I251B
- **Mata Kuliah:** Pemrograman Web
- **Praktikum:** Pertemuan 11
- **Materi:** Autentikasi dan Manajemen Sesi PHP

---

## 1. Deskripsi

Praktikum 11 merupakan kelanjutan dari Praktikum 10 yang membahas PHP OOP dan Framework Modular. Pada praktikum ini tidak dibuat aplikasi baru, melainkan fitur autentikasi dan manajemen sesi ditambahkan ke dalam project yang sudah ada. Kerangka dari Praktikum 10 tetap dipertahankan, yaitu class `Form` dan `Database`, front controller `index.php`, routing berbasis whitelist, direktori `module`, serta template header, sidebar, dan footer. Dengan demikian, seluruh halaman CRUD artikel dan kategori dari praktikum sebelumnya tetap berjalan seperti semula.

Fitur yang ditambahkan meliputi registrasi pengguna, login, logout, pengelolaan session, dan pembatasan akses berdasarkan status login maupun role. Pada proses registrasi, data yang dikirim pengguna divalidasi di sisi server, sedangkan password tidak disimpan dalam bentuk teks biasa melainkan diubah menjadi hash menggunakan `password_hash()`. Pada proses login, password yang dimasukkan diperiksa dengan `password_verify()`. Jika cocok, server membuat session yang berisi identitas pengguna dan meregenerasi ID session untuk mencegah session fixation. Saat logout, data session dan cookie session dihapus, kemudian session dihentikan.

Untuk mengatur hak akses, ditambahkan class `Auth` yang memusatkan pemeriksaan status login dan role. Class ini dipanggil oleh router sebelum halaman ditampilkan, sehingga pembatasan akses benar-benar dilakukan di sisi server dan tidak hanya dengan menyembunyikan menu. Route seperti dashboard, profil, serta tambah, ubah, dan hapus data hanya dapat dibuka setelah login, sedangkan route pengelolaan pengguna dan `admin/kelola` hanya dapat dibuka oleh role `admin`. Pengguna yang belum login dialihkan ke halaman login, sementara pengguna dengan role `user` yang mencoba membuka halaman admin menerima respons 403.

Selain itu, class `Database` diperluas dengan method `findUserByEmail()` dan `registerUser()` yang memakai prepared statement, dan tabel `users` ditambah kolom `password_hash` serta `role`. Role pada registrasi publik selalu ditetapkan sebagai `user`, sedangkan role `admin` hanya dapat diatur melalui database. Template sidebar juga disesuaikan agar menu yang tampil berbeda untuk pengunjung, pengguna yang sudah login, dan admin. Melalui praktikum ini, project yang semula hanya berfokus pada pengelolaan data berkembang menjadi aplikasi modular yang memiliki sistem autentikasi dan otorisasi dasar.

## 2. Fitur

- Registrasi pengguna dengan validasi server-side dan password di-hash (`password_hash()`).
- Login dengan `password_verify()` dan `session_regenerate_id(true)`.
- Logout yang menghapus data session, cookie session, lalu menghentikan session.
- Class `Auth` untuk `check()`, `user()`, `requireLogin()`, dan `requireRole()`.
- Route terproteksi di router: dashboard, profil, serta tambah/ubah/hapus artikel dan kategori.
- Route khusus role `admin`: pengelolaan pengguna dan `admin/kelola` (selain admin mendapat 403).
- Menu sidebar menyesuaikan status login dan role.
- Role pada registrasi publik selalu `user`; tidak ada pilihan `admin`.

## 3. Struktur Direktori

```text
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php                     [DIUBAH] session_start, muat Auth, route baru
├── class/
│   ├── Auth.php                  [BARU]
│   ├── Database.php              [DIUBAH] + findUserByEmail(), registerUser()
│   ├── Form.php
│   └── Helper.php
├── module/
│   ├── artikel/ kategori/ user/  [DARI PRAKTIKUM 10]
│   ├── auth/                     [BARU] register.php, login.php, logout.php
│   ├── dashboard/index.php       [BARU]
│   ├── profil/index.php          [BARU]
│   └── admin/kelola.php          [BARU]
├── template/
│   ├── header.php
│   ├── sidebar.php               [DIUBAH] menu sesuai status login dan role
│   └── footer.php
├── database/
│   ├── latihan_oop.sql           [DIUBAH] tabel users + password_hash, role
│   └── praktikum11_migrasi.sql   [BARU] migrasi tabel users yang sudah berisi data
├── assets/css/style.css
└── screenshots/
```

## 4. Konfigurasi dan Cara Menjalankan

1. Letakkan folder `lab10_php_oop` di `htdocs` (XAMPP), lalu aktifkan **Apache** dan **MySQL**.
2. Sesuaikan koneksi database pada `config.php` (host, username, password, db_name).
3. Siapkan database di phpMyAdmin:
   - Instalasi baru: impor `database/latihan_oop.sql`.
   - Tabel `users` Praktikum 10 sudah berisi data: jalankan `database/praktikum11_migrasi.sql`.
4. Pastikan `RewriteBase` pada `.htaccess` sesuai nama folder (`/lab10_php_oop/`) dan `mod_rewrite` aktif.
5. Buka `http://localhost/lab10_php_oop/auth/register` untuk membuat akun, lalu login di `http://localhost/lab10_php_oop/auth/login`.

## 5. Skema Tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary key |
| nama | VARCHAR(100) | Nama lengkap |
| email | VARCHAR(120), UNIQUE | Dipakai untuk login |
| alamat | VARCHAR(255), NULL | Dari Praktikum 9 dan 10 |
| password_hash | VARCHAR(255) | Hasil `password_hash()`, bukan password asli |
| role | VARCHAR(20), default `user` | `user` atau `admin` |

Migrasi untuk tabel yang sudah berisi data dilakukan bertahap: kolom `password_hash` ditambahkan sebagai nullable, baris lama diisi hash (bukan password teks biasa), lalu kolom diubah menjadi `NOT NULL`.

## 6. Daftar Route

| Route | Akses | Keterangan |
|---|---|---|
| `artikel/index`, `kategori/index` | Publik | Daftar data |
| `auth/register`, `auth/login` | Publik | Registrasi dan login |
| `auth/logout` | Publik | Menghapus session |
| `dashboard/index`, `profil/index` | Login | Halaman pengguna |
| `artikel/tambah`, `artikel/ubah`, `artikel/hapus` | Login | CRUD artikel |
| `kategori/tambah`, `kategori/ubah`, `kategori/hapus` | Login | CRUD kategori |
| `user/index`, `user/tambah`, `user/ubah`, `user/hapus` | Admin | Kelola pengguna |
| `admin/kelola` | Admin | Ringkasan akun per role |
| Route lain | — | 404 |

Pengguna yang belum login dialihkan ke `auth/login`. Pengguna dengan role `user` yang membuka route admin mendapat respons 403.

## 7. Aspek Keamanan

- Password disimpan sebagai hash; session tidak menyimpan password maupun hash.
- Seluruh query memakai prepared statement.
- `session_start()` dipanggil paling awal di `index.php`; session ID diregenerasi setelah login.
- Pemeriksaan akses dilakukan di sisi server (router dan class `Auth`), bukan hanya dengan menyembunyikan menu.
- Pesan gagal login dibuat umum agar tidak membocorkan email yang terdaftar.
- Output ditampilkan dengan `htmlspecialchars()` (`Helper::e()`); form POST dilindungi token CSRF.
- Router memakai whitelist; path file tidak dibentuk langsung dari input URL.

## 8. Akun Uji

Tidak ada password yang ditulis di repository. Buat akun uji melalui halaman `auth/register`. Untuk menjadikannya admin, jalankan di phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'email_akun_uji@example.com';
```

Akun contoh dari Praktikum 10 memakai hash dari string acak sehingga tidak dapat dipakai login.

## 9. Skenario Pengujian

| No | Skenario | Hasil yang diharapkan | Hasil |
|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | Sesuai |
| 2 | Data kosong atau email tidak valid | Validasi server menolak | Sesuai |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak | Sesuai |
| 4 | Email sudah digunakan | Pesan email sudah terdaftar | Sesuai |
| 5 | Registrasi valid | Data tersimpan, password berupa hash | Sesuai |
| 6 | Login dengan password salah | Ditolak dengan pesan umum | Sesuai |
| 7 | Login benar | Session dibuat, dashboard terbuka | Sesuai |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login | Sesuai |
| 9 | Refresh dashboard | Status login tetap aktif | Sesuai |
| 10 | Logout lalu akses dashboard | Session berakhir, akses ditolak | Sesuai |
| 11 | Akses route tidak terdaftar | Tampil 404 | Sesuai |
| 12 | Role `user` membuka route admin | Ditolak dengan 403 | Sesuai |

## 10. Screenshot

PHPmyadmin

<img width="333" height="125" alt="Tabel" src="https://github.com/user-attachments/assets/6d37355e-5e3f-4547-8e45-ae47ee27f3c1" />

<img width="959" height="503" alt="phpmyadmin 1" src="https://github.com/user-attachments/assets/31bc9184-a8ef-45c6-a5d0-ec1689332534" />

<img width="959" height="501" alt="phpmyadmin 2" src="https://github.com/user-attachments/assets/032a3cb2-cbdc-4917-b3da-6ce920ce48a2" />

Artikel

<img width="959" height="440" alt="login" src="https://github.com/user-attachments/assets/a3628140-bccf-414d-9f50-842166d8ec36" />

<img width="959" height="443" alt="login salah" src="https://github.com/user-attachments/assets/abf16313-061e-4453-a538-e0fcaebc7237" />

<img width="959" height="440" alt="masuk registrasi" src="https://github.com/user-attachments/assets/a91e20cc-23ec-462a-99c4-a33c75449df1" />

<img width="948" height="442" alt="berhasil registrasi" src="https://github.com/user-attachments/assets/a2ca50b7-a92c-4bc9-8a95-ee6879796b95" />

<img width="958" height="441" alt="dashboard" src="https://github.com/user-attachments/assets/1a644a0c-71d9-4633-be89-09ae38d66bcb" />

<img width="959" height="440" alt="daftar artikel" src="https://github.com/user-attachments/assets/a7c90309-1098-44be-ba93-468c99940e4a" />

<img width="942" height="438" alt="ubah artikel" src="https://github.com/user-attachments/assets/5e0e0ea5-f4c6-4855-b245-60a01db57cda" />

<img width="959" height="438" alt="berhasil artikel" src="https://github.com/user-attachments/assets/a60c2741-d8fa-4d89-97fc-f1a350acace7" />

<img width="959" height="443" alt="daftar kategori" src="https://github.com/user-attachments/assets/d44f30fb-e2a1-4283-921d-8f6faf54b413" />

<img width="959" height="440" alt="tambah kategori" src="https://github.com/user-attachments/assets/707e7476-c0ec-4101-bb0a-1a17bd9e7898" />

<img width="958" height="440" alt="berhasil kategori" src="https://github.com/user-attachments/assets/5bd6a2f3-d557-473a-b9e4-4ea3392db255" />

<img width="951" height="443" alt="password kurang" src="https://github.com/user-attachments/assets/b38c9c0c-ec73-47ee-8774-7cd6d4602900" />

<img width="2200" height="1400" alt="routing 404" src="https://github.com/user-attachments/assets/52b64eba-04d4-46c8-afea-d4d68178dd73" />

## 11. Kendala dan Solusi

1. **Kolom `password_hash` tidak boleh kosong pada data lama.** Tabel `users` Praktikum 10 sudah berisi data sehingga `ALTER TABLE ... NOT NULL` langsung gagal. Solusi: tambahkan kolom sebagai nullable, isi hash untuk baris lama, lalu ubah menjadi `NOT NULL`.
2. **Redirect logout memakai alamat tetap yang salah.** Alamat `/Lab10Web/auth/login` pada contoh modul tidak sesuai nama folder `lab10_php_oop`. Solusi: memakai `Helper::url()` agar alamat mengikuti lokasi aplikasi.
3. **Route profil menghasilkan 404.** Route terdaftar sebagai `profil/index`, sedangkan folder modul bernama `profile`. Solusi: nama folder disamakan dengan route, dan `admin/kelola` didaftarkan ke whitelist.
4. **Tampilan form login dan registrasi berantakan.** Form HTML polos tidak mengikuti gaya aplikasi. Solusi: form dibuat dengan class `Form` Praktikum 10 sehingga tampilannya konsisten dengan modul lain.

## Pertanyaan Pemahaman praktikum 11

**1. Apa perbedaan autentikasi dan otorisasi?**

Autentikasi adalah proses memastikan bahwa pengguna benar-benar orang yang ia klaim, misalnya dengan mencocokkan email dan password yang dimasukkan dengan data di database. Otorisasi berlangsung setelah identitas terbukti, yaitu menentukan apa saja yang boleh diakses atau dilakukan pengguna tersebut. Sebagai contoh, pengguna yang berhasil login (autentikasi) belum tentu boleh membuka halaman pengelolaan pengguna, karena halaman itu hanya diizinkan untuk role admin (otorisasi). Singkatnya, autentikasi menjawab pertanyaan "siapa kamu", sedangkan otorisasi menjawab "apa yang boleh kamu lakukan".

**2. Mengapa password tidak boleh disimpan sebagai teks biasa?**

Jika password disimpan apa adanya, siapa pun yang mendapatkan akses ke database, baik melalui kebocoran data, celah keamanan, maupun penyalahgunaan oleh pihak internal, dapat langsung membaca dan memakai password tersebut. Risikonya semakin besar karena banyak orang memakai password yang sama di berbagai layanan, sehingga kebocoran di satu aplikasi dapat membahayakan akun di tempat lain. Dengan menyimpan hash, yang tersimpan hanyalah representasi satu arah dari password, sehingga data yang bocor tidak dapat dikembalikan menjadi password aslinya dengan mudah.

**3. Apa perbedaan `password_hash()` dan `password_verify()`?**

`password_hash()` dipakai saat registrasi untuk mengubah password menjadi hash yang aman. Fungsi ini secara otomatis menambahkan salt acak, sehingga dua pengguna dengan password yang sama tetap menghasilkan hash yang berbeda. `password_verify()` dipakai saat login untuk memeriksa apakah password yang diketik pengguna cocok dengan hash yang tersimpan di database. Hash tidak dapat dibalik, sehingga pemeriksaan tidak dilakukan dengan membandingkan teks, melainkan dengan fungsi verifikasi ini.

**4. Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?**

`session_start()` memulai atau melanjutkan session, yaitu membuat ID session baru atau membaca ID yang dikirim browser melalui cookie, lalu memuat data session milik pengguna tersebut ke dalam `$_SESSION`. Fungsi ini harus dipanggil sebelum ada output karena PHP mengirim cookie session melalui header HTTP, dan header hanya dapat dikirim sebelum isi halaman. Jika sudah ada output, sekecil apa pun termasuk spasi atau baris kosong, PHP akan menampilkan galat "headers already sent". Karena itu, pada project ini `session_start()` diletakkan di baris paling awal `index.php`.

**5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?**

Fungsi ini mengganti ID session lama dengan yang baru begitu pengguna berhasil login. Tujuannya mencegah serangan session fixation, yaitu ketika penyerang memaksakan atau mengetahui ID session sebelum korban login, lalu memakai ID yang sama setelah korban terautentikasi. Dengan ID yang diganti, ID lama tidak lagi berlaku. Parameter `true` memastikan data session lama dihapus sehingga tidak tertinggal.

**6. Data apa yang layak disimpan ke session?**

Session sebaiknya hanya berisi data yang diperlukan untuk mengenali pengguna dan menentukan hak aksesnya, misalnya id, nama, email, dan role. Password maupun password hash tidak boleh disimpan ke session. Data yang sensitif atau mudah berubah, seperti data keuangan, juga lebih baik dibaca dari database saat dibutuhkan. Dengan cara ini, kalau session bocor, informasi yang terbuka tetap terbatas.

**7. Mengapa route dashboard harus diperiksa di sisi server?**

Semua yang berjalan di browser berada di bawah kendali pengguna dan dapat dimanipulasi, termasuk validasi JavaScript maupun tombol yang disembunyikan. Pengguna dapat langsung mengetik alamat dashboard di browser tanpa melewati halaman login. Hanya pemeriksaan di server, yaitu memeriksa session sebelum halaman diproses, yang dapat dipercaya. Pada project ini, pemeriksaan dilakukan di router melalui `Auth::requireLogin()` sehingga setiap permintaan ke route terproteksi selalu divalidasi.

**8. Apa perbedaan menyembunyikan menu dan membatasi akses route?**

Menyembunyikan menu hanya mengatur tampilan, yaitu pengguna tidak melihat tautan ke halaman tertentu, tetapi halaman itu tetap bisa dibuka jika alamatnya diketahui atau ditebak. Membatasi akses route adalah pemeriksaan sungguhan di server yang menolak permintaan dari pengguna yang tidak berhak, baik dengan mengalihkan ke login maupun mengembalikan 403. Karena itu, menyembunyikan menu hanya berfungsi sebagai kenyamanan tampilan, sedangkan perlindungan yang sebenarnya harus ada pada pembatasan route.

**9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?**

Jika pengguna dapat memilih role sendiri, siapa pun bisa mendaftar sebagai admin dan langsung mendapat hak akses penuh, sehingga seluruh sistem otorisasi menjadi tidak berarti. Bahkan jika pilihan role disembunyikan dari form, penyerang tetap dapat mengirim nilai role secara manual melalui permintaan POST. Karena itu, role ditetapkan oleh server: setiap registrasi publik otomatis menjadi `user`, dan perubahan menjadi `admin` hanya dilakukan oleh pihak yang berwenang, misalnya melalui database.

**10. Jelaskan alur login hingga dashboard ditampilkan.**

Pengguna membuka halaman login dan mengisi email serta password, lalu mengirimkannya dengan metode POST. Server memeriksa token CSRF, kemudian mencari akun berdasarkan email dengan prepared statement. Jika akun ditemukan, `password_verify()` mencocokkan password yang diketik dengan hash di database. Apabila cocok, server memanggil `session_regenerate_id(true)`, menyimpan id, nama, email, dan role ke `$_SESSION["user"]`, lalu mengalihkan pengguna ke route dashboard. Pada permintaan berikutnya, browser mengirim cookie session, router memeriksa `Auth::requireLogin()`, dan karena session ditemukan, halaman dashboard ditampilkan beserta data pengguna. Jika email atau password salah, server hanya menampilkan pesan umum bahwa kombinasi tersebut tidak sesuai, tanpa menyebutkan yang keliru.

.

.

.

.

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

<img width="959" height="501" alt="01 GET semua artikel JSON" src="https://github.com/user-attachments/assets/af380ac3-436c-43a7-8a8b-6a9ae660f146" />

**GET satu artikel (`?id=1`)**

<img width="959" height="470" alt="02 GET satu artikel id 1" src="https://github.com/user-attachments/assets/c8bac63f-1506-4dde-82b8-13c15f8bdbec" />

### 12.2 Pengujian Tanpa Login (401)

**Halaman Demo API sebelum login**

<img width="959" height="502" alt="03 Halaman Demo API sebelum login" src="https://github.com/user-attachments/assets/062be333-52d8-423e-a8e7-0bf50e65273b" />

**Simpan tanpa login menampilkan pesan 401**

<img width="959" height="503" alt="04 Simpan tanpa login pesan 401" src="https://github.com/user-attachments/assets/64257a77-9122-409d-98dd-cb327116595e" />

**Status 401 pada Console**

<img width="959" height="501" alt="05 Status 401 di Console" src="https://github.com/user-attachments/assets/6b6d6e2b-c2a4-4e3e-a28d-851cbeb9deb7" />

**Status 401 pada Network**

<img width="959" height="501" alt="06 Status 401 di Network" src="https://github.com/user-attachments/assets/daa51031-ef2d-46b2-a4fc-fda2ff35d22a" />

**Login berhasil**

<img width="959" height="502" alt="07 Login berhasil dashboard" src="https://github.com/user-attachments/assets/7b708462-a5d8-498a-ac05-ec5b8b7b86d3" />

### 12.3 Kondisi Database Sebelum Pengujian

<img width="959" height="473" alt="08 phpMyAdmin tabel artikel sebelum" src="https://github.com/user-attachments/assets/f160ce81-c7eb-4b98-a8fb-86e24c45452b" />

### 12.4 Validasi Server (400)

<img width="959" height="503" alt="09 Validasi 400 form kosong" src="https://github.com/user-attachments/assets/7845dedf-7e71-48cb-83d9-acdd33d6563e" />

### 12.5 POST: Menambah Artikel

**POST berhasil dengan status 201**

<img width="959" height="503" alt="10 POST berhasil status 201 di Network" src="https://github.com/user-attachments/assets/bebe0bf9-af1f-43ac-bc96-2cad2990c352" />

**Payload JSON yang dikirim**

<img width="959" height="440" alt="11 Payload JSON request POST" src="https://github.com/user-attachments/assets/eb6cd692-6272-4e84-930e-6cf1589bbd76" />

**Header General: POST dan 201 Created**

<img width="959" height="439" alt="12 Header General POST 201 Created" src="https://github.com/user-attachments/assets/79352ebd-3fc5-4a2e-9149-b83e9f6edfa5" />

**Request Header `Content-Type: application/json`**

<img width="959" height="438" alt="13 Request Header Content-Type application json" src="https://github.com/user-attachments/assets/73ccbb41-e545-4014-8e82-92ae39607a65" />

**Request Header `X-CSRF-Token`**

<img width="959" height="436" alt="14 Request Header X-CSRF-Token" src="https://github.com/user-attachments/assets/9457fd46-21b0-4144-a800-f1d1d6299c96" />

### 12.6 PATCH: Mengubah Artikel

**Form dalam mode Ubah**

<img width="959" height="440" alt="15 Form mode Ubah Artikel" src="https://github.com/user-attachments/assets/d76f6f98-5880-4a98-ae26-8c1be41c2308" />

**Pesan berhasil diperbarui**

<img width="959" height="503" alt="16 PATCH pesan berhasil diperbarui" src="https://github.com/user-attachments/assets/2f31d1b3-cdbf-4440-967a-6d37fecec05c" />

**Request PATCH pada Network**

<img width="959" height="438" alt="17 PATCH di Network kolom Method" src="https://github.com/user-attachments/assets/c5c5ad3c-2e81-4a84-aa4f-a8e784b4aacf" />

### 12.7 DELETE: Menghapus Artikel

**Dialog konfirmasi**

<img width="959" height="437" alt="18 Dialog konfirmasi Hapus" src="https://github.com/user-attachments/assets/0e703de8-4599-4638-98e1-45b812b14c28" />

**Request DELETE pada Network**

<img width="959" height="438" alt="19 DELETE berhasil di Network" src="https://github.com/user-attachments/assets/67a6b772-5e09-4c33-8c68-d9e13842e6a9" />

### 12.8 Pengujian Error 404 dan 403

**404: artikel tidak ditemukan**

<img width="959" height="473" alt="20 Error 404 id 999" src="https://github.com/user-attachments/assets/8be97d2c-2b08-41e9-a095-62b0512ee84f" />

**403 pada Console**

<img width="959" height="503" alt="21 Error 403 di Console" src="https://github.com/user-attachments/assets/a2157b91-d73e-4430-905d-5ed02be394f2" />

**403 pada Network**

<img width="959" height="501" alt="22 Error 403 di Network" src="https://github.com/user-attachments/assets/71c1b4df-da39-4bf4-933b-63ffd3dd963e" />

### 12.9 Kondisi Database Setelah Pengujian

**Setelah operasi hapus**

<img width="959" height="438" alt="23 phpMyAdmin setelah hapus" src="https://github.com/user-attachments/assets/3506c7f9-de12-4473-a664-380c4d86cfe4" />

**Setelah menambah artikel**

<img width="959" height="436" alt="24 phpMyAdmin setelah tambah artikel" src="https://github.com/user-attachments/assets/974d5b95-2a5b-4a9e-b54e-21485e27466a" />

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

## 16. Pertanyaan dan Jawaban Praktikum

**1. Apa perbedaan API dan REST API?**

API (Application Programming Interface) merupakan antarmuka yang memungkinkan perangkat lunak saling berkomunikasi. REST API adalah salah satu bentuk API yang menggunakan prinsip REST dan protokol HTTP untuk mengakses serta mengelola resource.

**2. Apa fungsi endpoint?**

Endpoint berfungsi sebagai alamat atau jalur yang digunakan client untuk mengakses resource pada server. Contohnya, `/api/artikel` digunakan untuk mengakses data artikel melalui API.

**3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.**

- GET digunakan untuk mengambil atau membaca data.
- POST digunakan untuk menambahkan data baru.
- PUT digunakan untuk memperbarui seluruh data pada suatu resource.
- PATCH digunakan untuk memperbarui sebagian data.
- DELETE digunakan untuk menghapus data.

**4. Mengapa API sering menggunakan JSON?**

JSON digunakan karena memiliki format teks yang sederhana, ringan, dan mudah diproses oleh berbagai bahasa pemrograman. JSON memudahkan pertukaran data antara client dan server.

**5. Apa perbedaan request body JSON dengan form-urlencoded?**

Request body JSON mengirimkan data dalam format JSON, sedangkan form-urlencoded mengirimkan data dalam format pasangan key-value yang dikodekan menggunakan URL encoding. Keduanya digunakan untuk mengirimkan data dari client ke server, tetapi memiliki format dan cara pengolahan yang berbeda.

**6. Mengapa response.ok perlu diperiksa sebelum memproses Fetch?**

`response.ok` perlu diperiksa untuk mengetahui apakah respons HTTP berhasil. Jika status respons tidak menunjukkan keberhasilan, program dapat menangani kesalahan terlebih dahulu sebelum memproses data lebih lanjut.

**7. Apa fungsi JSON.stringify() dan response.json()?**

`JSON.stringify()` berfungsi mengubah objek JavaScript menjadi string JSON agar dapat dikirimkan ke server. Sementara itu, `response.json()` digunakan untuk membaca dan mengubah respons JSON dari server menjadi objek JavaScript.

**8. Mengapa POST harus divalidasi di server?**

Validasi di server diperlukan untuk memastikan data yang dikirimkan sesuai dengan ketentuan aplikasi. Validasi ini penting karena validasi pada JavaScript dapat dilewati oleh pengguna, sehingga server tetap harus memeriksa data sebelum menyimpannya ke database.

**9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?**

Karena browser dapat mengirimkan cookie session secara otomatis ketika melakukan request ke server. CSRF dapat memanfaatkan kondisi tersebut untuk mengirimkan request tanpa sepengetahuan pengguna. Oleh karena itu, diperlukan perlindungan CSRF untuk memastikan request berasal dari sumber yang sah.

**10. Apa perbedaan status 401, 403, 404, dan 500?**

- **401 Unauthorized:** Pengguna belum terautentikasi atau belum login.
- **403 Forbidden:** Pengguna tidak memiliki izin untuk mengakses resource.
- **404 Not Found:** Resource atau alamat yang diminta tidak ditemukan.
- **500 Internal Server Error:** Terjadi kesalahan pada sisi server saat memproses request.

## 12. Referensi

- Modul Praktikum 10: PHP OOP dan Framework Modular
- PHP Manual — Sessions: https://www.php.net/manual/en/book.session.php
- PHP Manual — password_hash(): https://www.php.net/manual/en/function.password-hash.php
- PHP Manual — password_verify(): https://www.php.net/manual/en/function.password-verify.php
- PHP Manual — MySQLi Prepared Statements: https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php
