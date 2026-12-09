# PRAKTIKUM 11: AUTENTIFIKASI DAN MANAJEMEN SESI PHP

| | |
| --- | --- |
| **Nama** | Khairi Ramadhan Yudhatama (312510099) |
| **Kelas** | Pemrograman Web (I251A) |
| **Dosen** | Agung Nugroho, S.Kom., M.Kom. |

---

## Ringkasan

Praktikum ini melanjutkan base project Praktikum 10 (`Lab10Web`) yang sudah memakai PHP OOP dengan class `Form` dan `Database`, front controller `index.php`, routing whitelist, direktori `module/`, dan template `header`/`sidebar`/`footer`. Fitur yang ditambahkan adalah autentikasi dan manajemen sesi: registrasi pengguna, login, logout, proteksi route, serta pembatasan akses berbasis role.

Tujuan project:

1. Menerapkan autentikasi (verifikasi identitas) dan otorisasi (hak akses) di sisi server.
2. Menyimpan password sebagai hash hasil `password_hash()`, bukan teks biasa.
3. Memakai `password_verify()` saat login dan `session_regenerate_id(true)` untuk mencegah session fixation.
4. Melindungi route tertentu agar hanya bisa dibuka setelah login.
5. Membatasi route pengelolaan hanya untuk role `admin`.
6. Menampilkan data session (nama, email, role) pada halaman dashboard dan profil.
7. Menjaga menu navigasi tetap sesuai status login dan role, tanpa menjadikannya pengganti pemeriksaan akses di router.

Aplikasi berjalan di atas Apache dan MySQL lewat XAMPP, dengan database `latihan1` dan tabel `users`.

---

## Kebutuhan Perangkat

| Komponen | Keterangan |
| --- | --- |
| XAMPP | Apache 2.4 dan MySQL/MariaDB (PHP 8.x) |
| PHP | Minimal PHP 7.4, disarankan PHP 8.x dengan ekstensi `mysqli` dan `mysqlnd` |
| Browser | Chrome, Edge, atau Firefox versi terbaru |
| Editor | VS Code (opsional) |
| Git | Untuk clone repository (opsional) |

Apache harus mengaktifkan `mod_rewrite` karena aplikasi memakai URL rewrite melalui `.htaccess`.

---

## Cara Menjalankan Aplikasi

