<?php

/**
 * FILE: Admin Dashboard - Manajemen User
 * Halaman untuk admin mengelola user (CRUD operations)
 * Akses: Hanya user dengan level 'admin'
 */
session_start();
include '../config/koneksi.php';

/**
 * Fungsi Cek Login
 * Memastikan user sudah login sebelum akses halaman admin
 */
if (!isset($_SESSION['username'])) {
	header("location: ../auth/login.php");
	exit();
}

/**
 * Fungsi Cek Level Admin
 * Memastikan hanya user dengan level 'admin' yang dapat mengakses halaman ini
 */
if ($_SESSION['level'] != 'admin') {
	header("location: ../index.php");
	exit();
}

$pesan = '';
$tipe_pesan = '';

/**
 * Fungsi Tambah Data User
 * Membuat user baru dengan username, password, dan level
 * Validasi: Username tidak boleh duplikat
 * Password di-hash menggunakan bcrypt sebelum disimpan
 */
if (isset($_POST['tambah'])) {
	$username = mysqli_real_escape_string($koneksi, $_POST['username']);
	$password = $_POST['password'];
	$level = mysqli_real_escape_string($koneksi, $_POST['level']);

	// Query untuk cek apakah username sudah terdaftar
	$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
	if (mysqli_num_rows($cek) > 0) {
		$pesan = "Username sudah terdaftar!";
		$tipe_pesan = "danger";
	} else {
		// Hash password menggunakan bcrypt
		$password_hash = password_hash($password, PASSWORD_DEFAULT);
		$query = "INSERT INTO users (username, password, level) VALUES ('$username', '$password_hash', '$level')";
		if (mysqli_query($koneksi, $query)) {
			$pesan = "User berhasil ditambahkan!";
			$tipe_pesan = "success";
		} else {
			$pesan = "Gagal menambahkan data: " . mysqli_error($koneksi);
			$tipe_pesan = "danger";
		}
	}
}

/**
 * Fungsi Hapus Data User
 * Menghapus user dari database
 * Proteksi: Tidak dapat menghapus akun sendiri (user yang sedang login)
 */
if (isset($_GET['hapus'])) {
	$id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
	
	// Query untuk cek user yang akan dihapus
	$cek_user = mysqli_query($koneksi, "SELECT username FROM users WHERE id='$id'");
	$user_hapus = mysqli_fetch_assoc($cek_user);
	
	// Proteksi: cegah hapus akun sendiri
	if ($user_hapus && $user_hapus['username'] == $_SESSION['username']) {
		$pesan = "Tidak dapat menghapus akun sendiri!";
		$tipe_pesan = "warning";
	} else {
		// Proses hapus user
		if (mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'")) {
			$pesan = "User berhasil dihapus!";
			$tipe_pesan = "success";
		} else {
			$pesan = "Gagal menghapus data!";
			$tipe_pesan = "danger";
		}
	}
}

