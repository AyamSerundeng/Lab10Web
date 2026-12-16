# PRAKTIKUM 12: INTEGRASI API DAN WEB DINAMIS

**Nama:** Khairi Ramadhan Yudhatama (312510099)  
**Kelas:** Pemrograman Web (I251A)  
**Dosen:** Agung Nugroho, S.Kom., M.Kom.

---

## Ringkasan

Praktikum 12 melanjutkan base project Praktikum 10 dan 11 (`Lab10Web`) dengan menambahkan pertukaran data melalui REST API. Endpoint `api/artikel.php` mengembalikan JSON murni dan mendukung method GET, POST, PUT, PATCH, serta DELETE untuk resource artikel. Di sisi frontend, `module/artikel/api-demo.php` menampilkan daftar artikel dan form tambah artikel yang mengambil serta mengirim data lewat Fetch API tanpa memuat ulang halaman.

Fitur keamanan yang diterapkan meliputi validasi input di server, prepared statement, status HTTP yang sesuai, autentikasi session, otorisasi admin untuk PUT/PATCH/DELETE, dan token CSRF untuk seluruh endpoint tulis. Fitur autentikasi, session, profil, dan pengelolaan pengguna dari Praktikum 11 tetap berjalan.

## Tujuan Project

1. Menjelaskan API, REST, endpoint, request, response, dan JSON.
2. Mengidentifikasi HTTP method GET, POST, PUT/PATCH, dan DELETE.
3. Membangun endpoint API sederhana pada project PHP modular.
4. Menghasilkan respons JSON dengan status HTTP yang sesuai.
5. Mengakses API menggunakan Fetch dan mengolah respons JSON.
6. Mengirim data browser ke server menggunakan Fetch.
7. Menerapkan validasi dan autentikasi pada endpoint yang memerlukan akses.
8. Memastikan CRUD dan autentikasi Praktikum 10-11 tetap berjalan.

## Kebutuhan Perangkat

| Komponen | Keterangan |
| --- | --- |
| XAMPP | Apache 2.4 dan MySQL/MariaDB (PHP 8.x) |
| PHP | Minimal PHP 7.4, disarankan PHP 8.x dengan ekstensi `mysqli` |
| Browser | Chrome, Edge, atau Firefox versi terbaru |
| Editor | VS Code (opsional) |
| Git | Untuk clone repository (opsional) |

Apache harus mengaktifkan `mod_rewrite` karena halaman web memakai URL rewrite melalui `.htaccess`.

## Cara Menjalankan Aplikasi

1. Pastikan repository branch `praktikum-12` berada di `C:\xampp\htdocs\Lab10Web`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Pastikan database `latihan1` tersedia dengan tabel `users` (`id`, `nama`, `email`, `password_hash`, `role`) dan tabel `artikel` (`id`, `judul`, `isi`).
4. Periksa `config.php`. Nilai bawaan XAMPP adalah user `root`, password kosong, dan database `latihan1`.
5. Pastikan folder project bernama `Lab10Web`. Prefix `/Lab10Web/` dipakai di `.htaccess`, `class/Auth.php`, `module/auth/`, `module/artikel/api-demo.php`, `assets/js/artikel-api.js`, dan `template/sidebar.php`.
6. Buka `http://localhost/Lab10Web/auth/register` untuk membuat akun, lalu login lewat `http://localhost/Lab10Web/auth/login`.
7. Buka halaman demo API di `http://localhost/Lab10Web/artikel/api-demo` atau akses endpoint langsung di `http://localhost/Lab10Web/api/artikel.php`.
8. Untuk menguji PUT, PATCH, dan DELETE, ubah role akun menjadi `admin` lewat phpMyAdmin, lalu login ulang.

---

## 1. Integrasi dengan Base Project Praktikum 10-11

Project Praktikum 10 dan 11 dipertahankan apa adanya. Struktur `class/`, `module/`, `template/`, `config.php`, `index.php`, dan `.htaccess` tidak dibongkar. Praktikum 12 menambahkan direktori `api/` untuk endpoint JSON, `assets/js/` untuk JavaScript Fetch, serta beberapa method artikel pada `class/Database.php`.

Struktur direktori project pada branch `praktikum-12`:

