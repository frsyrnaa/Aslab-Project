<?php

include '../config/koneksi.php';
session_start();

$alert_error = "";
$alert_success = "";
$step = 1; // Step 1: Input Username, Step 2: Input NIM
$username_found = false;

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

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Lupa Password | Sistem Informasi Akademik</title>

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

		.form-control:disabled {
			background-color: #f5f5f5;
			color: #666;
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

		.step-indicator {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 30px;
			position: relative;
		}

		.step {
			flex: 1;
			text-align: center;
			position: relative;
			z-index: 2;
		}

		.step-number {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 40px;
			height: 40px;
			border-radius: 50%;
			background: #e0e0e0;
			color: #666;
			font-weight: 700;
			margin-bottom: 5px;
			transition: all 0.3s;
		}

		.step.active .step-number {
			background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
			color: white;
			box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
		}

		.step p {
			font-size: 0.85rem;
			margin: 0;
			color: #666;
		}

		.step.active p {
			color: var(--primary);
			font-weight: 600;
		}

		.back-btn {
			text-decoration: none;
			color: #667eea;
			font-weight: 600;
			display: inline-flex;
			align-items: center;
			gap: 5px;
			margin-top: 15px;
			transition: all 0.3s;
		}

		.back-btn:hover {
			color: #764ba2;
			gap: 10px;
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

	</style>

</head>

<body>
	<div class="card">
		<div class="card-header">
			<h4><i class="bi bi-lock-fill me-2"></i>Lupa Password</h4>
			<p>Masukkan username untuk reset password</p>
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

			<form action="" method="post">
				<div class="info-text">
					<i class="bi bi-info-circle me-1"></i>
					Masukkan username Anda untuk mulai reset password.
				</div>

				<div class="mb-3">
					<label for="username" class="form-label">
						<i class="bi bi-person me-1"></i>Username
					</label>
					<input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username Anda" required autofocus>
				</div>

				<button type="submit" name="cek_username" class="btn btn-primary">
					<i class="bi bi-arrow-right me-2"></i>Lanjutkan
				</button>

				<div class="login-link">
					<a href="login.php"><i class="bi bi-arrow-left me-1"></i>Kembali ke Login</a>
				</div>
			</form>

		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