1. Clone repository, atau salin folder project ke `C:\xampp\htdocs\Lab10Web`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buat database `latihan1` bila belum ada, lalu jalankan query perubahan skema `users` pada bagian [Perubahan Skema users](#perubahan-skema-users).
4. Pastikan folder project bernama `Lab10Web`. Jika namanya berbeda, sesuaikan `RewriteBase` di `.htaccess` serta semua URL `/Lab10Web/...` di `class/Auth.php`, `module/auth/`, dan `template/sidebar.php`.
5. Buka `http://localhost/Lab10Web/` di browser. Halaman pertama yang tampil adalah daftar artikel.
6. Buka `http://localhost/Lab10Web/auth/register` untuk membuat akun baru, lalu login lewat `http://localhost/Lab10Web/auth/login`.

---

## Struktur Direktori

Struktur berikut mengikuti isi repository pada branch `praktikum-11`.

```
Lab10Web/
├── .htaccess                  # Rewrite ke index.php, RewriteBase /Lab10Web/
├── config.php                 # Konfigurasi koneksi database
├── index.php                  # Front controller: session, routing, proteksi route
├── class/
│   ├── Auth.php               # Pemeriksaan login dan role
│   ├── Database.php           # Koneksi, CRUD user, findUserByEmail, registerUser
│   └── Form.php               # Generator form dari Praktikum 10
├── module/
│   ├── admin/
│   │   └── kelola.php         # Daftar pengguna, khusus role admin
│   ├── artikel/
│   │   ├── index.php          # Daftar artikel
│   │   ├── tambah.php         # Form tambah artikel
│   │   └── ubah.php           # Masih kosong (placeholder)
│   ├── auth/
│   │   ├── login.php          # Proses dan form login
│   │   ├── logout.php         # Hapus session dan cookie
│   │   └── register.php       # Registrasi dengan hash password
│   ├── dashboard/
│   │   └── index.php          # Ringkasan akun dari session
│   └── profil/
│       └── index.php          # Nama, email, dan role pengguna
├── template/
│   ├── header.php
│   ├── sidebar.php            # Menu menyesuaikan status login dan role
│   └── footer.php
├── screenshot/                # Screenshot langkah praktikum
└── README.md
```

Screenshot struktur direktori base project sebelum tugas nomor 4 dan 5 dikerjakan (folder `profil/` dan `admin/` belum ada):

![Struktur direktori Lab10Web di VS Code](screenshot/01-struktur-direktori.png)

---

## Konfigurasi Database

Koneksi database dipusatkan di `config.php` dan dipakai oleh class `Database`.

```php
<?php
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan1"
];
?>
```

Class `Database` membuka koneksi di constructor, menangani kegagalan koneksi lewat `RuntimeException`, dan menetapkan charset `utf8mb4`:

```php
$this->conn = new mysqli(
    $config["host"],
    $config["username"],
    $config["password"],
    $config["db_name"]
);
$this->conn->set_charset("utf8mb4");
```

Nilai `username` kosong dan `password` kosong adalah bawaan XAMPP. Pada server lain, sesuaikan kedua nilai tersebut.

---

## Perubahan Skema users

Tabel `users` dari Praktikum 10 sudah memiliki kolom `id`, `nama`, dan `email`. Praktikum 11 menambahkan dua kolom:

```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

![Query ALTER TABLE users di phpMyAdmin](screenshot/02-alter-table-users.png)

Struktur akhir tabel `users`:

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | int, primary key, auto increment | Identitas pengguna |
| `nama` | varchar | Nama lengkap |
| `email` | varchar, unique | Dipakai sebagai username saat login |
| `password_hash` | varchar(255) | Hasil `password_hash()`, bukan password asli |
| `role` | varchar(20) | Default `user`, diubah menjadi `admin` secara manual |

Catatan migrasi: query di atas langsung berjalan karena tabel belum berisi data. Jika tabel sudah berisi baris, tambahkan `password_hash` sebagai nullable terlebih dahulu, isi hash untuk akun lama, baru ubah menjadi `NOT NULL`. Kolom `email` sebaiknya diberi indeks `UNIQUE` agar tidak ada akun ganda.

---

## Daftar Rute

Semua permintaan masuk lewat `index.php`, lalu dicocokkan dengan array `$routes` (whitelist). Route yang tidak terdaftar menghasilkan 404.

| Rute | File | Akses | Keterangan |
| --- | --- | --- | --- |
| `/artikel/index` | `module/artikel/index.php` | Publik | Halaman default aplikasi |
| `/artikel/tambah` | `module/artikel/tambah.php` | Perlu login | Form tambah artikel |
| `/artikel/ubah` | `module/artikel/ubah.php` | Perlu login | Placeholder, file masih kosong |
| `/auth/register` | `module/auth/register.php` | Publik | Registrasi pengguna baru |
| `/auth/login` | `module/auth/login.php` | Publik | Form dan proses login |
| `/auth/logout` | `module/auth/logout.php` | Publik | Menghapus session lalu redirect ke login |
| `/dashboard/index` | `module/dashboard/index.php` | Perlu login | Ringkasan akun dari session |
| `/profil/index` | `module/profil/index.php` | Perlu login | Nama, email, dan role pengguna |
| `/admin/kelola` | `module/admin/kelola.php` | Perlu login, role `admin` | Daftar pengguna |

Aturan proteksi di `index.php`:

```php
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}
```

---

## Akun Uji

Dua akun berikut dipakai pada pengujian. Password asli tidak ditulis di repository.

| Nama | Email | Role | Keterangan |
| --- | --- | --- | --- |
| Budiono | `Siregar@gmail.com` | `user` | Dibuat lewat form registrasi publik |
| Admin | `admin@example.com` | `admin` | Role diubah manual lewat phpMyAdmin |

Untuk membuat ulang akun uji:

1. Registrasi lewat `/auth/register` dengan password minimal 8 karakter. Role otomatis `user`.
2. Untuk akun admin, jalankan query berikut di phpMyAdmin, lalu login memakai password yang didaftarkan:

```sql
UPDATE users SET role = 'admin'
WHERE email = 'admin@example.com';
```

Isi kolom `password_hash` harus berupa hash (diawali `$2y$12$...` untuk `PASSWORD_DEFAULT` pada PHP 8), bukan password asli.

---

## 1. Base Project dan Struktur Direktori

Project Praktikum 10 dipertahankan apa adanya: `class/`, `module/`, `template/`, `config.php`, `index.php`, dan `.htaccess`. Praktikum ini menambahkan `class/Auth.php`, folder `module/auth/`, `module/dashboard/`, lalu `module/profil/` dan `module/admin/` pada bagian tugas.

Tidak ada aplikasi baru yang dibuat. Semua fitur autentikasi menempel pada kerangka yang sudah ada.

---

## 2. Persiapan Database

Perubahan skema dijalankan lewat menu SQL phpMyAdmin pada database `latihan1`. Query dan hasilnya sudah dijelaskan pada bagian [Perubahan Skema users](#perubahan-skema-users).

---

## 3. Memperluas Class Database

Dua method baru ditambahkan ke `class/Database.php`, tanpa mengubah constructor dan method CRUD yang sudah ada.

`findUserByEmail()` mengambil satu baris berdasarkan email memakai prepared statement, lalu mengembalikan `null` bila tidak ditemukan:

```php
public function findUserByEmail($email)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM users WHERE email = ? LIMIT 1"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}
```

`registerUser()` menyimpan akun baru dengan role yang ditetapkan di sisi server:

```php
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
```

Perhatikan `$role = "user"` yang ditulis langsung di method. Form registrasi tidak pernah mengirim role, sehingga pengguna publik tidak bisa mendaftar sebagai admin.

![Method findUserByEmail dan registerUser](screenshot/03-class-database-metode-baru.png)

---

## 4. Membuat Class Auth

`class/Auth.php` memusatkan pemeriksaan status login dan role. Class ini mengasumsikan session sudah dimulai oleh `index.php`.

```php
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

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /Lab10Web/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
```

`requireLogin()` mengalihkan pengguna tanpa session ke halaman login. `requireRole()` memanggil `requireLogin()` lebih dulu, lalu mengembalikan status 403 bila role tidak cocok.

![Isi class Auth.php](screenshot/04-class-auth.png)

---

## 5. Memperbarui Front Controller dan Routing

`index.php` tetap menjadi satu-satunya pintu masuk. `session_start()` diletakkan paling atas sebelum ada output, lalu ketiga class dimuat dengan `require_once`.

Route awal yang didaftarkan: artikel, auth, dan dashboard. Route `dashboard/index`, `artikel/tambah`, dan `artikel/ubah` masuk `$protectedRoutes`.

![index.php dengan routing awal](screenshot/05-index-routing-awal.png)

Penambahan route `profil/index` dan `admin/kelola` beserta aturan `requireRole("admin")` dibahas pada bagian [Tugas Pengembangan](#tugas-pengembangan).

---

## 6. Membuat Modul Registrasi

`module/auth/register.php` menangani dua hal: validasi dan penyimpanan saat POST, serta menampilkan form.

Alur validasi:

1. Nama tidak boleh kosong dan email harus lolos `filter_var(..., FILTER_VALIDATE_EMAIL)`.
2. Password minimal 8 karakter.
3. Password dan konfirmasi harus sama.
4. Email dicek lewat `findUserByEmail()` agar tidak terjadi duplikasi.
5. Password di-hash dengan `password_hash($password, PASSWORD_DEFAULT)` sebelum dikirim ke `registerUser()`.

```php
$hash = password_hash($password, PASSWORD_DEFAULT);
$pesan = $db->registerUser($nama, $email, $hash)
    ? "Registrasi berhasil. Silakan login."
    : "Registrasi gagal.";