```
Lab10Web/
├── .htaccess
├── config.php
├── index.php
├── api/
│   └── artikel.php
├── assets/
│   └── js/
│       └── artikel-api.js
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── admin/
│   │   └── kelola.php
│   ├── artikel/
│   │   ├── api-demo.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   ├── dashboard/
│   │   └── index.php
│   └── profil/
│       └── index.php
├── screenshot/
│   ├── 01-31 screenshot Praktikum 11
│   └── lab12/
├── template/
│   ├── footer.php
│   ├── header.php
│   └── sidebar.php
└── README.md
```

![Struktur direktori project Lab10Web](screenshot/lab12/01-struktur-direktori.png)

---

## 2. Membuat Endpoint GET

Endpoint dibuat sebagai file PHP mandiri di `api/artikel.php` agar respons tetap JSON murni tanpa header atau footer HTML. Koneksi database diambil dari class `Database`, lalu daftar artikel dibaca lewat method publik `getAllArticles()`. Properti `$conn` tetap `protected`, jadi endpoint tidak mengaksesnya secara langsung.

```php
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

try {
    $db = new Database();
    $data = $db->getAllArticles();

    echo json_encode([
        'success' => true,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
```

![Kode endpoint GET pada api/artikel.php](screenshot/lab12/02-endpoint-get.png)

Saat endpoint dibuka langsung di browser, tampilan web masih berupa JSON mentah. Respons memuat `success` dan array `data` berisi `id`, `judul`, dan `isi`.

![Respons GET endpoint artikel masih berupa JSON](screenshot/lab12/03-respons-get-json.png)

---

## 3. Mengambil Data dengan Fetch

File `assets/js/artikel-api.js` mengambil data dari endpoint dan menampilkannya ke halaman. Fungsi `loadArtikel()` mengatur tiga keadaan: teks `Memuat data...` saat request berjalan, daftar artikel saat data tersedia, dan pesan error saat request gagal. Data kosong ditampilkan sebagai `Belum ada artikel.`

```js
async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch('/Lab10Web/api/artikel.php');
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();
        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;
            item.append(judul, isi);
            container.appendChild(item);
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}
document.addEventListener('DOMContentLoaded', loadArtikel);
```

![Kode Fetch untuk mengambil daftar artikel](screenshot/lab12/04-fetch-loadartikel.png)

Pemeriksaan `response.ok` penting karena `fetch()` tidak melempar error saat server membalas status 4xx atau 5xx. Status error HTTP tetap dianggap request selesai, sehingga respons harus diperiksa secara manual sebelum JSON diproses.

---

## 4. Halaman Pemanggil API

Halaman demo ditambahkan di `module/artikel/api-demo.php` dan didaftarkan pada whitelist route di `index.php`. Halaman ini menjadi tempat daftar artikel dirender oleh JavaScript.

```html
<h2>Daftar Artikel dari API</h2>
<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/Lab10Web/assets/js/artikel-api.js" defer></script>
```

![Kode halaman module/artikel/api-demo.php](screenshot/lab12/05-halaman-api-demo.png)

Route baru ditambahkan ke array `$routes`:

```php
"artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
```

![Route artikel/api-demo pada index.php](screenshot/lab12/06-route-api-demo-index.png)

---

## 5. Mengirim Data dengan POST

Method `insertArtikel()` ditambahkan ke `class/Database.php` untuk menyimpan artikel baru memakai prepared statement dan mengembalikan `insert_id`. Nilai `0` dipakai sebagai penanda insert gagal.

```php
public function insertArtikel($judul, $isi)
{
    $stmt = $this->conn->prepare(
        "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $judul, $isi);

    if ($stmt->execute()) {
        return $stmt->insert_id;
    }
    return 0;
}
```

![Method insertArtikel pada class/Database.php](screenshot/lab12/07-database-insertartikel.png)

Isi `api/artikel.php` kemudian diperluas menjadi GET dan POST. Endpoint menolak method lain dengan `405`, memastikan session login aktif sebelum POST, membaca body JSON, memvalidasi `judul` dan `isi`, lalu mengembalikan `201` bila data tersimpan.

