# LAPORAN PRAKTIKUM 10: PHP OOP DAN FRAMEWORK MODULAR

**Nama:** Khairi Ramadhan Yudhatama (312510099)  
**Kelas:** Pemrograman Web (I251A)  
**Dosen:** Agung Nugroho, S.Kom., M.Kom.

Repository: [AyamSerundeng/Lab10Web](https://github.com/AyamSerundeng/Lab10Web)

## Tujuan Project

Project ini merupakan hasil Praktikum 10 Pemrograman Web. Pengerjaannya dimulai dari class dan object PHP, kemudian dilanjutkan dengan class library `Form` dan `Database`, pengolahan data MySQL, serta aplikasi modular dengan routing. Pada tugas integrasi, konsep tersebut diterapkan pada aplikasi CRUD inventaris barang.

Tujuan praktikum:

1. Memahami class, object, property, method, constructor, dan visibility pada PHP.
2. Membuat beberapa object dari satu class dengan data yang saling independen.
3. Membuat class library `Form` untuk membangun form secara dinamis.
4. Mengelola koneksi dan operasi database melalui class `Database`.
5. Menggunakan prepared statement untuk operasi yang menerima nilai input.
6. Memisahkan class, modul halaman, template, dan konfigurasi aplikasi.
7. Menerapkan front controller, whitelist route, halaman 404, dan URL rewrite.
8. Mengintegrasikan OOP dan struktur modular ke dalam CRUD data barang.

## Kebutuhan Perangkat

| Perangkat | Kegunaan |
| --- | --- |
| XAMPP | Menyediakan Apache, PHP, dan MySQL/MariaDB |
| Web browser | Menjalankan dan menguji halaman aplikasi |
| Visual Studio Code | Menulis dan mengelola source code |
| phpMyAdmin | Membuat database, tabel, dan memeriksa data |
| Git | Mengelola dan mengunggah project ke repository |

Prasyarat yang digunakan adalah dasar PHP, HTML form, array, percabangan, perulangan, dan SQL. Apache perlu mengaktifkan `mod_rewrite` serta mengizinkan `.htaccess` agar URL modular dapat digunakan.

## Cara Menjalankan Aplikasi

Dokumentasi ini menggunakan path lokal `C:\xampp\htdocs\lab10_php_oop`. Jika repository disalin dengan nama folder lain, sesuaikan `RewriteBase`, `BASE_URL`, tautan template, dan URL browser pada bagian [penyesuaian nama folder](#penyesuaian-nama-folder).

### 1. Siapkan project dan service

1. Salin repository ke `C:\xampp\htdocs\lab10_php_oop`, atau clone dengan perintah:

   ```bash
   git clone https://github.com/AyamSerundeng/Lab10Web.git lab10_php_oop
   ```

2. Buka XAMPP Control Panel.
3. Jalankan **Apache** dan **MySQL**.
4. Pastikan ekstensi MySQLi pada PHP aktif.

### 2. Buat database latihan OOP

Buka `http://localhost/phpmyadmin`, lalu jalankan query berikut:

```sql
CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);
```

Database ini digunakan oleh `config.php`, `test_db.php`, `latihan3_db.php`, dan `tambah_user.php`. Sesuaikan kredensial pada `config.php` apabila konfigurasi MySQL lokal berbeda.

### 3. Buat database CRUD barang

Jalankan query berikut melalui phpMyAdmin:

```sql
CREATE DATABASE IF NOT EXISTS latihan1;
USE latihan1;

CREATE TABLE IF NOT EXISTS data_barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(30),
    nama VARCHAR(30),
    gambar VARCHAR(100),
    harga_beli DECIMAL(10,0),
    harga_jual DECIMAL(10,0),
    stok INT
);
```

Konfigurasi pada `Tugas-Integrasi-Utama/config.php` menggunakan database `latihan1`. Buat folder `Tugas-Integrasi-Utama/gambar/` dan pastikan Apache memiliki izin menulis ke folder tersebut untuk fitur unggah gambar.

### 4. Jalankan halaman praktikum

| Bagian | URL lokal |
| --- | --- |
| Class `Mobil` | `http://localhost/lab10_php_oop/mobil.php` |
| Latihan class `Mahasiswa` | `http://localhost/lab10_php_oop/mahasiswa.php` |
| Form mahasiswa | `http://localhost/lab10_php_oop/form_input.php` |
| Pengujian koneksi database | `http://localhost/lab10_php_oop/test_db.php` |
| Pengujian insert dan delete user | `http://localhost/lab10_php_oop/latihan3_db.php` |
| Integrasi Form dan Database | `http://localhost/lab10_php_oop/tambah_user.php` |
| Aplikasi modular artikel | `http://localhost/lab10_php_oop/artikel/index` |
| Tugas integrasi CRUD barang | `http://localhost/lab10_php_oop/Tugas-Integrasi-Utama/barang/index` |

> `latihan3_db.php` menjalankan insert dan delete setiap kali halaman dimuat. File tersebut merupakan skrip pengujian, bukan halaman input data biasa.

### Penyesuaian Nama Folder

`RewriteBase` dan `BASE_URL` pada source code saat ini menunjuk ke folder `lab10_php_oop`. Jika nama folder project diubah:

1. Ubah `RewriteBase /lab10_php_oop/` pada `.htaccess`.
2. Ubah `RewriteBase /lab10_php_oop/Tugas-Integrasi-Utama/` pada `Tugas-Integrasi-Utama/.htaccess`.
3. Ubah konstanta `BASE_URL` pada `Tugas-Integrasi-Utama/config.php`.
4. Sesuaikan URL pada `template/sidebar.php`, `module/artikel/index.php`, dan URL pengujian.
5. Periksa `AllowOverride` serta `mod_rewrite` jika Apache belum memproses `.htaccess`.

## Struktur Direktori

Struktur berikut mengikuti isi repository Lab10Web, bukan susunan direktori pada modul PDF.

```text
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php
├── mobil.php
├── mahasiswa.php
├── form_input.php
├── proses_form.php
├── tambah_user.php
├── test_db.php
├── latihan3_db.php
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── Tugas-Integrasi-Utama/
│   ├── .htaccess
│   ├── config.php
│   ├── index.php
│   ├── assets/
│   │   └── style.css
│   ├── class/
│   │   ├── Database.php
│   │   └── Form.php
│   ├── module/
│   │   └── barang/
│   │       ├── index.php
│   │       ├── tambah.php
│   │       ├── ubah.php
│   │       └── hapus.php
│   └── template/
│       ├── header.php
│       ├── sidebar.php
│       └── footer.php
├── screenshot/
└── README.md

 
```

| File atau folder | Tanggung jawab |
| --- | --- |
| `mobil.php`, `mahasiswa.php` | Praktik class, object, constructor, method, dan visibility |
| `class/` | Class library `Form` dan `Database` untuk latihan utama |
| `config.php` | Konfigurasi koneksi database `latihan_oop` |
| `form_input.php`, `proses_form.php` | Pembuatan form dinamis dan pemrosesan data POST |
| `tambah_user.php` | Integrasi form, validasi, dan penyimpanan user |
| `test_db.php`, `latihan3_db.php` | Pengujian koneksi, insert, read, dan delete |
| `module/artikel/` | Halaman yang dipanggil oleh router aplikasi artikel |
| `template/` | Header, sidebar, dan footer yang digunakan bersama |
| `index.php` | Front controller dan whitelist router artikel |
| `.htaccess` | Meneruskan URL yang bukan file atau direktori fisik ke router |
| `Tugas-Integrasi-Utama/` | Aplikasi CRUD barang dengan OOP dan struktur modular |
| `Tugas-Integrasi-Utama/assets/` | CSS tampilan aplikasi inventaris barang |
| `screenshot/` | Seluruh gambar dokumentasi yang diekstrak dari laporan PDF |

## Daftar Rute dan Halaman

### Rute Modular Artikel

Rute berikut didaftarkan pada array `$routes` di `index.php` dan diproses melalui `.htaccess`.

| Rute lokal | File tujuan | Hasil |
| --- | --- | --- |
| `/lab10_php_oop/` atau `/lab10_php_oop/artikel/index` | `module/artikel/index.php` | Menampilkan daftar artikel |
| `/lab10_php_oop/artikel/tambah` | `module/artikel/tambah.php` | Menampilkan form tambah artikel |
| `/lab10_php_oop/artikel/ubah` | `module/artikel/ubah.php` | Memuat halaman ubah artikel |
| `/lab10_php_oop/admin/rahasia` | Tidak ada | Menampilkan respons 404 |

Halaman `module/artikel/ubah.php` pada repository saat ini belum memiliki konten, sehingga rutenya terdaftar tetapi area kontennya kosong.

### Rute CRUD Barang

Rute berikut didaftarkan pada `Tugas-Integrasi-Utama/index.php`.

| Metode dan rute | File tujuan | Fungsi |
| --- | --- | --- |
| `GET /barang/index` | `module/barang/index.php` | Menampilkan seluruh data barang |
| `GET /barang/tambah` | `module/barang/tambah.php` | Menampilkan form tambah barang |
| `POST /barang/tambah` | `module/barang/tambah.php` | Memvalidasi dan menyimpan barang |
| `GET /barang/ubah?id={id}` | `module/barang/ubah.php` | Menampilkan data barang yang akan diubah |
| `POST /barang/ubah?id={id}` | `module/barang/ubah.php` | Menyimpan perubahan data barang |
| `GET /barang/hapus?id={id}` | `module/barang/hapus.php` | Menghapus data dan gambar terkait |

Awalan URL lokal untuk rute CRUD adalah `/lab10_php_oop/Tugas-Integrasi-Utama`. Rute yang tidak tercantum dalam whitelist akan menghasilkan halaman 404.

### Halaman PHP yang Diakses Langsung

| URL relatif | Fungsi |
| --- | --- |
| `/mobil.php` | Menampilkan dua object `Mobil` dan perubahan warna |
| `/mahasiswa.php` | Menampilkan tiga object `Mahasiswa` |
| `/form_input.php` | Menampilkan form mahasiswa |
| `/proses_form.php` | Menerima POST dan menampilkan data form |
| `/test_db.php` | Menguji koneksi ke `latihan_oop` |
| `/latihan3_db.php` | Menguji insert, read, dan delete user |
| `/tambah_user.php` | Menampilkan serta memproses form tambah user |

## Langkah Praktikum dan Dokumentasi

Bagian ini menyusun ulang laporan praktikum ke dalam Markdown. Seluruh 52 gambar dari PDF laporan disertakan sesuai urutan pengerjaannya.

### 1. Praktik Class Mobil

File `mobil.php` mendefinisikan class `Mobil` dengan property private `$warna`, `$merk`, dan `$harga`. Constructor memberi nilai awal pada setiap object. Method `gantiWarna()` mengubah warna, sedangkan `tampilkanInfo()` mencetak informasi object.

Dua object dibuat dari class yang sama. Object `$mobilA` memakai nilai default, sedangkan `$mobilB` menerima nilai melalui constructor.

![Kode class Mobil](screenshot/01-kode-class-mobil.png)

Tampilan web menunjukkan warna `$mobilA` berubah dari Biru menjadi Merah. Data `$mobilB` tetap Hijau, sehingga perubahan pada satu object tidak memengaruhi object lain.

![Hasil class Mobil di browser](screenshot/02-hasil-class-mobil.png)

### 2. Latihan 1: Class dan Object Mahasiswa

Latihan ini membuat class `Mahasiswa` dengan property `$nim`, `$nama`, dan `$programStudi`. Constructor mengisi data awal, `tampilkanData()` menampilkan data, dan `ubahProgramStudi()` mengubah program studi object tertentu.

![Kode class Mahasiswa](screenshot/03-kode-class-mahasiswa.png)

Tiga object ditampilkan sebelum dan sesudah perubahan. Hanya program studi `$mahasiswa1` yang berubah menjadi Teknik Elektro. Data `$mahasiswa2` dan `$mahasiswa3` tetap sama.

![Hasil class Mahasiswa di browser](screenshot/04-hasil-class-mahasiswa.png)

### 3. Class Library dan Modularisasi

Class library memisahkan deklarasi class dari halaman yang menggunakannya. Pada tahap awal, `Form.php` dan `Database.php` ditempatkan di dalam folder `class/`, sedangkan konfigurasi dan halaman form berada di root project.

![Struktur awal class library](screenshot/05-struktur-class-library.png)

### 4. Membangun Class Form Dinamis

`class/Form.php` menyimpan definisi field pada property `$fields`. Method `addField()` mendaftarkan input, lalu `displayForm()` menghasilkan HTML form. Implementasi awal mendukung `text`, `textarea`, `select`, `radio`, `checkbox`, dan `password`.

Nilai yang dicetak ke HTML diproses menggunakan `htmlspecialchars()` melalui method `e()`.

![Implementasi awal class Form](screenshot/06-implementasi-class-form.png)

### 5. Menggunakan Class Form

File `form_input.php` memuat class dengan `require_once`, membuat object `Form`, dan mendaftarkan field melalui `addField()`. Form mahasiswa berisi nama, email, password, jenis kelamin, agama, hobi, dan alamat.

![Penggunaan class Form pada form_input.php](screenshot/07-penggunaan-class-form.png)

Hasil form di browser:

![Tampilan awal form mahasiswa](screenshot/08-hasil-form-mahasiswa.png)

### 6. Latihan 2: Pengembangan Form

Class `Form` dikembangkan dengan tiga kemampuan:

1. Mendukung input `date` untuk tanggal lahir.
2. Menerima parameter `$required` untuk menambahkan atribut `required`.
3. Menerima parameter `$default` untuk nilai awal field.

![Parameter required dan default pada addField](screenshot/09-form-required-default.png)

Bagian `displayForm()` menyesuaikan nilai awal dan status terpilih untuk `textarea`, `select`, `radio`, serta `checkbox`. Khusus checkbox, nilai default disimpan sebagai array.

![Pengembangan displayForm untuk date, required, dan default](screenshot/10-form-date-default-display.png)

Action form diarahkan ke `proses_form.php`. Field `tanggal_lahir` ditambahkan, beberapa field dibuat wajib, dan nilai default diberikan pada agama, hobi, serta alamat.

![Form input setelah pengembangan](screenshot/11-form-input-latihan-2.png)

File `proses_form.php` hanya menerima request POST. Request selain POST dialihkan kembali ke `form_input.php`.

![Pemeriksaan request dan penerimaan POST](screenshot/12-proses-form-awal.png)

Data checkbox dibaca sebagai array. Setiap nilai hobi dan field lainnya diproses dengan escaping HTML sebelum ditampilkan.

![Kode tampilan hasil form](screenshot/13-proses-form-tampilan.png)

Form yang telah dikembangkan menampilkan tanggal lahir serta nilai default:

![Tampilan form pengembangan di browser](screenshot/14-hasil-form-pengembangan.png)

Setelah tombol **Simpan Data** ditekan, data ditampilkan kembali oleh `proses_form.php`.

![Hasil data mahasiswa terkirim](screenshot/15-hasil-proses-form.png)

### 7. Class Database dan Konfigurasi Koneksi

Konfigurasi database dipisahkan ke `config.php`. Pada latihan ini digunakan host `localhost`, username `root`, password kosong, dan database `latihan_oop`.

![Konfigurasi koneksi database](screenshot/16-konfigurasi-database.png)

`class/Database.php` membuka koneksi MySQLi di dalam constructor, memeriksa kegagalan koneksi, dan mengatur character set `utf8mb4`. Class ini menyediakan method untuk membaca user, menambah user, menghapus user, dan menutup koneksi.

![Implementasi class Database](screenshot/17-class-database.png)

Database dan tabel `users` dibuat melalui phpMyAdmin. Kolom `email` memiliki constraint `UNIQUE`.

![Query pembuatan database latihan_oop dan tabel users](screenshot/18-sql-database-users.png)

File `test_db.php` membuat object `Database` di dalam blok `try` dan menangkap `RuntimeException` jika koneksi gagal.

![Kode pengujian koneksi database](screenshot/19-kode-test-database.png)

Pesan **Koneksi database berhasil** menunjukkan bahwa object `Database` dapat terhubung ke MySQL.

![Hasil pengujian koneksi berhasil](screenshot/20-hasil-test-database.png)

### 8. Latihan 3: Pengujian Operasi Database

File `latihan3_db.php` menguji alur berikut:

1. Membuka koneksi database.
2. Menambahkan data Andi Pratama.
3. Membaca dan menampilkan seluruh user.
4. Mencari ID user berdasarkan email pengujian.
5. Menghapus user tersebut.
6. Menampilkan kembali isi tabel dan menutup koneksi.

Method `insertUser()` dan `deleteUser()` menggunakan `prepare()` serta `bind_param()`.

![Kode latihan3_db.php](screenshot/21-kode-latihan3-database.png)

Hasil pengujian menampilkan status koneksi, insert, dan delete berhasil. Setelah data pengujian dihapus, tabel user kembali kosong.

![Hasil operasi insert, read, dan delete](screenshot/22-hasil-latihan3-database.png)

#### Alasan Input Tidak Boleh Digabungkan Langsung ke String SQL

Menggabungkan input pengguna secara langsung ke string query SQL, misalnya `"DELETE FROM users WHERE id = " . $_GET['id']`, membuka celah keamanan SQL Injection. Jika pengguna mengirimkan input manipulasi seperti `1 OR 1=1`, struktur perintah SQL berubah menjadi `DELETE FROM users WHERE id = 1 OR 1=1`, yang mengakibatkan seluruh isi tabel terhapus atau data sensitif bocor.

Penggunaan prepared statement, yaitu `prepare()` disertai placeholder `?` dan `bind_param()`, mencegah serangan tersebut karena server database mengompilasi struktur perintah SQL terlebih dahulu sebelum menerima nilai input. Nilai yang dikirim melalui `bind_param()` selalu diperlakukan murni sebagai data literal, bukan sebagai bagian dari sintaks perintah SQL yang dapat dieksekusi.

### 9. Integrasi Class Form dan Database

File `tambah_user.php` menggabungkan pembuatan form dan penyimpanan database. Saat request POST diterima, aplikasi memeriksa nama serta format email. Jika valid, `Database::insertUser()` dipanggil. Pesan keberhasilan atau kegagalan ditampilkan kembali kepada pengguna.

![Kode integrasi Form dan Database](screenshot/23-kode-tambah-user.png)

#### Pengujian Form Kosong

Ketika form dikirim tanpa data yang valid, muncul pesan **Nama wajib diisi dan email harus valid**.

![Validasi form user kosong](screenshot/24-validasi-form-user-kosong.png)

#### Pengujian Penyimpanan User

Form kemudian diisi dengan nama dan alamat email.

![Form user yang telah diisi](screenshot/25-validasi-input-user.png)

Data baru dapat dilihat pada tabel `users` melalui phpMyAdmin.

![Data user baru di phpMyAdmin](screenshot/26-data-user-phpmyadmin.png)

#### Pengujian Email yang Sama

Ketika alamat email yang sama dimasukkan kembali, aplikasi menampilkan pesan **Terjadi kesalahan saat menyimpan data**. Constraint `UNIQUE` pada kolom email mencegah duplikasi di database.

![Pesan kesalahan saat email duplikat](screenshot/27-email-duplikat.png)

Penyimpanan dengan data valid dan email yang belum digunakan menampilkan pesan berhasil.

![Pesan data user berhasil disimpan](screenshot/28-penyimpanan-user-berhasil.png)

### 10. Membangun Kerangka Aplikasi Modular

Aplikasi modular memisahkan class library, modul artikel, template, konfigurasi, dan router. `index.php` menjadi gerbang request, sedangkan modul menyimpan konten atau logika setiap halaman.

![Struktur aplikasi modular pada laporan](screenshot/29-struktur-aplikasi-modular.png)

Struktur aktual repository selengkapnya tercantum pada bagian [Struktur Direktori](#struktur-direktori).

#### Template Header

`template/header.php` membuka dokumen HTML, memuat judul dan viewport, menampilkan header aplikasi, serta memuat sidebar sebelum elemen `<main>`.

![Kode template header](screenshot/30-template-header.png)

#### Template Sidebar

`template/sidebar.php` menyediakan navigasi ke daftar artikel dan tambah artikel.

![Kode template sidebar](screenshot/31-template-sidebar.png)

#### Template Footer

`template/footer.php` menutup elemen main dan layout, menampilkan footer, lalu menutup dokumen HTML.

![Kode template footer](screenshot/32-template-footer.png)

#### Contoh Halaman Modul

`module/artikel/index.php` menampilkan konten daftar artikel dan tautan menuju form tambah.

![Kode modul daftar artikel](screenshot/33-modul-artikel-index.png)

`module/artikel/tambah.php` memuat form judul dan isi artikel.

![Kode modul tambah artikel](screenshot/34-modul-artikel-tambah.png)

### 11. Routing dan URL Rewrite

File `.htaccess` mengaktifkan `mod_rewrite`. Request yang tidak menunjuk ke file atau direktori fisik diteruskan ke `index.php` dengan path aslinya.

![Konfigurasi .htaccess untuk URL rewrite](screenshot/35-konfigurasi-htaccess.png)

Router membaca `PATH_INFO`, memisahkan segmen modul dan halaman, lalu mencocokkannya dengan array `$routes`. Hanya rute yang terdaftar yang dapat memuat file modul. Rute lain menghasilkan status HTTP 404.

![Kode front controller dan whitelist router](screenshot/37-router-index.png)

#### Pengujian Routing

Akses `http://localhost/lab10_php_oop/artikel/index` menampilkan daftar artikel.

![Hasil route artikel index](screenshot/36-hasil-route-artikel-index.png)

Akses `http://localhost/lab10_php_oop/artikel/tambah` menampilkan form tambah artikel.

![Hasil route artikel tambah](screenshot/38-hasil-route-artikel-tambah.png)

Akses `http://localhost/lab10_php_oop/artikel/ubah` berhasil masuk ke route yang terdaftar. Pada hasil pengujian ini area konten masih kosong karena `module/artikel/ubah.php` belum berisi tampilan.

![Hasil route artikel ubah](screenshot/39-hasil-route-artikel-ubah.png)

Akses `http://localhost/lab10_php_oop/admin/rahasia` tidak cocok dengan whitelist, sehingga aplikasi menampilkan pesan 404.

![Hasil route yang tidak ditemukan](screenshot/40-hasil-route-tidak-ditemukan.png)

### 12. Tugas Integrasi Utama: CRUD Inventaris Barang

Tugas integrasi ditempatkan di `Tugas-Integrasi-Utama/`. Aplikasi ini menggunakan class `Form` dan `Database`, modul `barang`, template bersama, CSS, konfigurasi `BASE_URL`, front controller, serta URL rewrite.

![Struktur folder tugas integrasi pada laporan](screenshot/41-struktur-tugas-integrasi.png)

#### Konfigurasi Aplikasi

`Tugas-Integrasi-Utama/config.php` mendefinisikan `BASE_URL` dan koneksi ke database `latihan1`.

![Konfigurasi tugas integrasi](screenshot/42-konfigurasi-tugas-integrasi.png)

#### Front Controller

`Tugas-Integrasi-Utama/index.php` memuat konfigurasi dan class library, lalu mendaftarkan empat route: `barang/index`, `barang/tambah`, `barang/ubah`, dan `barang/hapus`. Template membungkus modul yang dipilih, sedangkan route tidak dikenal menghasilkan 404.

![Router tugas integrasi](screenshot/43-router-tugas-integrasi.png)

#### Daftar Barang

`module/barang/index.php` mengambil data melalui `Database::getAllBarang()`. Data ditampilkan dalam tabel beserta tautan tambah, ubah, dan hapus. Kondisi tabel kosong juga disediakan.

![Kode daftar barang](screenshot/44-kode-daftar-barang.png)

#### Tambah Barang

`module/barang/tambah.php` memvalidasi nama dan kategori, memeriksa ekstensi gambar, lalu memanggil `insertBarang()`. Class `Form` digunakan untuk membuat field barang dan file gambar.

![Kode tambah barang](screenshot/45-kode-tambah-barang.png)

#### Ubah Barang

`module/barang/ubah.php` membaca data berdasarkan `id`, mengisi nilai awal form, dan memanggil `updateBarang()`. Gambar lama tetap digunakan apabila tidak ada gambar baru. Jika gambar baru berhasil diunggah, file gambar lama dihapus.

![Kode ubah barang](screenshot/46-kode-ubah-barang.png)

#### Hapus Barang

`module/barang/hapus.php` membaca data barang, menghapus file gambar yang tersedia, menjalankan `deleteBarang()`, lalu mengarahkan pengguna kembali ke daftar barang.

![Kode hapus barang](screenshot/47-kode-hapus-barang.png)

### 13. Hasil Pengujian CRUD Barang

Tampilan awal daftar barang memuat data HP Xiaomi Android dan HP Samsung Android. Ikon gambar rusak terlihat karena nama file tercatat di database, tetapi file gambar terkait belum tersedia pada folder tujuan.

![Tampilan awal daftar barang](screenshot/48-daftar-barang-awal.png)

#### Tambah Barang

Pengujian tambah dilakukan dengan mengisi nama `kuda`, kategori Komputer, harga jual, harga beli, dan stok. File gambar tidak dipilih.

![Form tambah barang](screenshot/51-form-tambah-barang.png)

Setelah disimpan, data `kuda` muncul pada daftar dengan keterangan **Tanpa gambar**.

![Daftar barang setelah tambah data](screenshot/52-daftar-barang-setelah-tambah.png)

#### Hapus Barang

Sebelum penghapusan, daftar memuat data `kuda`, HP Xiaomi Android, dan HP Samsung Android.

![Daftar barang sebelum hapus](screenshot/49-daftar-barang-sebelum-hapus.png)

Setelah tautan **Hapus** pada data `kuda` digunakan dan dikonfirmasi, data tersebut tidak lagi tampil.

![Daftar barang setelah hapus](screenshot/50-daftar-barang-setelah-hapus.png)

## Kendala dan Solusi

| Kendala atau temuan | Penanganan |
| --- | --- |
| Form dikirim tanpa nama atau email valid | Tambahkan pemeriksaan nama serta `filter_var()` dengan `FILTER_VALIDATE_EMAIL` |
| Email yang sama dimasukkan dua kali | Gunakan constraint `UNIQUE`, tangkap exception database, dan tampilkan pesan kesalahan umum |
| Input berisiko mengubah struktur SQL | Gunakan prepared statement dan `bind_param()` untuk nilai input |
| URL modular tidak langsung menunjuk file PHP | Aktifkan `mod_rewrite` dan teruskan request melalui `.htaccess` ke front controller |
| URL berpotensi memuat file yang tidak diinginkan | Batasi pemetaan melalui array whitelist `$routes` |
| Route `artikel/ubah` hanya menampilkan kerangka | Route sudah terdaftar, tetapi isi `module/artikel/ubah.php` masih perlu dilengkapi |
| Gambar produk lama tampil sebagai ikon rusak | Sediakan file gambar yang sesuai di `Tugas-Integrasi-Utama/gambar/` atau unggah gambar baru |
| Project dipindah ke folder dengan nama lain | Sesuaikan `RewriteBase`, `BASE_URL`, dan tautan yang masih memakai path absolut |

## Pertanyaan Pemahaman

### 1. Jelaskan perbedaan class dan object dengan contoh

Class adalah cetak biru (blueprint) yang mendefinisikan struktur data (property) dan perilaku (method), sedangkan object adalah hasil instansiasi nyata dari class tersebut yang menyimpan nilai datanya sendiri di memori. Contohnya, `Mobil` adalah class dengan property `$warna`, `$merk`, dan `$harga`, sedangkan `$mobilA = new Mobil("Biru", "BMW", 10000000)` dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000)` adalah dua object berbeda yang dibuat dari cetak biru `Mobil`.

### 2. Apa fungsi constructor dan kapan `__construct()` dijalankan?

Constructor bertugas menginisialisasi nilai awal property atau menyiapkan sumber daya yang dibutuhkan object, misalnya membuka koneksi MySQL pada class `Database`. PHP menjalankan method `__construct()` secara otomatis tepat saat object baru dibuat dengan operator `new`.

### 3. Jelaskan perbedaan `public`, `private`, dan `protected`

Tingkat visibility `public` mengizinkan property dan method diakses dari mana saja, baik di dalam maupun di luar class. Tingkat `private` membatasi akses hanya di dalam class yang mendeklarasikannya agar data internal tidak diubah sembarangan dari luar. Tingkat `protected` mengizinkan akses dari dalam class itu sendiri beserta class turunannya (pewarisan), tetapi menutup akses dari kode di luar class.

### 4. Apa fungsi `$this` di dalam method class?

Variabel `$this` merujuk pada instance object saat ini yang sedang menjalankan method. Melalui `$this->namaProperty` atau `$this->namaMethod()`, kode di dalam class membaca dan mengubah data milik object tersebut tanpa memengaruhi object lain yang berasal dari class yang sama.

### 5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?

File class library hanya memuat deklarasi struktur class, seperti `class Form` atau `class Database`, tanpa instansiasi object maupun perintah pencetakan HTML. Pemisahan ini membuat file class dapat dimuat ulang menggunakan `require_once` pada banyak halaman aplikasi sesuai kebutuhan masing-masing.

### 6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form

Penggunaan class `Form` diawali dengan memuat file `class/Form.php` menggunakan `require_once` dan membuat object baru beserta target action serta label tombol kirim, misalnya `$form = new Form("", "Simpan Data")`. Setelah object terbentuk, setiap elemen input didaftarkan ke dalam array internal melalui method `addField()` dengan menentukan nama, label, tipe input, dan opsinya. Terakhir, method `$form->displayForm()` dipanggil di dalam `<body>` HTML untuk mencetak tag `<form>` beserta seluruh baris input ke layar browser.

### 7. Apa tanggung jawab class Database?

Class `Database` bertanggung jawab mengelola seluruh komunikasi aplikasi dengan server MySQL. Tanggung jawabnya mencakup membuka koneksi di dalam constructor, mengatur character set (`utf8mb4`), mengeksekusi query SQL, menjalankan operasi baca, tambah, ubah, dan hapus data melalui prepared statement, serta menutup koneksi lewat method `close()`.

### 8. Mengapa konfigurasi koneksi dipisahkan dari class Database?

Pemisahan kredensial koneksi ke file `config.php` memudahkan penyesuaian konfigurasi saat aplikasi dipindahkan dari komputer lokal ke server produksi tanpa menyentuh kode logika di `class/Database.php`. Selain itu, pemisahan ini membantu pengelolaan kredensial. Pada deployment, konfigurasi produksi sebaiknya tidak diunggah ke repository publik; gunakan konfigurasi environment atau file lokal yang dikecualikan oleh Git.

### 9. Apa perbedaan module dan template?

Direktori `module/` menampung kode logika dan konten spesifik untuk setiap fitur halaman, seperti daftar artikel, form tambah data, atau proses ubah data. Sebaliknya, direktori `template/` menyimpan komponen kerangka antarmuka yang dipakai berulang kali di seluruh halaman, yaitu `header.php`, `sidebar.php`, dan `footer.php`.

### 10. Apa fungsi index.php sebagai front controller?

File `index.php` berperan sebagai gerbang tunggal (front controller) yang menerima semua permintaan URL aplikasi. Di dalamnya, aplikasi memuat class library, memulai session, membaca segmen path URL, mencocokkan rute ke file modul tujuan, lalu membungkus tampilan modul tersebut dengan layout header dan footer.

### 11. Bagaimana .htaccess meneruskan URL ke index.php?

Ketika modul `mod_rewrite` Apache aktif, aturan `RewriteCond %{REQUEST_FILENAME} !-f` dan `RewriteCond %{REQUEST_FILENAME} !-d` memeriksa apakah URL yang diminta merujuk pada file atau folder fisik yang tersedia di server. Jika tidak ditemukan secara fisik, baris `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` mengalihkan jalur URL tersebut ke `index.php` sebagai nilai `$_SERVER["PATH_INFO"]` tanpa mengubah alamat di bilah browser.

### 12. Mengapa router perlu whitelist route?

Whitelist route membatasi pemetaan URL hanya pada daftar rute yang terdaftar secara eksplisit di dalam array `$routes`. Tanpa pembatasan ini, pengguna dapat memanipulasi segmen URL untuk memaksa `index.php` menyertakan file PHP lain di dalam server yang berisiko memicu celah keamanan pemanggilan file ilegal.

### 13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?

SQL injection terjadi ketika input pengguna digabungkan langsung ke string perintah SQL sehingga karakter khusus seperti tanda kutip mampu memanipulasi logika query untuk mencuri, merusak, atau menghapus seluruh isi tabel. Prepared statement, yaitu `prepare()` dengan placeholder `?` diikuti `bind_param()`, mencegah serangan ini karena server database mengompilasi struktur query terlebih dahulu dan memperlakukan nilai input murni sebagai data literal, bukan bagian dari perintah SQL.

### 14. Jelaskan alur request browser hingga konten modul ditampilkan

Browser mengirimkan permintaan URL bersih, seperti `/artikel/tambah`, ke web server Apache. Apache membaca aturan `.htaccess` dan meneruskan request tersebut ke `index.php`. File `index.php` memecah segmen URL, memeriksa kecocokannya pada daftar whitelist `$routes`, lalu memuat `template/header.php` beserta `template/sidebar.php`. Selanjutnya, `index.php` menjalankan file modul yang diminta, misalnya `module/artikel/tambah.php`, untuk memproses form maupun database, kemudian menutup struktur HTML melalui `template/footer.php` sebelum mengirimkannya kembali ke browser.

## Kesimpulan

Praktikum ini menunjukkan penerapan OOP PHP dari pembuatan class dan object hingga pembagian kode menjadi class library, modul, dan template. Class `Form` membantu menghasilkan input secara konsisten, sedangkan class `Database` memusatkan koneksi dan operasi data. Prepared statement digunakan untuk memisahkan nilai input dari struktur SQL.

Front controller, whitelist route, dan `.htaccess` membentuk alur request aplikasi modular. Pada tugas integrasi, pola tersebut diterapkan pada CRUD inventaris barang, termasuk validasi input dan pengelolaan file gambar. Dokumentasi pengujian memperlihatkan hasil form, koneksi database, operasi user, routing, halaman 404, serta tambah dan hapus barang.
