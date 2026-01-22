# Dokumentasi Sistem CRUD Data Mahasiswa & Dosen

## Ringkasan Fitur

Sistem ini memiliki 3 role dengan permission berbeda:

### 1. **ADMIN** - Manajemen Penuh
- ✅ CRUD Data Mahasiswa (Create, Read, Update, Delete)
- ✅ CRUD Data Dosen (Create, Read, Update, Delete)
- ✅ CRUD Data User/Akun

**File:**
- `admin/index.php` - Manajemen User/Akun
- `admin/manajemen_mahasiswa.php` - CRUD Data Mahasiswa
- `admin/manajemen_dosen.php` - CRUD Data Dosen

### 2. **DOSEN** - View Data & Input Nilai
- ✅ Lihat daftar mahasiswa
- ✅ Input nilai mahasiswa
- ✅ Lihat data pribadi (hanya view)
- ❌ Tidak bisa edit/hapus data

**File:**
- `dosen/index.php` - Dashboard dengan 2 tab:
  - Tab 1: Lihat daftar mahasiswa
  - Tab 2: Input nilai mahasiswa

**Perhitungan Nilai:**
- Nilai Akhir = (Tugas × 20%) + (UTS × 30%) + (UAS × 50%)
- Grade otomatis dihitung:
  - A: 85-100
  - B: 75-84
  - C: 65-74
  - D: 55-64
  - E: 0-54

### 3. **MAHASISWA** - View Only
- ✅ Lihat data pribadi
- ✅ Lihat nilai mereka sendiri
- ❌ Tidak bisa edit/hapus data

**File:**
- `mahasiswa/index.php` - Dashboard dengan 2 section:
  - Data Pribadi (NIM, Nama, Email, Program Studi, Angkatan)
  - Data Nilai (jika ada)

## Setup Database

Jalankan script SQL berikut di phpMyAdmin:

```sql
-- Update tabel mahasiswa
ALTER TABLE mahasiswa ADD COLUMN email VARCHAR(255) NULL AFTER nama;

-- Update tabel dosen  
ALTER TABLE dosen ADD COLUMN email VARCHAR(255) NULL AFTER nama;
ALTER TABLE dosen ADD COLUMN bidang VARCHAR(255) NULL AFTER email;

-- Buat tabel nilai
CREATE TABLE IF NOT EXISTS nilai (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20) NOT NULL,
  mata_kuliah VARCHAR(255) NOT NULL,
  nilai_tugas DECIMAL(5,2) NOT NULL DEFAULT 0,
  nilai_uts DECIMAL(5,2) NOT NULL DEFAULT 0,
  nilai_uas DECIMAL(5,2) NOT NULL DEFAULT 0,
  nilai_akhir DECIMAL(5,2) NOT NULL DEFAULT 0,
  grade VARCHAR(2) NOT NULL DEFAULT 'E',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY unique_nilai (nim, mata_kuliah),
  FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE
);
```

## File-file yang Dibuat/Dimodifikasi

### File Baru:
1. **admin/manajemen_mahasiswa.php**
   - Form tambah mahasiswa
   - Tabel daftar mahasiswa
   - Edit data mahasiswa (modal)
   - Hapus data mahasiswa
   - Search/filter

2. **admin/manajemen_dosen.php**
   - Form tambah dosen
   - Tabel daftar dosen
   - Edit data dosen (modal)
   - Hapus data dosen
   - Search/filter

### File Dimodifikasi:
1. **admin/index.php**
   - Tambah link ke manajemen mahasiswa dan dosen

2. **mahasiswa/index.php**
   - Ganti dari CRUD ke view-only
   - Tampilkan data pribadi
   - Tampilkan data nilai

3. **dosen/index.php**
   - Ganti dari CRUD ke dashboard
   - Tab 1: Lihat daftar mahasiswa
   - Tab 2: Input nilai mahasiswa

4. **index.php**
   - Auto redirect ke dashboard sesuai role

## Fitur Tambahan

### Search/Filter
- Admin: Search mahasiswa & dosen (NIM, Nama, Prodi/Bidang)
- Dosen: Search mahasiswa (NIM, Nama)

### Validasi
- Cek NIM/NIDN duplikat saat menambah
- Minimal 6 karakter password
- Email format validation
- Nilai 0-100

### UI/UX
- Bootstrap 5 responsive design
- Modal untuk add/edit
- Badge untuk status
- Icons dari Bootstrap Icons
- Alert messages untuk feedback

## Alur Penggunaan

### Admin:
1. Login → Admin Dashboard
2. Klik "Data Mahasiswa" → Lihat/Tambah/Edit/Hapus Mahasiswa
3. Klik "Data Dosen" → Lihat/Tambah/Edit/Hapus Dosen
4. Tab "Manajemen User" → Lihat/Tambah/Edit/Hapus User

### Dosen:
1. Login → Dosen Dashboard
2. Tab "Data Mahasiswa" → Lihat daftar mahasiswa
3. Klik "Input Nilai" → Pilih mahasiswa & isi nilai
4. Nilai akhir otomatis dihitung

### Mahasiswa:
1. Login → Mahasiswa Dashboard
2. Lihat data pribadi
3. Lihat nilai mereka (jika sudah diinput dosen)

## Testing

Untuk testing, buat data seperti ini:

### User untuk testing:
- Username: admin | Password: admin123 | Level: admin
- Username: dosen | Password: dosen123 | Level: dosen
- Username: mhs | Password: mhs123 | Level: mahasiswa

### Mahasiswa:
- NIM: 001 | Nama: Budi Santoso | Prodi: Teknik Informatika | Angkatan: 2023
- NIM: 002 | Nama: Siti Nurhaliza | Prodi: Sistem Informasi | Angkatan: 2023

### Dosen:
- NIDN: 1234567890 | Nama: Dr. Ahmad Wijaya | Bidang: Pemrograman

## Tips Security

1. Enkripsi password dengan password_hash()
2. Gunakan prepared statements untuk prevent SQL injection
3. Validate dan sanitize semua input
4. Gunakan htmlspecialchars() untuk output
5. Implementasi session timeout
6. Log semua aktivitas penting (optional)

## Troubleshooting

### Error: Table nilai doesn't exist
- Jalankan query CREATE TABLE nilai dari update_db.sql

### Error: Column doesn't exist
- Pastikan semua query ALTER TABLE sudah dijalankan

### Permission error
- Cek $_SESSION['level'] di setiap halaman
- Pastikan role sesuai saat login

### Data tidak muncul
- Cek koneksi database di config/koneksi.php
- Pastikan tabel sudah punya data
- Refresh halaman atau clear browser cache