```php
if ($method !== 'GET' && $method !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

try {
    $db = new Database();

    if ($method === 'POST') {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);
            exit;
        }

        $id = $db->insertArtikel($judul, $isi);

        if ($id > 0) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id' => $id
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ]);
        }
        exit;
    }

    $data = $db->getAllArticles();

    echo json_encode([
        'success' => true,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
```

![Kode api/artikel.php versi GET dan POST](screenshot/lab12/08-endpoint-get-post.png)

Pada implementasi akhir, allowlist method diperluas menjadi GET, POST, PUT, PATCH, dan DELETE. Pemeriksaan CSRF dan otorisasi admin untuk method pengubahan data dibahas pada bagian keamanan.

---

## 6. Mengirim Form menggunakan Fetch

Form artikel ditambahkan ke `module/artikel/api-demo.php` dengan field `judul`, `isi`, tombol submit, dan elemen pesan `#pesan-api`.

```html
<form id="form-artikel">
    <label>Judul</label>
    <input type="text" id="judul" required>
    <label>Isi</label>
    <textarea id="isi" required></textarea>
    <button type="submit">Simpan Artikel</button>
</form>
<p id="pesan-api" aria-live="polite"></p>
```

![Form artikel pada module/artikel/api-demo.php](screenshot/lab12/09-form-api-demo.png)

Handler submit di `assets/js/artikel-api.js` mencegah reload halaman, menyusun payload JSON, mengirim POST, menampilkan pesan server, mereset form, lalu memuat ulang daftar artikel.

```js
const form = document.getElementById('form-artikel');

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
        judul: document.getElementById('judul').value.trim(),
        isi: document.getElementById('isi').value.trim()
    };

    const pesan = document.getElementById('pesan-api');
    pesan.textContent = 'Mengirim data...';

    try {
        const response = await fetch('/Lab10Web/api/artikel.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': form.dataset.csrf || ''
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }

        pesan.textContent = result.message;
        form.reset();
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
});
```

![Handler submit artikel pada assets/js/artikel-api.js](screenshot/lab12/10-fetch-submit-artikel.png)

Header `X-CSRF-Token` dan atribut `data-csrf` ditambahkan pada tahap keamanan. Nilainya berasal dari token acak yang dibuat server di session.

---

## 7. Pengayaan PUT/PATCH dan DELETE

Tiga method baru ditambahkan ke `class/Database.php`: `findArtikelById()` untuk memeriksa keberadaan artikel, `updateArtikel()` untuk memperbarui judul dan isi, serta `deleteArtikel()` untuk menghapus baris berdasarkan ID. Semuanya memakai prepared statement.

```php
public function findArtikelById($id)
{
    $stmt = $this->conn->prepare(
        "SELECT id, judul, isi FROM artikel WHERE id = ? LIMIT 1"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc() ?: null;
}

public function updateArtikel($id, $judul, $isi)
{
    $stmt = $this->conn->prepare(
        "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
    );
    $stmt->bind_param("ssi", $judul, $isi, $id);
    $stmt->execute();
    return $stmt->affected_rows;
}

public function deleteArtikel($id)
{
    $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->affected_rows;
}
```

![Method findArtikelById, updateArtikel, dan deleteArtikel](screenshot/lab12/11-database-find-update-delete.png)

Pada `api/artikel.php`, ID dikirim lewat query string `?id=`. Nilai divalidasi dengan `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)` dan ditolak dengan status `400` bila kosong atau kurang dari 1. Artikel yang tidak ditemukan menghasilkan `404`. PUT, PATCH, dan DELETE memerlukan login, token CSRF yang valid, dan role `admin`.

---

## 8. Pengujian API

### 8.1 GET endpoint artikel

Membuka `http://localhost/Lab10Web/api/artikel.php` menampilkan JSON daftar artikel dengan status `200` tanpa header atau footer HTML. Halaman `/artikel/api-demo` juga berhasil merender data yang sama, dan tab Network mencatat request `artikel.php` dengan status `200`.

![Respons GET endpoint artikel beserta tab Network](screenshot/lab12/12-uji-get-endpoint.png)

![Halaman api-demo menampilkan daftar artikel dari API](screenshot/lab12/13-uji-get-demo.png)

### 8.2 GET saat tabel kosong

