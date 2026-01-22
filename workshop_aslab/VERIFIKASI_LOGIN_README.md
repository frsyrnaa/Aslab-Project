# Dokumentasi Fitur Keamanan Login - Reset Password

## Fitur yang Ditambahkan

### 1. Lupa Password ("Lupa Password?")
- Link di halaman login untuk reset password
- User input email mereka
- Sistem generate token reset yang aman
- Token dikirim via email (dengan link untuk reset)
- Token berlaku selama 1 jam

### 2. Reset Password (3 Tahap)

**Tahap 1: Kirim Email Reset (lupa_password.php)**
- User input email
- Sistem cek apakah email terdaftar
- Generate token 64 karakter (random bytes)
- Simpan token ter-hash di database
- Kirim link reset via email

**Tahap 2: Verifikasi Token (reset_password.php)**
- User klik link dari email
- Sistem verifikasi token dan expiry time
- Tampilkan form untuk input password baru jika token valid
- Tolak akses jika token expired atau tidak valid

**Tahap 3: Update Password**
- User input password baru (2x untuk konfirmasi)
- Hash password dan simpan ke database
- Clear token dari database
- User bisa login dengan password baru

## Setup Database

Jalankan query ini di phpMyAdmin atau MySQL:

```sql
-- Tambahkan kolom untuk reset password
ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN reset_token_expiry INT NULL;
```

Pastikan kolom `email` sudah ada di tabel users. Jika belum:
```sql
ALTER TABLE users ADD COLUMN email VARCHAR(255) NOT NULL AFTER username;
```

## File-file yang Dibuat

1. **auth/lupa_password.php** - Form input email untuk reset password
2. **auth/reset_password.php** - Verifikasi token dan form reset password baru
3. **config/update_db.sql** - Script SQL untuk update database

## Fitur Keamanan

- ✅ **Token Hashing** - Token tidak disimpan plain text
- ✅ **Expiry Time** - Token berlaku 1 jam
- ✅ **Random Token** - Generated dengan random_bytes() untuk keamanan
- ✅ **Email Verification** - Hanya user pemilik email yang bisa reset
- ✅ **Password Validation** - Minimal 6 karakter, konfirmasi password

## Testing Mode

Debug token ditampilkan untuk testing. Hapus di production:

```php
if (isset($_SESSION['debug_reset_token'])) {
    echo '<div class="alert alert-warning">Token: ' . $_SESSION['debug_reset_token'] . '</div>';
}
```

## Mengirim Email Actual

Untuk production, uncomment code ini di lupa_password.php:

```php
mail($email, $subject, $message, $headers);
```

Atau gunakan PHPMailer untuk lebih reliable:

```php
use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'your-email@gmail.com';
$mail->Password = 'your-password';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->addAddress($email);
$mail->Subject = $subject;
$mail->Body = $message;
$mail->isHTML(true);
$mail->send();
```

## Alur Lengkap

```
1. User klik "Lupa Password?" di halaman login
   ↓
2. Input email → Sistem kirim email dengan reset link
   ↓
3. User klik link dari email
   ↓
4. Sistem verifikasi token
   ↓
5. User input password baru (2x)
   ↓
6. Password di-hash dan disimpan
   ↓
7. User bisa login dengan password baru
```

## Tips Security

- Update Domain URL di lupa_password.php untuk production
- Set timezone yang benar untuk expire time calculation
- Pertimbangkan rate limiting untuk prevent brute force
- Clear token setelah berhasil reset
- Log aktivitas reset password untuk audit trail

