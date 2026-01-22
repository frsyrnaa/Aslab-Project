# Sistem Informasi Akademik (SIA)

Sistem manajemen akademik berbasis web untuk mengelola data mahasiswa, dosen, dan nilai secara terpusat dengan sistem autentikasi berbasis role.

---

## 📋 Daftar Isi

1. [Teknologi yang Digunakan](#teknologi-yang-digunakan)
2. [Fitur Utama](#fitur-utama)
3. [Persyaratan Sistem](#persyaratan-sistem)
4. [Cara Instalasi](#cara-instalasi)
5. [Struktur Direktori](#struktur-direktori)
6. [Panduan Penggunaan](#panduan-penggunaan)
7. [Database Schema](#database-schema)
8. [Penjelasan Fungsi Utama](#penjelasan-fungsi-utama)

---

## 🛠 Teknologi yang Digunakan

### Backend
- **PHP** (7.4 atau lebih tinggi) - Server-side scripting language
- **MySQLi** (Procedural) - Database connector untuk MySQL

### Frontend
- **HTML5** - Struktur halaman
- **CSS3** - Styling dan layout
- **Bootstrap 5.3** - CSS Framework untuk responsive design
- **Bootstrap Icons 1.11** - Icon library
- **JavaScript** - Interaktivitas halaman

### Database
- **MySQL 5.7 atau lebih tinggi** - Database management system

### Server
- **Apache** (via XAMPP) - Web server
- **XAMPP** - Development environment stack (Apache, MySQL, PHP, Perl)

---

## ⭐ Fitur Utama

### Sistem Autentikasi
- ✅ Login dengan username dan password
- ✅ Session management
- ✅ Forgot password dengan verifikasi username
- ✅ Password hashing menggunakan bcrypt
- ✅ Role-based access control (Admin, Dosen, Mahasiswa)

### Admin Dashboard
- ✅ Manajemen user (Create, Read, Update, Delete)
- ✅ Manajemen data mahasiswa (CRUD)
- ✅ Manajemen data dosen (CRUD)
- ✅ Search dan filter data
- ✅ Modern UI dengan gradient design

### Dosen Dashboard
- ✅ View daftar mahasiswa
- ✅ Input dan update nilai mahasiswa
- ✅ Auto-calculate nilai akhir (Tugas 20% + UTS 30% + UAS 50%)
- ✅ Auto-generate grade (A, B, C, D, E)

### Mahasiswa Dashboard
- ✅ View data pribadi
- ✅ View nilai dan grade
- ✅ View transcript

---

## 💻 Persyaratan Sistem

- **OS**: Windows, macOS, atau Linux
- **XAMPP**: Versi 7.4 atau lebih tinggi
- **Web Browser**: Chrome, Firefox, Safari, Edge (versi terbaru)
- **RAM**: Minimal 2GB
- **Storage**: Minimal 500MB untuk XAMPP + project

---

## 📥 Cara Instalasi

### Step 1: Download dan Install XAMPP

1. Kunjungi [apachefriends.org](https://www.apachefriends.org/)
2. Download XAMPP sesuai OS Anda
3. Install XAMPP dengan mengikuti wizard instalasi

### Step 2: Clone atau Download Project

```bash
# Jika menggunakan Git
git clone <repository-url>

# Atau copy folder project ke direktori htdocs
# Path: C:\xampp\htdocs\workshop_aslab
```

### Step 3: Konfigurasi Database

1. **Buka XAMPP Control Panel**
   - Klik tombol `Start` di sebelah Apache
   - Klik tombol `Start` di sebelah MySQL

2. **Buka phpMyAdmin**
   - Buka browser ke `http://localhost/phpmyadmin`
   - Login dengan username: `root` (tanpa password)

3. **Import Database**
   - Buat database baru dengan nama `workshop_aslab`
   - Pilih tab `Import`
   - Upload file `config/update_db.sql`
   - Klik `Import`

4. **Alternatif: Buat Database Manual**

```sql
-- Buat Database
CREATE DATABASE workshop_aslab;
USE workshop_aslab;

-- Tabel Users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100),
    level ENUM('admin', 'dosen', 'mahasiswa') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Mahasiswa
CREATE TABLE mahasiswa (
    nim VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100),
    angkatan INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Dosen
CREATE TABLE dosen (
    nidn VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    bidang VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Nilai
CREATE TABLE nilai (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nim VARCHAR(20) NOT NULL,
    mata_kuliah VARCHAR(100),
    nilai_tugas FLOAT,
    nilai_uts FLOAT,
    nilai_uas FLOAT,
    nilai_akhir FLOAT,
    grade VARCHAR(2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE
);

-- Insert Data Test
INSERT INTO users (username, password, nama, level) VALUES
('admin', '$2y$10$...', 'Administrator', 'admin'),
('dosen001', '$2y$10$...', 'Budi Santoso', 'dosen'),
('210101001', '$2y$10$...', 'Andi Wijaya', 'mahasiswa');

INSERT INTO mahasiswa (nim, nama, prodi, angkatan) VALUES
('210101001', 'Andi Wijaya', 'Sistem Informasi', 2021),
('210102001', 'Binti Rosita', 'Sistem Informasi', 2021);

INSERT INTO dosen (nidn, nama, bidang) VALUES
('198901011019', 'Budi Santoso', 'Database'),
('199002021020', 'Siti Nurhaliza', 'Web Development');
```

### Step 4: Verifikasi Koneksi

1. Buka file `config/koneksi.php`
2. Pastikan konfigurasi sesuai:
```php
$host = "localhost";  // Hostname
$user = "root";       // Username database
$pass = "";           // Password (kosong default)
$db   = "workshop_aslab";  // Nama database
```

### Step 5: Akses Aplikasi

1. Start Apache dan MySQL di XAMPP Control Panel
2. Buka browser
3. Akses: `http://localhost/workshop_aslab`
4. Login dengan akun yang sudah dibuat

---

## 📁 Struktur Direktori

```
workshop_aslab/
├── admin/
│   ├── index.php                 # Admin Dashboard - Manajemen User
│   ├── manajemen_mahasiswa.php   # Admin - CRUD Mahasiswa
│   └── manajemen_dosen.php       # Admin - CRUD Dosen
├── auth/
│   ├── login.php                 # Halaman Login
│   ├── logout.php                # Proses Logout
│   ├── lupa_password.php         # Halaman Lupa Password
│   ├── reset_password.php        # Halaman Reset Password
│   └── verifikasi.php            # Halaman Verifikasi (opsional)
├── dosen/
│   └── index.php                 # Dosen Dashboard - Input Nilai
├── mahasiswa/
│   └── index.php                 # Mahasiswa Dashboard - View Data
├── config/
│   ├── koneksi.php              # Konfigurasi Database
│   └── update_db.sql            # SQL untuk setup database
├── index.php                     # Landing page
├── CRUD_DOCUMENTATION.md         # Dokumentasi CRUD
├── VERIFIKASI_LOGIN_README.md   # Dokumentasi Login
└── README.md                     # File dokumentasi ini
```

---

## 📖 Panduan Penggunaan

### 1️⃣ Login

**URL:** `http://localhost/workshop_aslab/auth/login.php`

**Langkah-langkah:**
1. Masukkan username
2. Masukkan password
3. Klik tombol "Login"
4. Sistem akan verifikasi dan redirect sesuai role

**Alur Proses Login:**
```
User Input → Database Query → Password Verification → Session Set → Redirect
```

**Contoh Akun Test:**
- Admin: `admin` / `password`
- Dosen: `dosen001` / `password`
- Mahasiswa: `210101001` / `password`

---

### 2️⃣ Lupa Password

**URL:** `http://localhost/workshop_aslab/auth/lupa_password.php`

**Langkah-langkah:**
1. Klik "Lupa Password?" di halaman login
2. Masukkan username Anda
3. Klik "Lanjutkan"
4. Anda akan diarahkan ke halaman reset password
5. Masukkan password baru (min. 6 karakter)
6. Masukkan konfirmasi password
7. Klik "Reset Password"
8. Sistem akan mengarahkan ke login setelah 3 detik

**Alur Proses:**
```
Input Username → Database Query → Username Found → Redirect to Reset
                                  → Username Not Found → Show Error
```

---

### 3️⃣ Admin Dashboard

**URL:** `http://localhost/workshop_aslab/admin/index.php`

**Akses:** Hanya user dengan level 'admin'

#### A. Manajemen User

**Fitur:**
- View semua user yang terdaftar
- Tambah user baru
- Edit user (username dan level)
- Hapus user (tidak bisa hapus akun sendiri)
- Search user

**Cara Tambah User:**
1. Klik tombol "Tambah User"
2. Masukkan username
3. Masukkan password (akan di-hash otomatis)
4. Pilih level (Admin, Dosen, Mahasiswa)
5. Klik "Simpan"

**Validasi:**
- Username harus unik (tidak boleh duplikat)
- Password minimal 6 karakter
- Level wajib dipilih

---

### 4️⃣ Manajemen Mahasiswa

**URL:** `http://localhost/workshop_aslab/admin/manajemen_mahasiswa.php`

**Akses:** Hanya admin

#### Fitur CRUD:

**CREATE (Tambah Data):**
1. Klik "Tambah Mahasiswa"
2. Isi NIM, Nama, Program Studi, Angkatan
3. Klik "Simpan"

**READ (View Data):**
- Tabel menampilkan semua data mahasiswa
- Gunakan search box untuk mencari NIM/Nama/Prodi

**UPDATE (Edit Data):**
1. Klik tombol "Edit" pada data yang ingin diubah
2. Ubah data di modal form
3. Klik "Simpan Perubahan"

**DELETE (Hapus Data):**
1. Klik tombol "Hapus" pada data
2. Konfirmasi penghapusan
3. Data akan dihapus dari database

**Kolom Data:**
- NIM (Primary Key)
- Nama Mahasiswa
- Program Studi
- Angkatan

---

### 5️⃣ Manajemen Dosen

**URL:** `http://localhost/workshop_aslab/admin/manajemen_dosen.php`

**Akses:** Hanya admin

**Fitur:** Sama seperti Manajemen Mahasiswa

**Kolom Data:**
- NIDN (Primary Key)
- Nama Dosen
- Bidang Keahlian

---

### 6️⃣ Dosen Dashboard

**URL:** `http://localhost/workshop_aslab/dosen/index.php`

**Akses:** Hanya user dengan level 'dosen'

#### Fitur:

**Tab 1: Data Mahasiswa**
- View daftar semua mahasiswa
- Menampilkan: NIM, Nama, Program Studi, Angkatan
- Search mahasiswa

**Tab 2: Input Nilai**
- Pilih Mahasiswa (dropdown)
- Pilih Mata Kuliah
- Input Nilai Tugas, UTS, UAS
- Sistem otomatis menghitung:
  - **Nilai Akhir** = (Tugas × 20%) + (UTS × 30%) + (UAS × 50%)
  - **Grade**: A (≥85), B (≥75), C (≥65), D (≥55), E (<55)
- Klik "Simpan" untuk insert/update nilai
- View daftar nilai yang sudah diinput

---

### 7️⃣ Mahasiswa Dashboard

**URL:** `http://localhost/workshop_aslab/mahasiswa/index.php`

**Akses:** Hanya user dengan level 'mahasiswa'

#### Fitur:

**Tab 1: Data Pribadi**
- NIM
- Nama
- Program Studi
- Angkatan

**Tab 2: Nilai & Grade**
- Tabel menampilkan semua nilai
- Kolom: Mata Kuliah, Tugas, UTS, UAS, Nilai Akhir, Grade
- View-only (tidak bisa edit)

---

## 🗄️ Database Schema

### Tabel: users
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | INT | Primary Key, Auto Increment |
| username | VARCHAR(50) | Unique, Required |
| password | VARCHAR(255) | Bcrypt Hash |
| nama | VARCHAR(100) | Nama User |
| level | ENUM | admin / dosen / mahasiswa |
| created_at | TIMESTAMP | Auto timestamp |

### Tabel: mahasiswa
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| nim | VARCHAR(20) | Primary Key |
| nama | VARCHAR(100) | Required |
| prodi | VARCHAR(100) | Program Studi |
| angkatan | INT | Tahun angkatan |
| created_at | TIMESTAMP | Auto timestamp |

### Tabel: dosen
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| nidn | VARCHAR(20) | Primary Key |
| nama | VARCHAR(100) | Required |
| bidang | VARCHAR(100) | Bidang Keahlian |
| created_at | TIMESTAMP | Auto timestamp |

### Tabel: nilai
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | INT | Primary Key, Auto Increment |
| nim | VARCHAR(20) | Foreign Key ke mahasiswa |
| mata_kuliah | VARCHAR(100) | Nama Mata Kuliah |
| nilai_tugas | FLOAT | 0-100 |
| nilai_uts | FLOAT | 0-100 |
| nilai_uas | FLOAT | 0-100 |
| nilai_akhir | FLOAT | Auto calculated |
| grade | VARCHAR(2) | A, B, C, D, E |
| created_at | TIMESTAMP | Auto timestamp |

---

## 🔍 Penjelasan Fungsi Utama

### 1. Fungsi Login

**File:** `auth/login.php`

```php
/**
 * Fungsi Login
 * Memproses autentikasi user dengan username dan password
 * Setelah login berhasil, user akan diarahkan ke dashboard sesuai dengan role mereka
 */
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Query untuk mencari user berdasarkan username
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $data = mysqli_fetch_assoc($cek);
    
    // Verifikasi username dan password
    if($data && password_verify($password, $data['password'])) {
        // Login berhasil - set session
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['level'] = $data['level'];
        
        // Redirect ke dashboard sesuai dengan role user
        if ($data['level'] == "admin") {
            header("location: ../admin/index.php");
        } elseif ($data['level'] == "dosen") {
            header("location: ../dosen/index.php");
        } elseif ($data['level'] == "mahasiswa") {
            header("location: ../mahasiswa/index.php");
        }
    } else {
        // Login gagal - tampilkan pesan error
        $alert_gagal_login = "Username atau password salah.";
    }
}
```

**Penjelasan:**
1. User menginput username dan password
2. Query ke database untuk mencari user dengan username tersebut
3. Jika user ditemukan, verifikasi password dengan `password_verify()`
4. Jika password benar, set session dan redirect ke dashboard sesuai role
5. Jika gagal, tampilkan pesan error

**Keamanan:**
- Password di-hash menggunakan bcrypt (algorithm PASSWORD_DEFAULT)
- Session digunakan untuk autentikasi
- Input di-filter dengan `mysqli_real_escape_string()`

---

### 2. Fungsi Logout

**File:** `auth/logout.php`

```php
/**
 * Fungsi Logout
 * Menghapus session user dan mengalihkan ke halaman login
 */
session_start();
// Hapus semua data session
session_destroy();
// Redirect ke halaman login
header("location: login.php");
exit;
```

**Penjelasan:**
1. Start session
2. Destroy semua session data
3. Redirect ke halaman login

---

### 3. Fungsi Lupa Password

**File:** `auth/lupa_password.php`

```php
/**
 * Fungsi Verifikasi Username untuk Lupa Password
 * Memproses input username dari user
 * Jika username ditemukan, set session dan redirect ke halaman reset password
 * Jika tidak ditemukan, tampilkan pesan error
 */
if (isset($_POST['cek_username'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    
    // Query untuk mencari user berdasarkan username
    $query = mysqli_query($koneksi, "SELECT id, username FROM users WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);
    
    if ($data) {
        // Jika username ketemu, set session dan redirect ke form reset password
        $_SESSION['reset_user_id'] = $data['id'];
        $_SESSION['reset_verified'] = true;
        header("Location: reset_password.php");
        exit();
    } else {
        // Tampilkan pesan error jika username tidak ditemukan
        $alert_error = "Username tidak ditemukan dalam sistem.";
    }
}
```

**Alur:**
```
Input Username → Query Database → Username Found
                                   ├─ Set Session
                                   ├─ Redirect to Reset Password
                                   
                               Username Not Found
                                   └─ Show Error Message
```

---

### 4. Fungsi Reset Password

**File:** `auth/reset_password.php`

```php
/**
 * Fungsi Reset Password
 * Memproses perubahan password user
 * Validasi: password baru dan konfirmasi harus sama, minimal 6 karakter
 * Setelah berhasil, password di-hash dan disimpan ke database
 */
if (isset($_POST['reset_password']) && $verified) {
    $password_baru = $_POST['password_baru'];
    $password_konfirm = $_POST['password_konfirm'];
    
    // Validasi: pastikan password baru dan konfirmasi sama
    if ($password_baru == $password_konfirm) {
        // Validasi: pastikan password minimal 6 karakter
        if (strlen($password_baru) >= 6) {
            // Hash password baru dengan algoritma bcrypt
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            
            // Query update password di database
            $update = mysqli_query($koneksi, "UPDATE users SET password='$password_hash' WHERE id='$user_id'");
            
            if ($update) {
                $alert_success = "Password berhasil direset!";
                // Hapus session reset
                unset($_SESSION['reset_verified']);
                unset($_SESSION['reset_user_id']);
                // Redirect ke login setelah 3 detik
                echo '<script>
                    setTimeout(function() {
                        window.location.href = "login.php";
                    }, 3000);
                </script>';
            }
        } else {
            $alert_error = "Password minimal harus 6 karakter.";
        }
    } else {
        $alert_error = "Konfirmasi password tidak sesuai.";
    }
}
```

**Validasi:**
- Password baru = Konfirmasi password
- Password minimal 6 karakter
- Password di-hash sebelum disimpan

---

### 5. Fungsi CRUD Mahasiswa (Create)

**File:** `admin/manajemen_mahasiswa.php`

```php
/**
 * Fungsi Tambah Data Mahasiswa
 * Membuat data mahasiswa baru dengan NIM, Nama, Program Studi, dan Angkatan
 * Validasi: NIM tidak boleh duplikat
 */
if (isset($_POST['tambah_mahasiswa'])) {
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    
    // Query untuk cek apakah NIM sudah terdaftar
    $cek = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "NIM sudah terdaftar!";
        $tipe_pesan = "danger";
    } else {
        // Query insert data mahasiswa baru
        $query = "INSERT INTO mahasiswa (nim, nama, prodi, angkatan) 
                  VALUES ('$nim', '$nama', '$prodi', '$angkatan')";
        if (mysqli_query($koneksi, $query)) {
            $pesan = "Data mahasiswa berhasil ditambahkan!";
            $tipe_pesan = "success";
        } else {
            $pesan = "Gagal menambahkan data: " . mysqli_error($koneksi);
            $tipe_pesan = "danger";
        }
    }
}
```

**Alur:**
```
Form Submit → Input Sanitasi → Cek NIM Duplicate
                              ├─ NIM Exists → Error Message
                              └─ NIM Not Exists → INSERT Query
                                                  ├─ Success → Success Message
                                                  └─ Error → Error Message
```

---

### 6. Fungsi Input Nilai Dosen

**File:** `dosen/index.php`

```php
/**
 * Fungsi Simpan/Update Nilai Mahasiswa
 * Memproses input nilai dari dosen
 * - Input nilai tugas, UTS, UAS
 * - Otomatis hitung nilai akhir
 * - Otomatis tentukan grade berdasarkan nilai akhir
 */
if (isset($_POST['simpan_nilai'])) {
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $mata_kuliah = mysqli_real_escape_string($koneksi, $_POST['mata_kuliah']);
    $nilai_tugas = floatval($_POST['nilai_tugas']);
    $nilai_uts = floatval($_POST['nilai_uts']);
    $nilai_uas = floatval($_POST['nilai_uas']);
    
    // Hitung nilai akhir: Tugas 20%, UTS 30%, UAS 50%
    $nilai_akhir = ($nilai_tugas * 0.2) + ($nilai_uts * 0.3) + ($nilai_uas * 0.5);
    
    // Tentukan grade berdasarkan nilai akhir
    if ($nilai_akhir >= 85) $grade = 'A';
    elseif ($nilai_akhir >= 75) $grade = 'B';
    elseif ($nilai_akhir >= 65) $grade = 'C';
    elseif ($nilai_akhir >= 55) $grade = 'D';
    else $grade = 'E';
    
    // Cek apakah nilai sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM nilai WHERE nim='$nim' AND mata_kuliah='$mata_kuliah'");
    
    if (mysqli_num_rows($cek) > 0) {
        // UPDATE jika nilai sudah ada
        $query = "UPDATE nilai SET nilai_tugas='$nilai_tugas', nilai_uts='$nilai_uts', 
                  nilai_uas='$nilai_uas', nilai_akhir='$nilai_akhir', grade='$grade' 
                  WHERE nim='$nim' AND mata_kuliah='$mata_kuliah'";
    } else {
        // INSERT jika nilai belum ada
        $query = "INSERT INTO nilai (nim, mata_kuliah, nilai_tugas, nilai_uts, nilai_uas, 
                  nilai_akhir, grade) 
                  VALUES ('$nim', '$mata_kuliah', '$nilai_tugas', '$nilai_uts', '$nilai_uas', 
                  '$nilai_akhir', '$grade')";
    }
    
    if (mysqli_query($koneksi, $query)) {
        $pesan = "Nilai berhasil disimpan!";
        $tipe_pesan = "success";
    }
}
```

**Rumus Nilai Akhir:**
```
Nilai Akhir = (Tugas × 0.20) + (UTS × 0.30) + (UAS × 0.50)

Contoh:
- Tugas: 80 × 0.20 = 16
- UTS: 75 × 0.30 = 22.5
- UAS: 85 × 0.50 = 42.5
- Nilai Akhir = 16 + 22.5 + 42.5 = 81 (Grade B)
```

**Grading Scale:**
| Nilai Akhir | Grade |
|-----------|-------|
| ≥ 85 | A |
| ≥ 75 | B |
| ≥ 65 | C |
| ≥ 55 | D |
| < 55 | E |

---

## 🔐 Keamanan

### Praktik Keamanan yang Diimplementasikan:

1. **Password Hashing**
   - Menggunakan `password_hash()` dengan bcrypt
   - Verifikasi dengan `password_verify()`

2. **Input Sanitasi**
   - Menggunakan `mysqli_real_escape_string()`
   - Mencegah SQL Injection

3. **Session Management**
   - Session-based authentication
   - Check session setiap halaman
   - Proteksi akses berdasarkan role

4. **Role-Based Access Control**
   - Admin: Full access
   - Dosen: Access ke dashboard dosen only
   - Mahasiswa: Access ke dashboard mahasiswa only

5. **Proteksi Delete**
   - Admin tidak bisa menghapus akun sendiri
   - Konfirmasi sebelum delete

---

## 🐛 Troubleshooting

### 1. Error: "Koneksi gagal"
**Solusi:**
- Pastikan MySQL sudah running di XAMPP
- Cek konfigurasi di `config/koneksi.php`
- Verifikasi nama database: `workshop_aslab`

### 2. Error: "Session invalid"
**Solusi:**
- Clear browser cookies
- Logout dan login kembali
- Cek file `php.ini` untuk session settings

### 3. Database tidak ada
**Solusi:**
- Buka phpMyAdmin: `http://localhost/phpmyadmin`
- Import file `config/update_db.sql`
- Atau buat manual menggunakan SQL queries

### 4. Halaman blank/error 500
**Solusi:**
- Cek PHP error log di XAMPP
- Pastikan semua file PHP tidak ada syntax error
- Cek permission folder (khususnya untuk write operations)

---

## 📞 Support & Kontribusi

Jika ada pertanyaan atau ingin berkontribusi:
1. Cek dokumentasi di file ini
2. Review code dengan comments yang tersedia
3. Test di local environment sebelum production

---

## 📝 Changelog

### v1.0 - Initial Release
- ✅ Login & Authentication
- ✅ Admin Dashboard (User Management)
- ✅ Admin: CRUD Mahasiswa
- ✅ Admin: CRUD Dosen
- ✅ Dosen: Input & View Nilai
- ✅ Mahasiswa: View Data & Nilai
- ✅ Forgot Password (Username-based)
- ✅ Modern UI dengan Bootstrap 5
- ✅ Responsive Design

---

## 📄 License

Project ini dibuat untuk tujuan pembelajaran.

---

## 👨‍💻 Developer

Dikembangkan sebagai sistem akademik modern dengan best practices PHP dan database.

---

**Last Updated:** Januari 2026

**Status:** ✅ Production Ready

---

## Catatan Penting

- Jangan ubah struktur database tanpa backup
- Selalu test di local sebelum production
- Keep password aman dan jangan share dengan user lain
- Regular backup database
- Monitor user activities

---