Saat tabel artikel kosong, endpoint tetap mengembalikan status `200` dengan `data` berupa array kosong. Halaman demo menampilkan teks `Belum ada artikel.` tanpa error JavaScript.

![Respons GET saat tabel artikel kosong](screenshot/lab12/14-uji-get-tabel-kosong-endpoint.png)

![Halaman api-demo saat belum ada artikel](screenshot/lab12/15-uji-get-tabel-kosong-demo.png)

### 8.3 POST tanpa judul/isi

Form dikirim dengan field kosong atau hanya berisi spasi. Setelah `trim()`, server menolak dengan status `400` dan pesan `Judul dan isi wajib diisi`. Halaman menampilkan `Gagal: Judul dan isi wajib diisi` dan data tidak masuk ke database.

![POST tanpa judul dan isi ditolak dengan status 400](screenshot/lab12/16-uji-post-kosong.png)

### 8.4 POST tanpa login

Request POST dikirim tanpa session login. Endpoint membalas status `401` dengan JSON `Silakan login terlebih dahulu`, bukan redirect ke halaman login. Halaman menampilkan pesan gagal yang sama.

![POST tanpa login ditolak dengan status 401](screenshot/lab12/17-uji-post-tanpa-login.png)

### 8.5 POST valid setelah login

Setelah login, form diisi data valid dan dikirim. Server membalas status `201` dengan pesan `Artikel berhasil ditambahkan`, form dikosongkan, lalu daftar artikel dimuat ulang lewat GET. Tab Network mencatat urutan GET `200`, POST `201`, dan GET `200` setelah data tersimpan.

![POST valid setelah login berhasil dengan status 201](screenshot/lab12/18-uji-post-valid.png)

![Respons GET endpoint artikel setelah POST](screenshot/lab12/19-uji-get-setelah-post.png)

### 8.6 Method tidak didukung

Method di luar allowlist diuji lewat Console memakai `fetch` dengan method `OPTION`. Server membalas status `405 Method Not Allowed` dan body JSON `{"success":false,"message":"Method tidak diizinkan"}`.

![Method OPTION ditolak dengan status 405](screenshot/lab12/20-uji-method-tidak-didukung.png)

### 8.7 Database tidak tersedia

Saat MySQL dimatikan, endpoint menangkap exception dan membalas status `500` dengan pesan umum `Terjadi kesalahan pada server`. Detail error hanya ditulis ke `error_log()`. Halaman demo menampilkan `Gagal memuat data: HTTP 500` dan Console mencatat error tersebut.

![Database tidak tersedia menghasilkan status 500 dengan pesan umum](screenshot/lab12/21-uji-database-tidak-tersedia-endpoint.png)

![Halaman api-demo menampilkan error saat database tidak tersedia](screenshot/lab12/22-uji-database-tidak-tersedia-demo.png)

### 8.8 Fetch gagal jaringan

Koneksi internet dimatikan lewat mode Offline di DevTools. `fetch()` melempar `TypeError: Failed to fetch`, halaman menampilkan `Gagal memuat data: Failed to fetch` dan `Gagal: Failed to fetch`, sedangkan Console mencatat `net::ERR_INTERNET_DISCONNECTED`.

![Fetch gagal jaringan menampilkan pesan Failed to fetch](screenshot/lab12/23-uji-fetch-gagal-jaringan.png)

### 8.9 Data berisi karakter HTML

Form diisi judul `<b>Uji HTML</b>` dan isi `<script>alert('XSS')</script>`. Data tersimpan dan dikembalikan API sebagai teks biasa. Karena frontend memakai `textContent`, tag HTML tidak dirender dan script tidak dieksekusi, sehingga halaman tetap aman.

![Form diisi judul dan isi berisi karakter HTML](screenshot/lab12/24-uji-karakter-html-input.png)

![Karakter HTML tampil sebagai teks biasa, bukan dieksekusi](screenshot/lab12/25-uji-karakter-html-tampilan.png)

---

## 9. Keamanan Dasar API

### 9.1 Validasi input pada server

Validasi JavaScript hanya membantu pengguna. `api/artikel.php` tetap memeriksa `judul` dan `isi` kosong serta memvalidasi ID memakai `FILTER_VALIDATE_INT`. Request yang melewati atribut HTML tetap ditolak server bila datanya tidak lengkap.

