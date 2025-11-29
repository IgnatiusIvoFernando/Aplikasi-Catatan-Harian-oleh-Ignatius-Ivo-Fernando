# Aplikasi Catatan Harian Mahasiswa

**Aplikasi web berbasis PHP untuk mencatat aktivitas harian dengan kategori, autentikasi pengguna, dan visualisasi data.**

---

## 📋 Daftar Isi

1. [Fitur Utama](#fitur-utama)
2. [Persyaratan Sistem](#persyaratan-sistem)
3. [Instalasi](#instalasi)
4. [Struktur Proyek](#struktur-proyek)
5. [Database Schema](#database-schema)
6. [Panduan Pengguna](#panduan-pengguna)
7. [API Documentation](#api-documentation)
8. [Keamanan](#keamanan)
9. [Troubleshooting](#troubleshooting)

---

## 🎯 Fitur Utama

### Autentikasi & Manajemen Akun
- ✓ Registrasi pengguna baru
- ✓ Login dengan username/password (hashed dengan bcrypt)
- ✓ Lupa password dengan reset token (1 jam expiry)
- ✓ Logout aman
- ✓ Session management

### Catatan Harian (CRUD)
- ✓ Buat catatan dengan judul, isi, kategori, tanggal
- ✓ Edit catatan milik sendiri
- ✓ Hapus catatan dengan konfirmasi
- ✓ Lihat daftar catatan terurut tanggal terbaru

### Manajemen Kategori
- ✓ Buat kategori baru
- ✓ Edit kategori
- ✓ Hapus kategori (notes tidak terhapus, kategori menjadi NULL)
- ✓ Dropdown kategori saat membuat/edit catatan
- ✓ Halaman manajemen kategori

### Visualisasi Data
- ✓ Chart batang interaktif (Chart.js) per kategori
- ✓ Auto-refresh setiap 10 detik
- ✓ Data per-user (tidak campur dengan pengguna lain)
- ✓ Polling AJAX ke `/app/controllers/chart_kategori.php`

### UI/UX
- ✓ Bootstrap 5 responsive design
- ✓ Navigasi intuitif
- ✓ Pesan sukses/error
- ✓ Konfirmasi delete server-side

---

## 💻 Persyaratan Sistem

| Komponen | Versi | Status |
|----------|-------|--------|
| PHP | 7.4+ | Required |
| MySQL | 5.7+ | Required |
| Bootstrap | 5.x | Included (vendor) |
| Chart.js | 3.x+ | CDN |
| Web Server | Apache/Nginx | Required |

**Ekstensi PHP yang diperlukan:**
- `mysqli` (MySQL extension)
- `session` (Session handling)
- `json` (JSON functions)

---

## 🚀 Instalasi

### 1. Clone/Copy Proyek

```bash
cd /var/www/html/
# Proyek sudah di /var/www/html/apk_ctt_harian
cd apk_ctt_harian
```

### 2. Konfigurasi Database

Edit file `konektor.php`:

```php
<?php
$host = 'localhost';
$user = 'root';           // Ubah sesuai user MySQL Anda
$password = '';           // Ubah sesuai password MySQL Anda
$db_name = 'apk_ctt';     // Nama database

$db = mysqli_connect($host, $user, $password, $db_name);
if (!$db) {
    die('Connection failed: ' . mysqli_connect_error());
}
?>
```

### 3. Setup Database

Jalankan SQL untuk membuat tabel (jika belum ada):

```bash
php -r "
require_once '/var/www/html/apk_ctt_harian/konektor.php';

// Create user table
mysqli_query(\$db, 'CREATE TABLE IF NOT EXISTS user (
    ID INT(11) AUTO_INCREMENT PRIMARY KEY,
    USER LONGTEXT,
    PASSWORD LONGTEXT,
    RESET_TOKEN VARCHAR(255),
    RESET_EXPIRES INT(11)
)');

// Create kategori table
mysqli_query(\$db, 'CREATE TABLE IF NOT EXISTS kategori (
    ID INT(11) AUTO_INCREMENT PRIMARY KEY,
    KATEGORI VARCHAR(100)
)');

// Create info_harian table
mysqli_query(\$db, 'CREATE TABLE IF NOT EXISTS info_harian (
    ID INT(11) AUTO_INCREMENT PRIMARY KEY,
    USER_ID INT(11),
    KATEGORI_ID INT(11),
    JUDUL VARCHAR(100),
    ISI LONGTEXT,
    TANGGAL DATE,
    FOREIGN KEY (USER_ID) REFERENCES user(ID) ON DELETE CASCADE,
    FOREIGN KEY (KATEGORI_ID) REFERENCES kategori(ID) ON DELETE SET NULL
)');

echo 'Database tables created successfully';
"
```

### 4. Buat Pengguna Test

```bash
php -r "
require_once '/var/www/html/apk_ctt_harian/konektor.php';
require_once '/var/www/html/apk_ctt_harian/app/models/User.php';

// Create test user
user_create('testuser', 'password123');
echo 'Test user created: testuser / password123';
"
```

### 5. Jalankan di Browser

Buka: `http://localhost/apk_ctt_harian/`

Login dengan:
- **Username:** `testuser`
- **Password:** `password123`

---

## 📁 Struktur Proyek

```
apk_ctt_harian/
├── app/
│   ├── controllers/              # Business logic
│   │   ├── script_login.php
│   │   ├── script_register.php
│   │   ├── script_tambah_ctt.php
│   │   ├── script_edit_ctt.php
│   │   ├── script_hapus_ctt.php
│   │   ├── script_tambah_kategori.php
│   │   ├── script_edit_kategori.php
│   │   ├── script_hapus_kategori.php
│   │   ├── script_forgot_password.php
│   │   ├── script_reset_password.php
│   │   └── chart_kategori.php    # AJAX endpoint for chart data
│   │
│   ├── models/                   # Data access layer
│   │   ├── User.php              # user_*() functions
│   │   ├── Kategori.php          # kategori_*() functions
│   │   └── InfoHarian.php        # info_harian_*() functions
│   │
│   └── views/                    # HTML templates
│       ├── login.php
│       ├── register.php
│       ├── dashboard.php
│       ├── tambah_ctt.php
│       ├── modifikasi_ctt.php
│       ├── tambah_kategori.php
│       ├── modifikasi_kategori.php
│       ├── manage_kategori.php
│       ├── forgot_password.php
│       ├── reset_password.php
│       └── [lainnya]
│
├── vendor/                       # External libraries
│   ├── twbs/bootstrap/           # Bootstrap CSS/JS
│   └── composer files
│
├── index.php                     # Landing page (routing)
├── logout.php                    # Logout handler
├── konektor.php                  # Database connection
├── composer.json
├── ERD.md                        # Database schema docs
├── ERD.svg                       # Database diagram
└── README.md                     # This file
```

---

## 🗄️ Database Schema

### user Table
```sql
CREATE TABLE user (
    ID INT(11) AUTO_INCREMENT PRIMARY KEY,
    USER LONGTEXT NOT NULL,
    PASSWORD LONGTEXT NOT NULL,
    RESET_TOKEN VARCHAR(255),
    RESET_EXPIRES INT(11)
);
```

### kategori Table
```sql
CREATE TABLE kategori (
    ID INT(11) AUTO_INCREMENT PRIMARY KEY,
    KATEGORI VARCHAR(100) NOT NULL
);
```

### info_harian Table
```sql
CREATE TABLE info_harian (
    ID INT(11) AUTO_INCREMENT PRIMARY KEY,
    USER_ID INT(11),
    KATEGORI_ID INT(11),
    JUDUL VARCHAR(100) NOT NULL,
    ISI LONGTEXT NOT NULL,
    TANGGAL DATE NOT NULL,
    FOREIGN KEY (USER_ID) REFERENCES user(ID) ON DELETE CASCADE,
    FOREIGN KEY (KATEGORI_ID) REFERENCES kategori(ID) ON DELETE SET NULL
);
```

### Relasi
- 1 user → N catatan (one-to-many)
- 1 kategori → N catatan (one-to-many)
- Setiap user hanya lihat catatan mereka sendiri

---

## 👤 Panduan Pengguna

### Login & Register

1. **Register Akun Baru**
   - Klik "BUAT AKUN" di halaman login
   - Masukkan username & password
   - Konfirmasi password
   - Klik "DAFTAR"
   - Akan diarahkan ke halaman login

2. **Login**
   - Masukkan username & password
   - Klik "MASUK"
   - Session dimulai, redirect ke dashboard

3. **Lupa Password**
   - Klik "LUPA PASSWORD?" di halaman login
   - Masukkan username Anda
   - Klik "DAPATKAN LINK RESET"
   - Akan langsung diarahkan ke halaman reset
   - Masukkan password baru 2x
   - Klik "GANTI PASSWORD"

4. **Logout**
   - Klik "LOGOUT" di dashboard
   - Session ditutup, redirect ke login

---

### Manajemen Catatan

#### Tambah Catatan
1. Di dashboard, klik tombol "TAMBAH CATATAN"
2. Isi form:
   - **JUDUL:** Judul catatan (wajib)
   - **ISI:** Isi catatan (wajib)
   - **KATEGORI:** Pilih dari dropdown (wajib)
   - **TANGGAL:** Pilih tanggal (wajib)
3. Klik "SIMPAN"
4. Catatan muncul di dashboard

#### Edit Catatan
1. Di dashboard, cari catatan yang ingin diedit
2. Klik tombol "EDIT" pada baris catatan
3. Ubah data sesuai kebutuhan
4. Klik "SIMPAN"
5. Perubahan tersimpan

#### Hapus Catatan
1. Di dashboard, klik tombol "HAPUS" pada catatan
2. Halaman konfirmasi muncul
3. Klik "YA, HAPUS" untuk konfirmasi
4. Catatan terhapus dari database

#### Lihat Catatan
- Dashboard menampilkan daftar catatan Anda (terurut tanggal terbaru)
- Tabel menampilkan: No., JUDUL, ISI, KATEGORI, TANGGAL, EDIT, HAPUS
- Hanya catatan milik Anda yang tampil (user isolation)

---

### Manajemen Kategori

#### Tambah Kategori
1. Di dashboard, klik "TAMBAH KATEGORI"
2. Masukkan nama kategori
3. Klik "SIMPAN"
4. Kategori muncul di dropdown

#### Lihat Kategori
1. Di dashboard, klik tombol "MANAJEMEN" pada form tambah/edit catatan
   - Atau akses `/app/views/manage_kategori.php` langsung
2. Halaman manajemen kategori menampilkan daftar semua kategori
3. Setiap kategori menampilkan tombol EDIT dan HAPUS

#### Edit Kategori
1. Di halaman manajemen kategori, klik "EDIT"
2. Ubah nama kategori
3. Klik "SIMPAN"

#### Hapus Kategori
1. Di halaman manajemen kategori, klik "HAPUS"
2. Halaman konfirmasi muncul
3. Klik "YA, HAPUS"
4. Kategori terhapus, catatan yang pakai kategori ini menjadi tidak berkategori (NULL)

---

### Visualisasi Data

#### Chart
- Di dashboard, di atas tabel catatan ada chart batang interaktif
- Chart menampilkan **jumlah catatan per kategori** (hanya milik Anda)
- Chart **auto-refresh setiap 10 detik** (tanpa refresh halaman)
- Hover pada bar untuk lihat jumlah detail

---

## 🔌 API Documentation

### Chart Data Endpoint

**GET/POST** `/app/controllers/chart_kategori.php`

**Requires:** Authenticated session (`$_SESSION['user_id']`)

**Response (JSON):**
```json
[
    {"kategori": "Teknologi", "cnt": 5},
    {"kategori": "Kesehatan", "cnt": 3},
    {"kategori": "Lainnya", "cnt": 0}
]
```

**Usage in Frontend:**
```javascript
fetch('/apk_ctt_harian/app/controllers/chart_kategori.php', { credentials: 'same-origin' })
    .then(resp => resp.json())
    .then(data => updateChart(data));
```

---

## 🔒 Keamanan

### Implementasi Keamanan

1. **Password Hashing**
   - Menggunakan `password_hash()` (PHP 7.4+) dengan default algorithm (bcrypt)
   - `password_verify()` untuk validasi saat login

2. **SQL Injection Prevention**
   - Semua query menggunakan **Prepared Statements** (`mysqli_stmt_*`)
   - Parameter binding dengan type checking (i, s, etc.)

3. **Session Management**
   - `session_start()` di setiap controller/view yang memerlukan auth
   - `session_regenerate_id()` setelah login untuk mencegah session fixation
   - Session di-destroy saat logout
   - Session timeout tidak explicit (depends on server config)

4. **User Isolation**
   - Setiap catatan menyimpan `USER_ID` pemiliknya
   - Controllers verifikasi ownership sebelum edit/delete
   - Dashboard hanya tampilkan catatan user saat ini
   - Chart hanya hitung catatan user saat ini

5. **CSRF Prevention** (Partial)
   - Form menggunakan POST (not GET untuk write operations)
   - Delete confirmation melalui form POST (recommended)

6. **Data Validation**
   - Server-side validation untuk semua input
   - HTML escaping dengan `htmlspecialchars()`
   - Type casting (int, string trimming)

7. **Password Reset Security**
   - Token random 32 character (random_bytes)
   - Token expiry 1 jam (unix timestamp)
   - Token verified sebelum reset password diizinkan

---

## 📊 Fitur Teknis

### Model Layer (`app/models/`)

**User.php:**
```php
user_find_by_username($username)         // Search user
user_create($username, $password)        // Register
user_find_by_id($id)                     // Get user by ID
user_set_reset_token($id, $token, $exp)  // Set reset token
user_find_by_reset_token($token)         // Verify token
user_update_password($id, $password)     // Update password hash
```

**Kategori.php:**
```php
kategori_create($name)         // Create category
kategori_find_by_id($id)       // Get category by ID
kategori_update($id, $name)    // Update category name
kategori_delete($id)           // Delete category
```

### Controller Layer (`app/controllers/`)

Setiap controller:
- Require session (`$_SESSION['user_id']`)
- Validate input (server-side)
- Use model functions
- Prepared statements
- Redirect dengan status message

### View Layer (`app/views/`)

Setiap view:
- Include `konektor.php` untuk DB access
- Start session
- Check auth
- Display form / data
- Bootstrap styling

---

## 🐛 Troubleshooting

### Masalah Umum

| Masalah | Solusi |
|---------|--------|
| "Database connection failed" | Cek `konektor.php` host, user, password, DB name |
| "Tabel tidak ditemukan" | Jalankan SQL setup script di section Instalasi |
| "Login tidak berhasil" | Pastikan user ada di table user, password benar (cek DB) |
| "SEMUA FIELD HARUS DIISI" | Pastikan semua form field terisi, kategori dipilih |
| "Chart tidak muncul" | Buka DevTools → Console, cek error fetch AJAX |
| "Kategori tidak ada di dropdown" | Pastikan kategori sudah dibuat via "TAMBAH KATEGORI" |
| "Catatan pengguna lain terlihat" | Ini bug, report ke developer (USER_ID filter) |

### Debug Mode

Untuk melihat error PHP lebih jelas, edit `.php` files dan tambah di atas:

```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

Atau lihat log file Apache:
```bash
tail -f /var/log/apache2/error.log
```

---

## 📝 Contoh Use Case

### Scenario: Mahasiswa A mencatat aktivitas harian

1. **Hari pertama (5 Nov 2025):**
   - Login sebagai `mahasiswa_a` / `pass123`
   - Buat 3 kategori: Kuliah, Praktik, Olahraga
   - Buat catatan:
     - Judul: "Matematika Diskrit"
     - Kategori: Kuliah
     - Tanggal: 5 Nov

2. **Hari berikutnya (6 Nov 2025):**
   - Login lagi
   - Lihat catatan sebelumnya di dashboard
   - Buat 2 catatan baru
   - Edit catatan dari kemarin
   - Lihat chart menunjukkan 1 Kuliah, 2 yang lain

3. **Suatu hari kemudian:**
   - Ingin hapus kategori Olahraga
   - Ke Manajemen Kategori → HAPUS
   - Catatan dengan kategori Olahraga tidak terhapus, hanya kategorinya menjadi NULL

---

## 📞 Support

Untuk pertanyaan atau bug report, hubungi developer atau lihat file:
- `ERD.md` — Database schema & relationships
- `ERD.svg` — Visual database diagram

---

**Last Updated:** 2025-11-29  
**Version:** 1.0.0  
**Status:** Production Ready