```

Form memakai HTML native (`type="email"`, `required`, `minlength="8"`) sehingga kesalahan dasar sudah ditahan browser, sementara validasi server tetap berjalan untuk request yang lolos.

![Kode module/auth/register.php](screenshot/06-modul-register.png)

---

## 7. Membuat Modul Login

`module/auth/login.php` mengambil akun berdasarkan email, lalu mencocokkan password dengan hash tersimpan memakai `password_verify()`.

```php
$user = $db->findUserByEmail($email);

if ($user && password_verify($password, $user["password_hash"])) {
    session_regenerate_id(true);
    $_SESSION["user"] = [
        "id"    => (int) $user["id"],
        "nama"  => $user["nama"],
        "email" => $user["email"],
        "role"  => $user["role"]
    ];
    header("Location: /Lab10Web/dashboard/index");
    exit;
} else {
    $pesan = "Email atau password tidak sesuai.";
}
```

Tiga hal penting pada blok di atas:

- `session_regenerate_id(true)` dipanggil tepat setelah verifikasi berhasil, sebelum data session diisi. ID sesi lama dihapus sehingga tidak bisa dipakai ulang.
- Session hanya menyimpan `id`, `nama`, `email`, dan `role`. Password maupun hash tidak pernah masuk session.
- Pesan gagal dibuat umum, tidak membedakan email salah dan password salah.

![Kode module/auth/login.php](screenshot/07-modul-login.png)

---

## 8. Dashboard dan Logout

`module/dashboard/index.php` membaca data dari `Auth::user()` dan menampilkannya dengan `htmlspecialchars()`:

```php
<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang,
<?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>
<p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
<p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>
```

![Kode module/dashboard/index.php](screenshot/08-modul-dashboard.png)

`module/auth/logout.php` mengosongkan `$_SESSION`, menghapus cookie session bila `session.use_cookies` aktif, memanggil `session_destroy()`, lalu mengarahkan ke halaman login.

![Kode module/auth/logout.php](screenshot/09-modul-logout.png)

---

## 9. Menyesuaikan Navigasi Template

`template/sidebar.php` menampilkan menu berbeda untuk pengguna yang sudah login dan belum login. Menu admin hanya dirender bila role pengguna `admin`.

![Kode sidebar.php versi awal](screenshot/10-sidebar-awal.png)

Menyembunyikan menu hanya berpengaruh pada tampilan. Pembatasan sebenarnya tetap dilakukan router lewat `requireLogin()` dan `requireRole()`, sehingga URL yang diketik langsung tetap ditolak.

---

## 10. Pengujian dan Skenario Praktikum

### 10.1 Akses `/auth/register`

Form registrasi tampil dengan empat field: Nama, Email, Password, dan Konfirmasi Password. Menu di atas masih menampilkan Login dan Registrasi karena belum ada session.

![Halaman registrasi](screenshot/11-halaman-registrasi.png)

### 10.2 Registrasi data kosong atau email tidak valid

Email dikosongkan, lalu tombol Daftar ditekan. Browser menahan pengiriman dan menampilkan pesan "Please fill out this field." pada field Email.

![Validasi field kosong](screenshot/12-validasi-field-kosong.png)

Email diisi `asdf`, lalu browser menolak dengan pesan "Please include an '@' in the email address." Karena atribut `type="email"`, request tidak sampai ke server.

![Validasi format email](screenshot/13-validasi-email-tidak-valid.png)

### 10.3 Password kurang dari 8 karakter

Password diisi 4 karakter. Atribut `minlength="8"` membuat browser menampilkan "Please lengthen this text to 8 characters or more (you are currently using 4 characters)." Aturan yang sama juga diperiksa di server melalui `strlen($password) < 8`.

![Validasi panjang password](screenshot/14-validasi-password-kurang-8.png)

### 10.4 Email sudah digunakan

Registrasi diulang dengan email yang sudah terdaftar. `findUserByEmail()` menemukan baris tersebut, lalu halaman menampilkan pesan "Email sudah terdaftar." tanpa menyimpan data baru.

![Pesan email sudah terdaftar](screenshot/15-email-sudah-terdaftar.png)

### 10.5 Registrasi valid

Data valid dikirim dan tersimpan. Halaman menampilkan "Registrasi berhasil. Silakan login." dan form kembali kosong.

![Registrasi berhasil](screenshot/16-registrasi-berhasil.png)

Pemeriksaan di phpMyAdmin memastikan kolom `password_hash` berisi hash `$2y$12$...` dengan role `user`, bukan password asli. Baris ini tercatat dengan `id` 6.

![Hash password pada tabel users](screenshot/17-hash-password-di-database.png)

### 10.6 Login dengan password salah

Email benar dengan password salah ditolak. Pesan yang muncul "Email atau password tidak sesuai." dan session tidak dibuat.

![Login password salah](screenshot/18-login-password-salah.png)

### 10.7 Login benar

Login dengan kredensial yang benar mengarahkan ke `/dashboard/index`. Halaman menampilkan nama, email, dan role dari session. Menu berubah menjadi Dashboard, Daftar Artikel, Tambah Artikel, dan Logout.

![Dashboard setelah login](screenshot/19-dashboard-setelah-login.png)

### 10.8 Akses dashboard tanpa login

Membuka `http://localhost/Lab10Web/dashboard/index` tanpa session diarahkan ke `/auth/login`. `requireLogin()` menjalankan redirect sebelum isi dashboard dirender.