### 9.2 Prepared statement

`insertArtikel()`, `findArtikelById()`, `updateArtikel()`, dan `deleteArtikel()` di `class/Database.php` sudah memakai prepared statement. Nilai input tidak disisipkan langsung ke string query.

### 9.3 Status HTTP yang tepat dan error handling

Endpoint mengembalikan status `200`, `201`, `400`, `401`, `403`, `404`, `405`, dan `500` sesuai kondisi. Detail exception dan error database ditulis ke `error_log()` tanpa dikirim ke client.

### 9.4 Content-Type JSON

Baris awal `api/artikel.php` menetapkan header `Content-Type: application/json; charset=utf-8`, sehingga browser membaca respons sebagai JSON.

### 9.5 Autentikasi dan otorisasi endpoint tulis

Endpoint tulis memeriksa session login. Pengguna yang belum login ditolak dengan `401`. Setelah login, POST diizinkan untuk semua pengguna, sedangkan PUT, PATCH, dan DELETE dibatasi role `admin`. Role lain ditolak dengan `403`.

```php
$method = $_SERVER['REQUEST_METHOD'];
$allowed = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
$writeMethods = ['POST', 'PUT', 'PATCH', 'DELETE'];
$adminOnlyMethods = ['PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $allowed, true)) {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

if (in_array($method, $writeMethods, true)) {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!isset($_SESSION['user'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    if (in_array($method, $adminOnlyMethods, true) && (($_SESSION['user']['role'] ?? '') !== 'admin')) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Akses ditolak, hanya admin yang diizinkan'
        ]);
        exit;
    }
}
```

![Pemeriksaan autentikasi dan otorisasi role admin pada api/artikel.php](screenshot/lab12/26-endpoint-otorisasi.png)

Pada implementasi akhir, blok pemeriksaan CSRF (bagian 9.6) ditempatkan setelah pemeriksaan login dan sebelum pemeriksaan role admin.

Hasil uji otorisasi sudah lolos. Di Console keluar status `403 (Forbidden)` dengan pesan `{success: false, message: 'Akses ditolak, hanya admin yang diizinkan'}`, dan di sisi kiri halaman teks `<b>Uji HTML</b>` beserta `<script>alert('XSS')</script>` juga tampil aman sebagai teks biasa.

![Uji otorisasi DELETE oleh role user ditolak dengan status 403](screenshot/lab12/27-uji-otorisasi-403.png)

### 9.6 Perlindungan CSRF

Seluruh endpoint tulis (POST, PUT, PATCH, DELETE) dilindungi token CSRF berbasis sesi PHP. Server membuat token acak di `module/artikel/api-demo.php`, lalu `artikel-api.js` mengirimkannya lewat header `X-CSRF-Token` untuk dicocokkan memakai `hash_equals()` di `api/artikel.php`. Request tanpa token yang valid langsung ditolak dengan status `403 Forbidden`.

Token dibuat di `module/artikel/api-demo.php`:

```php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
```

```html
<form id="form-artikel" data-csrf="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
```

```js
headers: {
    'Content-Type': 'application/json',
    'X-CSRF-Token': form.dataset.csrf || ''
}
```

Pemeriksaan di `api/artikel.php`:

```php
$sessionToken = $_SESSION['csrf_token'] ?? '';
$clientToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

if ($sessionToken === '' || !hash_equals($sessionToken, $clientToken)) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Token CSRF tidak valid'
    ]);
    exit;
}
```

![Header X-CSRF-Token pada request API](screenshot/lab12/28-header-csrf-token.png)

### 9.7 Tidak menaruh secret di JavaScript

`assets/js/artikel-api.js` tidak menyimpan password, secret key, atau token privat. Token CSRF berasal dari session dan hanya dipakai untuk mengirim request dari halaman yang sama.

### 9.8 HTTPS pada server publik

HTTPS belum berlaku di lingkungan lokal localhost XAMPP. Protokol ini baru wajib saat aplikasi berjalan di server publik agar cookie session dan data request tidak dikirim dalam teks biasa.

### 9.9 Tidak mengirim data sensitif dalam respons

Respons artikel hanya memuat kolom `id`, `judul`, dan `isi`. Endpoint tidak mengambil atau mengirim `password_hash` maupun data pengguna lain.

