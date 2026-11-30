# PRAKTIKUM 10 — PHP OOP DAN FRAMEWORK MODULAR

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

## 12. Dokumentasi Tampilan Program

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