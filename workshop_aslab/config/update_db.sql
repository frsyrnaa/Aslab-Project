-- Jalankan query ini untuk update struktur database

-- Update tabel mahasiswa
ALTER TABLE mahasiswa ADD COLUMN email VARCHAR(255) NULL AFTER nama;

-- Update tabel dosen
ALTER TABLE dosen ADD COLUMN email VARCHAR(255) NULL AFTER nama;
ALTER TABLE dosen ADD COLUMN bidang VARCHAR(255) NULL AFTER email;

-- Buat tabel nilai jika belum ada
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

-- Pastikan kolom reset_token dan otp sudah ada di tabel users
ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token_expiry INT NULL;


