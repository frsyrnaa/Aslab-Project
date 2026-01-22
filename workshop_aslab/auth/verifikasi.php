<?php

include '../config/koneksi.php';
session_start();

// Cek apakah user sudah di tahap verifikasi
if (!isset($_SESSION['temp_login'])) {
	header("location: login.php");
	exit;
}

$alert_error = "";
$alert_success = "";

if (isset($_POST['verifikasi'])) {
	$otp_input = $_POST['otp'];
	$user_id = $_SESSION['user_id'];
	$username = $_SESSION['username'];

	// Ambil data user dari database
	$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$user_id'");
	$data = mysqli_fetch_assoc($cek);

	// Cek OTP dan timestamp (valid 10 menit = 600 detik)
	if ($data && password_verify($otp_input, $data['otp'])) {
		$current_time = time();
		$otp_age = $current_time - $data['otp_timestamp'];

		if ($otp_age <= 600) {
			// OTP valid dan belum expired
			// Clear OTP dari database
			$clear_otp = mysqli_query($koneksi, "UPDATE users SET otp=NULL, otp_timestamp=NULL WHERE id='$user_id'");

			// Setup session login yang sebenarnya
			unset($_SESSION['temp_login']);
			unset($_SESSION['debug_otp']);

			// Redirect berdasarkan level user
			if ($_SESSION['level'] == "admin") {
				header("location: ../admin/index.php");
				exit;
			} elseif ($_SESSION['level'] == "dosen") {
				header("location: ../dosen/index.php");
				exit;
			} elseif ($_SESSION['level'] == "mahasiswa") {
				header("location: ../mahasiswa/index.php");
				exit;
			}
		} else {
			// OTP expired
			$alert_error = "Kode verifikasi sudah expired. Silakan login kembali.";
			session_destroy();
			header("location: login.php");
			exit;
		}
	} else {
		$alert_error = "Kode verifikasi salah.";
	}
}

// Cek timeout verifikasi (15 menit)
if (isset($_SESSION['temp_login'])) {
	if (time() - $_SESSION['login_time'] > 900) {
		$alert_error = "Sesi verifikasi sudah expired. Silakan login kembali.";
		session_destroy();
		header("location: login.php");
		exit;
	}
}
$_SESSION['login_time'] = time();

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Verifikasi Login | Sistem Informasi Akademik</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

	<style>
		body {
			background: linear-gradient(135deg, #3B82F6, #60A5FA);
			height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
		}

		.card {
			border-radius: 20px;
			box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
		}

		.otp-input {
			text-align: center;
			font-size: 24px;
			letter-spacing: 10px;
			font-weight: bold;
			height: 50px;
		}
	</style>

</head>

<body>
	<div class="card p-4" style="width: 400px">
		<h4 class="text-center mb-1 text-primary">Verifikasi Login</h4>
		<p class="text-center text-muted small mb-3">Masukkan kode verifikasi yang dikirim ke email Anda</p>

		<?php
		if ($alert_error) {
			echo '<div class="alert alert-danger" role="alert">' . $alert_error . '</div>';
		}
		if ($alert_success) {
			echo '<div class="alert alert-success" role="alert">' . $alert_success . '</div>';
		}
		// Tampilkan OTP untuk testing (hapus di production)
		if (isset($_SESSION['debug_otp'])) {
			echo '<div class="alert alert-warning" role="alert"><strong>DEBUG MODE:</strong> Kode Anda: <strong>' . $_SESSION['debug_otp'] . '</strong></div>';
		}
		?>

		<form action="" method="post">
			<div class="mb-3">
				<label for="otp" class="form-label">Kode Verifikasi (6 digit)</label>
				<input type="text" id="otp" name="otp" class="form-control otp-input" placeholder="000000" maxlength="6" inputmode="numeric" required>
			</div>

			<button type="submit" name="verifikasi" class="btn btn-primary w-100">Verifikasi</button>

			<div class="mt-3 text-center">
				<a href="login.php" class="text-decoration-none small">Kembali ke Login</a>
			</div>
		</form>

		<hr>
		<p class="text-center text-muted small">Email: <?php echo $_SESSION['email']; ?></p>
	</div>
</body>

</html>
