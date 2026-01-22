<?php

include '../config/koneksi.php';
session_start();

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
			exit;
		} elseif ($data['level'] == "dosen") {
			header("location: ../dosen/index.php");
			exit;
		} elseif ($data['level'] == "mahasiswa") {
			header("location: ../mahasiswa/index.php");
			exit;
		}
	} else {
		// Login gagal - tampilkan pesan error
		$alert_gagal_login =  "Username atau password salah.";
	}
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Halaman Login | Sistem Informasi Akademik</title>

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
	</style>

</head>


<body>
	<div class="card p-4" style="width: 350px">
		<h4 class="text-center mb-3 text-primary">Login Sistem</h4>
		<?php
		if (isset($alert_gagal_login)) {
			echo '<div class="alert alert-danger" role="alert">' . $alert_gagal_login . '</div>';
		}
		?>

		<form action="" method="post">
			<div class="mb-3">
				<label for="" class="form-tabel">Username</label>
				<input type="text" name="username" class="form-control" required>
			</div>
			<div class="mb-3">
				<label for="" class="form-tabel">Password</label>
				<input type="password" name="password" class="form-control" required>
			</div>
			<button type="submit" name="login" class="btn btn-primary w-100">Login</button>
		</form>

		<div class="mt-3 text-center">
			<a href="lupa_password.php" class="text-decoration-none">Lupa Password?</a>
		</div>

	</div>
</body>

</html>