---

## 10. Pertanyaan Pemahaman

**1. Apa perbedaan API dan REST API?**  
API adalah antarmuka yang mengatur cara dua perangkat lunak bertukar data atau perintah, apa pun protokol dan format yang dipakai. REST API merupakan salah satu gaya arsitektur dalam merancang API yang berjalan di atas protokol HTTP, memperlakukan data sebagai resource dengan alamat URL tertentu, dan memakai HTTP method standar seperti GET atau POST untuk memprosesnya. Semua REST API termasuk API, sedangkan API juga mencakup pendekatan lain seperti SOAP, GraphQL, atau antarmuka fungsi di dalam library pemrograman.

**2. Apa fungsi endpoint?**  
Endpoint berfungsi sebagai alamat URL spesifik pada server yang menerima request dari client untuk satu resource tertentu. Frontend mengirim permintaan ke alamat tersebut, lalu server mencocokkannya dengan logika atau query database yang sesuai. Sebagai contoh, jalur `/api/produk` dipakai khusus untuk membaca, menambah, mengubah, atau menghapus data produk.

**3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.**  
Keempat method HTTP tersebut membedakan aksi yang dijalankan server terhadap suatu resource. GET mengambil data tanpa mengubah isi database, sedangkan POST mengirim data baru untuk disimpan sebagai record baru. PUT mengganti seluruh isi data yang sudah ada dengan payload baru, sementara PATCH hanya memperbarui sebagian field yang dikirim. DELETE menghapus data tertentu berdasarkan identitas atau ID pada request.

**4. Mengapa API sering menggunakan JSON?**  
Format JSON berukuran ringan karena strukturnya ringkas berupa pasangan key dan value tanpa tag penutup panjang seperti XML. Format ini mudah dibaca manusia saat memeriksa respons di DevTools dan cepat diuraikan oleh mesin. Hampir semua bahasa pemrograman, termasuk JavaScript di browser dan PHP di server, sudah menyediakan fungsi bawaan untuk mengubah objek menjadi JSON maupun sebaliknya.

**5. Apa perbedaan request body JSON dengan form-urlencoded?**  
Request body `application/x-www-form-urlencoded` mengirim data sebagai satu baris teks berisi pasangan kunci dan nilai yang dipisahkan tanda `&`, misalnya `judul=Belajar&isi=Halo`. Format ini umum dipakai form HTML biasa dan kurang praktis untuk struktur data bertingkat karena semua nilai dikirim sebagai teks. Sebaliknya, request body `application/json` mengirim struktur objek JSON yang langsung mendukung array, objek bersarang, angka, dan boolean sehingga lebih rapi untuk pertukaran data API.

**6. Mengapa response.ok perlu diperiksa sebelum memproses Fetch?**  
Fetch API hanya melempar error ke blok `catch` saat terjadi gangguan jaringan atau request gagal terkirim, misalnya koneksi terputus atau CORS ditolak. Ketika server membalas status error HTTP seperti 400, 401, 404, atau 500, Promise dari `fetch()` tetap berjalan normal tanpa masuk ke `catch`. Pemeriksaan `response.ok` memastikan kode mengecek apakah status HTTP berada di rentang 200 sampai 299 sebelum memproses isi respons.

**7. Apa fungsi JSON.stringify() dan response.json()?**  
`JSON.stringify()` mengubah objek atau array JavaScript menjadi string JSON agar bisa dikirim sebagai body pada request HTTP. Sebaliknya, `response.json()` membaca body respons dari server yang berupa teks JSON lalu menguraikannya kembali menjadi objek JavaScript secara asynchronous. Singkatnya, `JSON.stringify()` dipakai saat mengirim data ke server, sedangkan `response.json()` dipakai saat mengolah balasan dari server.

**8. Mengapa POST harus divalidasi di server?**  
Validasi di frontend memakai atribut HTML atau JavaScript hanya membantu pengguna saat mengisi form, tetapi mudah dilewati. Siapa pun dapat menonaktifkan JavaScript, mengubah elemen halaman lewat DevTools, atau mengirim request POST langsung ke endpoint memakai curl dan Postman dengan input kosong maupun berbahaya. Validasi di server memastikan aplikasi menolak data yang tidak lengkap atau salah format sebelum masuk ke database.