![Redirect ke login saat mengakses dashboard](screenshot/20-akses-dashboard-tanpa-login.png)

### 10.9 Refresh dashboard

Halaman dashboard di-refresh dan status login tetap aktif. Data pengguna masih terbaca dari session, bukan dari query ulang ke database.

![Dashboard setelah refresh](screenshot/21-refresh-dashboard.png)

### 10.10 Logout lalu akses dashboard

Setelah logout lewat `/auth/logout`, membuka `/dashboard/index` kembali diarahkan ke halaman login. Session sudah dihapus dan cookie session tidak berlaku lagi.

![Akses dashboard setelah logout](screenshot/22-setelah-logout-akses-dashboard.png)

### 10.11 Akses route tak terdaftar

Membuka `http://localhost/Lab10Web/a/abc` menghasilkan halaman "404 - Modul atau halaman tidak ditemukan". Router hanya menerima route yang ada di whitelist, bukan menyusun path file dari input URL.

![Halaman 404 untuk route tak terdaftar](screenshot/23-route-tidak-terdaftar-404.png)

### 10.12 Role user membuka route admin

Daftar pengguna di tabel `users` berisi dua akun: Budiono dengan role `user` dan Admin dengan role `admin`.

![Daftar user dan role di phpMyAdmin](screenshot/24-daftar-user-dan-role.png)