// Update Data
if (isset($_POST['update'])) {
	$id = mysqli_real_escape_string($koneksi, $_POST['id']);
	$username = mysqli_real_escape_string($koneksi, $_POST['username']);
	$level = mysqli_real_escape_string($koneksi, $_POST['level']);
	$password = $_POST['password'];

	// Jika password diisi, update password juga
	if (!empty($password)) {
		$password_hash = password_hash($password, PASSWORD_DEFAULT);
		$query = "UPDATE users SET username='$username', password='$password_hash', level='$level' WHERE id='$id'";
	} else {
		$query = "UPDATE users SET username='$username', level='$level' WHERE id='$id'";
	}
	
	if (mysqli_query($koneksi, $query)) {
		$pesan = "User berhasil diupdate!";
		$tipe_pesan = "success";
	} else {
		$pesan = "Gagal mengupdate data: " . mysqli_error($koneksi);
		$tipe_pesan = "danger";
	}
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>Manajemen User | SIA</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<!DOCTYPE html>
<html lang="en">

<head>
	<title>Dashboard Admin | SIA</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
	<style>
		:root {
			--primary: #667eea;
			--secondary: #764ba2;
			--success: #28a745;
			--danger: #dc3545;
			--warning: #ffc107;
			--info: #17a2b8;
			--light: #f8f9fa;
			--dark: #343a40;
		}

		* {
			transition: all 0.3s ease;
		}

		body {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			min-height: 100vh;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
		}

		.navbar {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
			border-bottom: 3px solid rgba(255, 255, 255, 0.1);
		}

		.navbar-brand {
			font-weight: 700;
			font-size: 1.5rem;
			letter-spacing: 1px;
		}

		.container-main {
			padding: 30px 0;
		}

		.stat-card {
			background: white;
			border-radius: 15px;
			padding: 25px;
			margin-bottom: 20px;
			box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
			border-left: 5px solid var(--primary);
			transition: transform 0.3s, box-shadow 0.3s;
		}

		.stat-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
		}

		.stat-card.admin {
			border-left-color: var(--danger);
		}

		.stat-card.dosen {
			border-left-color: var(--success);
		}

		.stat-card.mahasiswa {
			border-left-color: var(--info);
		}

		.stat-card h3 {
			color: #667eea;
			font-weight: 700;
			font-size: 2rem;
		}

		.stat-card p {
			color: #999;
			margin-bottom: 0;
			font-weight: 500;
		}

		.data-container {
			background: white;
			border-radius: 15px;
			box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
			overflow: hidden;
			margin-bottom: 20px;
		}

		.data-header {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			padding: 25px;
			display: flex;
			justify-content: space-between;
			align-items: center;
		}

		.data-header h5 {
			margin: 0;
			font-weight: 700;
			display: flex;
			align-items: center;
			gap: 10px;
		}

		.data-body {
			padding: 25px;
		}

		.table-responsive {
			border-radius: 0;
		}

		.table {
			margin: 0;
			border: none;
		}

		.table thead th {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			border: none;
			font-weight: 600;
			padding: 15px;
		}

		.table tbody tr {
			border-bottom: 1px solid #f0f0f0;
			transition: background-color 0.3s;
		}

		.table tbody tr:hover {
			background-color: #f8f9ff;
		}

		.table tbody td {
			padding: 15px;
			vertical-align: middle;
		}

		.badge-admin {
			background: linear-gradient(135deg, #dc3545, #c82333);
			padding: 8px 12px;
			border-radius: 20px;
			font-weight: 600;
		}

		.badge-dosen {
			background: linear-gradient(135deg, #28a745, #218838);
			padding: 8px 12px;
			border-radius: 20px;
			font-weight: 600;
		}

		.badge-mahasiswa {
			background: linear-gradient(135deg, #007bff, #0056b3);
			padding: 8px 12px;
			border-radius: 20px;
			font-weight: 600;
		}

		.btn-action {
			padding: 8px 12px;
			font-size: 0.85rem;
			border-radius: 8px;
			margin-right: 5px;
			transition: all 0.3s;
		}

		.btn-action:hover {
			transform: scale(1.05);
		}

		.btn-primary {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			border: none;
		}

		.btn-primary:hover {
			background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
		}

		.btn-warning {
			background: #ffc107;
			border: none;
			color: #333;
		}

		.btn-warning:hover {
			background: #ffb300;
			color: #333;
		}

		.modal-content {
			border-radius: 15px;
			border: none;
			box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
		}

		.modal-header {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			border: none;
			border-radius: 15px 15px 0 0;
		}

		.form-control, .form-select {
			border-radius: 8px;
			border: 1px solid #e0e0e0;
			padding: 10px 15px;
			transition: all 0.3s;
		}

		.form-control:focus, .form-select:focus {
			border-color: var(--primary);
			box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
		}

		.alert {
			border-radius: 10px;
			border: none;
			margin-bottom: 20px;
		}

		.info-section {
			background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
			padding: 15px;
			border-radius: 10px;
			border-left: 4px solid var(--primary);
			margin-top: 15px;
		}

		.info-section small {
			color: #666;
			font-weight: 500;
		}

		.search-box {
			position: relative;
			margin-bottom: 20px;
		}

		.search-box input {
			border-radius: 10px;
			padding: 12px 15px;
			border: 2px solid #e0e0e0;
			padding-left: 40px;
		}

		.search-box input:focus {
			border-color: var(--primary);
			box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
		}

		.search-box i {
			position: absolute;
			left: 15px;
			top: 12px;
			color: #999;
		}

		@media (max-width: 768px) {
			.stat-card {
				margin-bottom: 15px;
			}

			.data-header {
				flex-direction: column;
				gap: 15px;
				align-items: flex-start;
			}

			.btn-action {
				margin-bottom: 5px;
			}
		}
	</style>
</head>

<body>

	<nav class="navbar navbar-dark">
		<div class="container-fluid">
			<a class="navbar-brand" href="#">
				<i class="bi bi-mortarboard-fill me-2"></i>SIA
			</a>
			<div class="d-flex align-items-center gap-2 flex-wrap">
				<span class="text-white me-2">
					<i class="bi bi-person-circle me-1"></i>
					<?= htmlspecialchars($_SESSION['username']); ?>
					<span class="badge bg-danger ms-1">Admin</span>
				</span>
				<a href="manajemen_mahasiswa.php" class="btn btn-light btn-sm">
					<i class="bi bi-people-fill"></i> Mahasiswa
				</a>
				<a href="manajemen_dosen.php" class="btn btn-light btn-sm">
					<i class="bi bi-person-badge"></i> Dosen
				</a>
				<a href="../auth/logout.php" class="btn btn-outline-light btn-sm">
					<i class="bi bi-box-arrow-right"></i>
				</a>
			</div>
		</div>
	</nav>

	<div class="container-fluid container-main">
		<div class="container">

			<!-- Alert Pesan -->
			<?php if ($pesan != ''): ?>
				<div class="alert alert-<?= $tipe_pesan ?> alert-dismissible fade show" role="alert">
					<i class="bi bi-<?= $tipe_pesan == 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
					<?= $pesan ?>
					<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
				</div>
			<?php endif; ?>

			<!-- Statistics Cards -->
			<div class="row mb-4">
				<?php
				$total = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users"));
				$total_admin = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE level='admin'"));
				$total_dosen = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE level='dosen'"));
				$total_mahasiswa = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE level='mahasiswa'"));
				?>
				<div class="col-md-3 col-sm-6">
					<div class="stat-card admin">
						<h3><?= $total_admin ?></h3>
						<p><i class="bi bi-shield-lock me-2"></i>Admin</p>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="stat-card dosen">
						<h3><?= $total_dosen ?></h3>
						<p><i class="bi bi-person-badge me-2"></i>Dosen</p>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="stat-card mahasiswa">
						<h3><?= $total_mahasiswa ?></h3>
						<p><i class="bi bi-people me-2"></i>Mahasiswa</p>
					</div>
				</div>
				<div class="col-md-3 col-sm-6">
					<div class="stat-card" style="border-left-color: var(--warning);">
						<h3><?= $total ?></h3>
						<p><i class="bi bi-person-check me-2"></i>Total User</p>
					</div>
				</div>
			</div>

			<!-- Data Users -->
			<div class="data-container">
				<div class="data-header">
					<h5>
						<i class="bi bi-people-fill"></i>Manajemen User
					</h5>
					<button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
						<i class="bi bi-plus-circle me-1"></i> Tambah User
					</button>
				</div>

				<div class="data-body">
					<div class="search-box">
						<i class="bi bi-search"></i>
						<input type="text" id="searchUser" class="form-control" placeholder="Cari username atau level...">
					</div>

					<div class="table-responsive">
						<table class="table" id="tabelUser">
							<thead>
								<tr>
									<th width="5%">No</th>
									<th width="15%">ID</th>
									<th width="35%">Username</th>
									<th width="20%">Level</th>
									<th width="25%">Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								$data = mysqli_query($koneksi, "SELECT * FROM users ORDER BY level, username ASC");

								if (mysqli_num_rows($data) > 0) {
									while ($row = mysqli_fetch_assoc($data)) {
										$badge_class = '';
										switch ($row['level']) {
											case 'admin':
												$badge_class = 'badge-admin';
												break;
											case 'dosen':
												$badge_class = 'badge-dosen';
												break;
											case 'mahasiswa':
												$badge_class = 'badge-mahasiswa';
												break;
										}

										echo "<tr>
											<td class='text-center'>" . $no++ . "</td>
											<td class='text-center fw-bold'>" . htmlspecialchars($row['id']) . "</td>
											<td>" . htmlspecialchars($row['username']) . "</td>
											<td class='text-center'>
												<span class='badge $badge_class'>" . ucfirst(htmlspecialchars($row['level'])) . "</span>
											</td>
											<td class='text-center'>
												<button class='btn btn-warning btn-sm btn-action' data-bs-toggle='modal' data-bs-target='#modalEdit" . $row['id'] . "'>
													<i class='bi bi-pencil-square'></i> Edit
												</button>
												<a href='index.php?hapus=" . $row['id'] . "' class='btn btn-danger btn-sm btn-action' onclick=\"return confirm('Yakin ingin menghapus user " . htmlspecialchars($row['username']) . "?')\">
													<i class='bi bi-trash'></i> Hapus
												</a>
											</td>
										</tr>";

										echo '
										<div class="modal fade" id="modalEdit' . $row['id'] . '" tabindex="-1">
											<div class="modal-dialog">
												<div class="modal-content">
													<div class="modal-header text-white">
														<h5 class="modal-title">
															<i class="bi bi-pencil-square me-2"></i>Edit User
														</h5>
														<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
													</div>

													<form method="POST" action="index.php">
														<div class="modal-body">
															<input type="hidden" name="id" value="' . $row['id'] . '">

															<div class="mb-3">
																<label class="form-label fw-600">Username</label>
																<input type="text" name="username" class="form-control" value="' . htmlspecialchars($row['username']) . '" required>
															</div>

															<div class="mb-3">
																<label class="form-label fw-600">Password Baru</label>
																<input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
																<small class="text-muted">Biarkan kosong jika tidak ingin mengubah password</small>
															</div>

															<div class="mb-3">
																<label class="form-label fw-600">Level</label>
																<select name="level" class="form-select" required>
																	<option value="admin" ' . ($row['level'] == 'admin' ? 'selected' : '') . '>Admin</option>
																	<option value="dosen" ' . ($row['level'] == 'dosen' ? 'selected' : '') . '>Dosen</option>
																	<option value="mahasiswa" ' . ($row['level'] == 'mahasiswa' ? 'selected' : '') . '>Mahasiswa</option>
																</select>
															</div>
														</div>

														<div class="modal-footer">
															<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
																<i class="bi bi-x-circle me-1"></i>Batal
															</button>
															<button type="submit" name="update" class="btn btn-primary">
																<i class="bi bi-check-circle me-1"></i>Simpan Perubahan
															</button>
														</div>
													</form>
												</div>
											</div>
										</div>';
									}
								} else {
									echo '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada data user</td></tr>';
								}
								?>
							</tbody>
						</table>
					</div>

					<div class="info-section">
						<i class="bi bi-info-circle me-2"></i>
						<strong>Total Data:</strong> <?= $total ?> user
						(<span style="color: #dc3545; font-weight: 600;"><?= $total_admin ?> Admin</span>,
						<span style="color: #28a745; font-weight: 600;"><?= $total_dosen ?> Dosen</span>,
						<span style="color: #007bff; font-weight: 600;"><?= $total_mahasiswa ?> Mahasiswa</span>)
					</div>
				</div>
			</div>

		</div>
	</div>

	<!-- Modal Tambah -->
	<div class="modal fade" id="modalTambah" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header text-white">
					<h5 class="modal-title">
						<i class="bi bi-plus-circle me-2"></i>Tambah User
					</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
				</div>

				<form method="POST" action="index.php">
					<div class="modal-body">
						<div class="mb-3">
							<label class="form-label fw-600">Username <span class="text-danger">*</span></label>
							<input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
						</div>

						<div class="mb-3">
							<label class="form-label fw-600">Password <span class="text-danger">*</span></label>
							<input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
						</div>

						<div class="mb-3">
							<label class="form-label fw-600">Level <span class="text-danger">*</span></label>
							<select name="level" class="form-select" required>
								<option value="">-- Pilih Level --</option>
								<option value="admin">Admin</option>
								<option value="dosen">Dosen</option>
								<option value="mahasiswa">Mahasiswa</option>
							</select>
						</div>
					</div>

					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
							<i class="bi bi-x-circle me-1"></i>Batal
						</button>
						<button type="submit" name="tambah" class="btn btn-primary">
							<i class="bi bi-check-circle me-1"></i>Simpan
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script>
		document.getElementById('searchUser').addEventListener('keyup', function() {
			const searchTerm = this.value.toLowerCase();
			const rows = document.querySelectorAll('#tabelUser tbody tr');

			rows.forEach(row => {
				const text = row.innerText.toLowerCase();
				row.style.display = text.includes(searchTerm) ? '' : 'none';
			});
		});
	</script>

</body>

</html>