**9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?**  
Browser secara otomatis menyertakan cookie session setiap kali mengirim request ke domain yang sama, meskipun request tersebut dipicu oleh situs lain. Jika pengguna sedang login lalu membuka halaman berbahaya, situs tersebut dapat mengirim request POST atau DELETE ke API aplikasi tanpa sepengetahuan pengguna dengan memanfaatkan cookie yang masih aktif. Pemeriksaan token CSRF memastikan server hanya memproses perubahan data yang memang berasal dari halaman aplikasi sendiri.

**10. Apa perbedaan status 401, 403, 404, dan 500?**  
Status 401 Unauthorized menandakan pengguna belum login atau belum terautentikasi. Status 403 Forbidden muncul ketika pengguna sudah login tetapi tidak memiliki izin untuk menjalankan aksi tersebut, misalnya akun biasa mengakses fitur khusus admin atau request tidak membawa token CSRF yang valid. Status 404 Not Found berarti alamat endpoint atau data dengan ID yang diminta tidak tersedia di server. Sementara itu, status 500 Internal Server Error menunjukkan kegagalan di sisi server, seperti error pada kode backend atau koneksi database yang terputus.

---

## 11. Catatan Implementasi dan Debugging

- **Path `/Lab10Web` harus konsisten.** Prefix ini dipakai di `.htaccess` (`RewriteBase`), `class/Auth.php`, `module/artikel/api-demo.php`, dan `assets/js/artikel-api.js`. Jika nama folder berubah, semua path harus disesuaikan agar route dan Fetch tidak menghasilkan 404.
- **Endpoint JSON tidak boleh memuat template.** `api/artikel.php` berdiri sendiri tanpa `header.php` atau `footer.php` agar respons tetap bisa diparse `response.json()`.
- **Session dimulai sebelum output.** Endpoint memanggil `session_start()` sebelum mengirim JSON bila belum ada session aktif. Ini penting agar cookie session dan token CSRF bisa diperiksa tanpa peringatan `headers already sent`.
- **Status 4xx/5xx tidak otomatis masuk catch.** Handler Fetch memeriksa `response.ok` lalu membaca `message` dari body JSON, sehingga pesan validasi, autentikasi, atau kegagalan server bisa ditampilkan di halaman.
- **Token CSRF harus berasal dari session yang sama.** Buka halaman `/artikel/api-demo`, login, lalu gunakan nilai `data-csrf` pada form. Request tulis tanpa header `X-CSRF-Token` yang cocok akan ditolak `403 Token CSRF tidak valid`.
- **Kesalahan database tidak ditampilkan ke pengguna.** Pesan detail dicatat lewat `error_log()`, sedangkan client menerima pesan umum `Terjadi kesalahan pada server`. Saat muncul status 500, periksa service MySQL dan log Apache/PHP XAMPP.
- **Karakter HTML dirender dengan `textContent`.** Pemakaian `innerHTML` akan membuat input seperti `<script>alert('XSS')</script>` berpotensi dieksekusi. `textContent` menampilkan data sebagai teks biasa.

---

## 12. Kesimpulan

Praktikum 12 berhasil menambahkan REST API dan integrasi Fetch ke base project Praktikum 10-11 tanpa membongkar struktur modular yang sudah ada. Endpoint `api/artikel.php` menyediakan GET, POST, PUT, PATCH, dan DELETE dengan respons JSON dan status HTTP yang sesuai. Halaman `api-demo` mengambil serta mengirim data tanpa reload, lengkap dengan loading, empty, dan error state.

Dari sisi keamanan, endpoint tulis memakai session login, otorisasi role admin untuk PUT/PATCH/DELETE, validasi input di server, prepared statement, dan token CSRF. Uji coba menunjukkan seluruh skenario berjalan sesuai harapan: data valid tersimpan, input tidak valid ditolak, akses tanpa login atau tanpa role admin ditolak, dan karakter HTML tampil aman sebagai teks. Pengembangan berikutnya dapat diarahkan ke dukungan PATCH yang benar-benar parsial, pagination, serta penggunaan HTTPS saat aplikasi dipasang di server publik.