Login sebagai Budiono, lalu buka `/admin/kelola`. Server menolak dengan status 403 dan pesan "403 - Anda tidak memiliki hak akses." Menu Kelola Pengguna juga tidak muncul di navigasi karena hanya dirender untuk role admin.

![Akses admin ditolak untuk role user](screenshot/26-akses-admin-ditolak-403.png)

---

## Tugas Pengembangan

Tujuh tugas pada modul dikerjakan sebagai berikut.

| No | Tugas | Status | Keterangan |
| --- | --- | --- | --- |
| 1 | Integrasi ke project Praktikum 10 | Selesai | Struktur class, module, template, dan routing dipertahankan |
| 2 | Menu login dan registrasi saat belum login | Selesai | Dikerjakan pada `template/sidebar.php` |
| 3 | Batasi tambah, ubah, dan hapus data setelah login | Selesai | `artikel/tambah` dan `artikel/ubah` masuk `$protectedRoutes` |
| 4 | Halaman profil berisi nama, email, role | Selesai | `module/profil/index.php` |
| 5 | Aturan role admin untuk satu route pengelolaan | Selesai | Route `admin/kelola` dengan `Auth::requireRole("admin")` |
| 6 | Role admin tidak bisa dipilih saat registrasi publik | Selesai | Form register tidak punya field role, role ditetapkan di `registerUser()` |
| 7 | Perbarui README.md | Selesai | Dokumen ini |

### Nomor 4: Halaman profil

File baru `module/profil/index.php` menampilkan tiga baris tabel dari session, tanpa query tambahan ke database.

```php
<?php $user = Auth::user(); ?>
<h2>Profil Saya</h2>
<table>
    <tr><td>Nama</td><td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><td>Email</td><td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><td>Role</td><td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td></tr>
</table>
```

![Kode module/profil/index.php](screenshot/27-modul-profil.png)

