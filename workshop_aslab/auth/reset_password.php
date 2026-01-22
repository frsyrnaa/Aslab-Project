<?php

include '../config/koneksi.php';
session_start();

$alert_error = "";
$alert_success = "";
$verified = false;
$user_id = null;

/**
 * Fungsi Verifikasi Session Reset
 * Mengecek apakah user sudah terverifikasi dari halaman lupa_password.php
 * Jika verifikasi berhasil, user dapat melanjutkan reset password
 */
if (isset($_SESSION['reset_verified']) && isset($_SESSION['reset_user_id'])) {
	$verified = true;
	$user_id = $_SESSION['reset_user_id'];
} else {
	$alert_error = "Akses tidak valid. Silakan mulai dari halaman Lupa Password.";
}

/**
 * Fungsi Reset Password
 * Memproses perubahan password user
 * Validasi: password baru dan konfirmasi harus sama, minimal 6 karakter
 * Setelah berhasil, password di-hash dan disimpan ke database
 * Session akan dihapus dan user akan di-redirect ke login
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
				$alert_success = "Password berhasil direset! Silakan login dengan password baru Anda.";
				
				// Hapus semua session reset
				unset($_SESSION['reset_verified']);
				unset($_SESSION['reset_user_id']);
				unset($_SESSION['reset_username']);
				unset($_SESSION['reset_level']);
				
				// Redirect ke login setelah 3 detik
				echo '<script>
					setTimeout(function() {
						window.location.href = "login.php";
					}, 3000);
				</script>';
				
				$verified = false;
			} else {
				$alert_error = "Gagal mengupdate password. Silakan coba lagi.";
			}
		} else {
			$alert_error = "Password minimal harus 6 karakter.";
		}
	} else {
		$alert_error = "Konfirmasi password tidak sesuai.";
	}
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Reset Password | Sistem Informasi Akademik</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

	<style>
		:root {
			--primary: #667eea;
			--secondary: #764ba2;
		}

		body {
			background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
			height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
		}

		.card {
			border-radius: 20px;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
			border: none;
			width: 100%;
			max-width: 420px;
		}

		.card-header {
			background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
			border-radius: 20px 20px 0 0 !important;
			color: white;
			padding: 30px;
			text-align: center;
			border: none;
		}

		.card-header h4 {
			margin: 0;
			font-weight: 700;
			font-size: 1.8rem;
		}

		.card-header p {
			margin: 10px 0 0 0;
			opacity: 0.9;
		}

		.card-body {
			padding: 30px;
		}

		.form-label {
			font-weight: 600;
			color: #333;
			margin-bottom: 8px;
		}

		.form-control {
			border-radius: 10px;
			border: 2px solid #e0e0e0;
			padding: 12px 15px;
			transition: all 0.3s;
		}

		.form-control:focus {
			border-color: var(--primary);
			box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
		}

		.btn-primary {
			background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
			border: none;
			border-radius: 10px;
			padding: 12px;
			font-weight: 600;
			width: 100%;
			transition: all 0.3s;
		}

		.btn-primary:hover {
			background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
			transform: translateY(-2px);
			box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
		}

		.alert {
			border-radius: 10px;
			border: none;
			margin-bottom: 20px;
		}

		.login-link {
			text-align: center;
			margin-top: 20px;
		}

		.login-link a {
			color: #667eea;
			text-decoration: none;
			font-weight: 600;
			transition: all 0.3s;
		}

		.login-link a:hover {
			color: #764ba2;
		}

		.info-text {
			background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
			padding: 12px;
			border-radius: 8px;
			font-size: 0.9rem;
			margin-bottom: 20px;
			border-left: 4px solid var(--primary);
		}

		.info-text i {
			color: var(--primary);
		}

		small.text-muted {
			display: block;
			margin-top: 5px;
		}

		.error-box {
			text-align: center;
			padding: 40px 20px;
		}

		.error-box i {
			font-size: 3rem;
			color: var(--primary);
			margin-bottom: 20px;
		}

	</style>

</head>

<body>
	<div class="card">
		<div class="card-header">
			<h4><i class="bi bi-key-fill me-2"></i>Reset Password</h4>
			<p>Atur password baru Anda</p>
		</div>

		<div class="card-body">

			<?php
			if ($alert_error) {
				echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
					<i class="bi bi-exclamation-circle me-2"></i>' . $alert_error . '
					<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
				</div>';
			}
			if ($alert_success) {
				echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
					<i class="bi bi-check-circle me-2"></i>' . $alert_success . '
					<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
				</div>';
			}
			?>

			<?php if ($verified) { ?>
				<form action="" method="post">
					<div class="info-text">
						<i class="bi bi-info-circle me-1"></i>
						Masukkan password baru Anda. Gunakan password yang kuat dan mudah diingat.
					</div>

					<div class="mb-3">
						<label for="password_baru" class="form-label">
							<i class="bi bi-lock me-1"></i>Password Baru
						</label>
						<input type="password" id="password_baru" name="password_baru" class="form-control" placeholder="Masukkan password baru" required minlength="6" autofocus>
						<small class="text-muted">Minimal 6 karakter</small>
					</div>

					<div class="mb-3">
						<label for="password_konfirm" class="form-label">
							<i class="bi bi-lock me-1"></i>Konfirmasi Password
						</label>
						<input type="password" id="password_konfirm" name="password_konfirm" class="form-control" placeholder="Konfirmasi password baru" required minlength="6">
						<small class="text-muted">Pastikan password sama dengan di atas</small>
					</div>

					<button type="submit" name="reset_password" class="btn btn-primary">
						<i class="bi bi-check-circle me-2"></i>Reset Password
					</button>

					<div class="login-link">
						<a href="login.php"><i class="bi bi-arrow-left me-1"></i>Kembali ke Login</a>
					</div>
				</form>
			<?php } else { ?>
				<div class="error-box">
					<i class="bi bi-exclamation-triangle"></i>
					<h5 class="mt-3">Akses Tidak Valid</h5>
					<p class="text-muted mt-2">Silakan mulai dari halaman Lupa Password untuk mereset password Anda.</p>
					<a href="lupa_password.php" class="btn btn-primary mt-3">
						<i class="bi bi-arrow-left me-2"></i>Lupa Password
					</a>
					<a href="login.php" class="btn btn-outline-primary mt-3 ms-2">
						<i class="bi bi-arrow-left me-2"></i>Kembali ke Login
					</a>
				</div>
			<?php } ?>

		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