Panel editor pada screenshot di atas menampilkan nama folder `profile`, sedangkan folder yang dipakai di repository adalah `module/profil`.

Menu Profil muncul di navigasi setelah halaman ini terdaftar sebagai route:

![Menu Profil pada dashboard](screenshot/25-dashboard-menu-profil.png)

### Nomor 5: Route pengelolaan khusus admin

File baru `module/admin/kelola.php` menampilkan daftar pengguna memakai method `getAllUsers()` dari class `Database`. Data dicetak dengan `htmlspecialchars()` dan `id` di-cast ke integer.

```php
$db = new Database();
$users = $db->getAllUsers();
?>
<table>
    <tr><th>ID</th><th>Nama</th><th>Email</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int) $u["id"] ?></td>
        <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <?php endforeach; ?>
</table>
```

![Kode module/admin/kelola.php](screenshot/28-modul-admin-kelola.png)

`index.php` diperbarui untuk mendaftarkan dua route baru dan memanggil `Auth::requireRole("admin")` khusus route `admin/kelola`:

```php
"profil/index"    => __DIR__ . "/module/profil/index.php",
"admin/kelola"    => __DIR__ . "/module/admin/kelola.php"

$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah"
];

if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}
```

![index.php setelah route profil dan admin ditambahkan](screenshot/29-index-routing-lengkap.png)

`template/sidebar.php` juga disesuaikan: menu Profil tampil untuk semua pengguna login, sedangkan Kelola Pengguna hanya untuk admin.

```php
<?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
    <a href="/Lab10Web/admin/kelola">Kelola Pengguna</a>
<?php endif; ?>
```

![sidebar.php setelah menu profil dan admin ditambahkan](screenshot/30-sidebar-lengkap.png)

### Nomor 6: Role admin tidak bisa dipilih

Form registrasi publik hanya meminta nama, email, password, dan konfirmasi password. Tidak ada dropdown, radio, atau input tersembunyi untuk role. Nilai role ditetapkan di server pada method `registerUser()`, sehingga manipulasi request tidak berpengaruh.

![Form registrasi tanpa pilihan role](screenshot/31-form-registrasi-tanpa-pilihan-role.png)

### Nomor 7: Pembaruan README

README ini memuat struktur direktori, konfigurasi database, perubahan skema `users`, daftar route, akun uji, dan langkah menjalankan aplikasi.

---

## Kendala dan Solusi

**1. Validasi browser berhenti sebelum request dikirim.**
Saat menguji registrasi dengan field kosong dan password pendek, request tidak pernah sampai ke PHP karena atribut `required`, `type="email"`, dan `minlength` sudah menahan di sisi browser. Solusinya, kedua lapisan tetap dipertahankan: atribut HTML untuk umpan balik cepat, dan pemeriksaan yang sama di `register.php` sebagai penjaga terakhir bila atribut tersebut dilewati.

**2. Halaman admin tetap bisa diketik langsung meski menu disembunyikan.**
Menyembunyikan menu Kelola Pengguna hanya mengubah tampilan. Untuk memastikan role `user` benar-benar tertolak, proteksi dipindahkan ke router dengan `Auth::requireRole("admin")`, yang mengembalikan status 403 sebelum modul dijalankan. Hasilnya terlihat pada screenshot 403.

**3. Kesalahan penamaan folder modul.**
Folder profil sempat dibuat dengan nama `profile`, sedangkan route dan include memakai `profil`. Nama folder diseragamkan menjadi `module/profil` agar path pada `$routes` cocok. Kesalahan seperti ini muncul sebagai 404 atau `require` gagal, bukan error PHP yang jelas.

**4. Session dan redirect setelah output.**
Semua redirect (`header("Location: ...")`) hanya berjalan bila belum ada output. Karena itu `session_start()` dan seluruh pemeriksaan akses diletakkan di `index.php` sebelum `header.php` disertakan. Jika ada spasi atau baris kosong di luar `<?php`, muncul peringatan "headers already sent" dan redirect gagal.

---

## Pertanyaan Pemahaman

**1. Apa perbedaan autentikasi dan otorisasi?**
Autentikasi memverifikasi identitas pengguna untuk memastikan siapa yang sedang masuk, misalnya lewat email dan password. Otorisasi menentukan hak akses atau fitur apa saja yang boleh dijalankan pengguna tersebut setelah berhasil masuk.

**2. Mengapa password tidak boleh disimpan sebagai teks biasa?**
Jika database bocor atau diakses pihak yang tidak berwenang, password dalam bentuk teks biasa bisa langsung dibaca dan disalahgunakan untuk mengambil alih akun pengguna, termasuk akun di layanan lain yang memakai password sama.

**3. Apa perbedaan `password_hash()` dan `password_verify()`?**
`password_hash()` mengubah password teks biasa menjadi string hash satu arah lengkap dengan salt untuk disimpan ke database saat registrasi. `password_verify()` mencocokkan password input pengguna saat login dengan hash yang tersimpan di database.

**4. Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?**
`session_start()` memulai sesi baru atau melanjutkan sesi yang sudah ada agar PHP bisa membaca dan menulis variabel `$_SESSION`. Fungsi ini wajib dipanggil sebelum output apa pun dikirim ke browser karena cookie ID sesi dikirim lewat HTTP header, yang tidak bisa lagi dikirim setelah isi halaman mulai dicetak.

**5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?**
Pemanggilan ini mencegah session fixation dengan mengganti ID sesi lama menjadi ID baru yang acak dan menghapus sesi lamanya. Penyerang yang sempat mengetahui ID sesi awal tidak bisa membajak akun setelah pengguna login.

**6. Data apa yang layak disimpan ke session?**
Data identitas minimal dan status akses yang dibutuhkan antarhalaman, seperti ID pengguna, nama, email, role, dan penanda status login. Password maupun hash password tidak boleh disimpan di session.

**7. Mengapa route dashboard harus diperiksa di sisi server?**
Validasi di sisi klien mudah dilewati lewat Inspect Element, mematikan JavaScript, atau mengakses URL dashboard secara langsung. Pemeriksaan di sisi server memastikan permintaan tanpa sesi yang sah langsung ditolak atau dialihkan sebelum data diproses.

**8. Apa perbedaan menyembunyikan menu dan membatasi akses route?**
Menyembunyikan menu hanya menghilangkan tombol atau tautan navigasi di tampilan. Membatasi akses route memblokir eksekusi halaman di sisi server sehingga pengguna tanpa hak akses tetap ditolak meski mengetik URL secara langsung.

**9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?**
Jika role bisa dipilih lewat form publik atau dimanipulasi lewat request HTTP, siapa pun dapat mendaftarkan dirinya sebagai admin dan mengambil alih kendali sistem. Role akun baru dari registrasi publik harus ditetapkan di sisi server dengan hak akses paling rendah.

**10. Jelaskan alur login hingga dashboard ditampilkan.**
Pengguna memasukkan email dan password pada form login, lalu mengirimkannya ke server lewat metode POST. Server menjalankan `session_start()` dan mencari data akun berdasarkan email di database. Jika akun ditemukan, server mencocokkan password input dengan hash tersimpan memakai `password_verify()`. Setelah verifikasi berhasil, server membuat ID sesi baru dengan `session_regenerate_id(true)` dan menyimpan `id`, `nama`, `email`, serta `role` ke `$_SESSION`. Server lalu mengarahkan pengguna ke halaman dashboard lewat redirect HTTP. Pada halaman dashboard, router memeriksa keberadaan session sebelum modul dirender, kemudian isi halaman ditampilkan ke browser.

---

## Kesimpulan

Praktikum ini menambahkan lapisan autentikasi dan manajemen sesi ke base project Praktikum 10 tanpa membongkar struktur modularnya. Registrasi menyimpan password sebagai hash, login memverifikasi hash tersebut dan meregenerasi ID sesi, logout membersihkan session beserta cookie-nya. Route dashboard, profil, dan halaman ubah data hanya bisa diakses setelah login, sedangkan route `admin/kelola` hanya untuk role admin.

Dari sisi tampilan, aplikasi masih memakai HTML dasar dengan template sederhana. Pengembangan berikutnya bisa diarahkan ke penanganan CSRF pada form, rate limiting percobaan login, konfirmasi email, serta validasi input yang lebih lengkap pada modul artikel.
