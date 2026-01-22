<?php

/**
 * FILE: Admin Dashboard - Manajemen Data Mahasiswa
 * Halaman untuk admin mengelola data mahasiswa (CRUD operations)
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
		$query = "INSERT INTO mahasiswa (nim, nama, prodi, angkatan) VALUES ('$nim', '$nama', '$prodi', '$angkatan')";
		if (mysqli_query($koneksi, $query)) {
			$pesan = "Data mahasiswa berhasil ditambahkan!";
			$tipe_pesan = "success";
		} else {
			$pesan = "Gagal menambahkan data: " . mysqli_error($koneksi);
			$tipe_pesan = "danger";
		}
	}
}

/**
 * Fungsi Hapus Data Mahasiswa
 * Menghapus data mahasiswa berdasarkan NIM
 */
if (isset($_GET['hapus'])) {
	$nim = mysqli_real_escape_string($koneksi, $_GET['hapus']);
	// Query delete data mahasiswa
	if (mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE nim='$nim'")) {
		$pesan = "Data mahasiswa berhasil dihapus!";
		$tipe_pesan = "success";
	} else {
		$pesan = "Gagal menghapus data!";
		$tipe_pesan = "danger";
	}
}


/**
 * Fungsi Update Data Mahasiswa
 * Mengupdate data mahasiswa yang sudah ada (nama, program studi, angkatan)
 * Parameter yang diupdate: nama, prodi, angkatan
 * NIM tidak dapat diubah (menjadi kunci utama)
 */
if (isset($_POST['update_mahasiswa'])) {
	$nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
	$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
	$prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
	$angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);

	// Query update data mahasiswa berdasarkan NIM
	$query = "UPDATE mahasiswa SET nama='$nama', prodi='$prodi', angkatan='$angkatan' WHERE nim='$nim'";
	if (mysqli_query($koneksi, $query)) {
		$pesan = "Data mahasiswa berhasil diupdate!";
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
	<title>Manajemen Data Mahasiswa | SIA</title>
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
				<a href="index.php" class="btn btn-light btn-sm">
					<i class="bi bi-house-door"></i> Dashboard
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

			<!-- Data Mahasiswa -->
			<div class="data-container">
				<div class="data-header">
					<h5>
						<i class="bi bi-people-fill"></i>Manajemen Data Mahasiswa
					</h5>
					<button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
						<i class="bi bi-plus-circle me-1"></i> Tambah Mahasiswa
					</button>
				</div>

				<div class="data-body">
					<div class="search-box">
						<i class="bi bi-search"></i>
						<input type="text" id="searchInput" class="form-control" placeholder="Cari NIM, Nama, atau Program Studi...">
					</div>

					<div class="table-responsive">
						<table class="table" id="tabelMahasiswa">
							<thead>
								<tr>
									<th width="3%">No</th>
									<th width="10%">NIM</th>
									<th width="25%">Nama</th>
									<th width="20%">Program Studi</th>
									<th width="10%">Angkatan</th>
									<th width="32%">Aksi</th>
								</tr>
							</thead>
					<tbody>
						<?php
						$no = 1;
						$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim ASC");

						if (mysqli_num_rows($data) > 0) {
							while ($row = mysqli_fetch_assoc($data)) {
								echo "<tr>
									<td class='text-center'>" . $no++ . "</td>
									<td class='text-center fw-bold'>" . htmlspecialchars($row['nim']) . "</td>
									<td>" . htmlspecialchars($row['nama']) . "</td>
									<td>" . htmlspecialchars($row['prodi'] ?? '-') . "</td>
									<td class='text-center'>" . htmlspecialchars($row['angkatan'] ?? '-') . "</td>
									<td class='text-center'>
										<button class='btn btn-warning btn-sm btn-action' data-bs-toggle='modal' data-bs-target='#modalEdit" . str_replace(".", "", $row['nim']) . "'>
											<i class='bi bi-pencil-square'></i> Edit
										</button>
										<a href='manajemen_mahasiswa.php?hapus=" . htmlspecialchars($row['nim']) . "' class='btn btn-danger btn-sm btn-action' onclick=\"return confirm('Yakin ingin menghapus mahasiswa " . htmlspecialchars($row['nama']) . "?')\">
											<i class='bi bi-trash'></i> Hapus
										</a>
									</td>
								</tr>";

								// Modal Edit untuk setiap data
								echo '
								<div class="modal fade" id="modalEdit' . str_replace(".", "", $row['nim']) . '" tabindex="-1">
									<div class="modal-dialog">
										<div class="modal-content">
											<div class="modal-header text-white">
												<h5 class="modal-title">
													<i class="bi bi-pencil-square me-2"></i>Edit Data Mahasiswa
												</h5>
												<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
											</div>

											<form method="POST" action="manajemen_mahasiswa.php">
												<div class="modal-body">
													<input type="hidden" name="nim" value="' . htmlspecialchars($row['nim']) . '">

													<div class="mb-3">
														<label class="form-label fw-600">NIM</label>
														<input type="text" class="form-control" value="' . htmlspecialchars($row['nim']) . '" disabled>
													</div>

													<div class="mb-3">
														<label class="form-label fw-600">Nama</label>
														<input type="text" name="nama" class="form-control" value="' . htmlspecialchars($row['nama']) . '" required>
													</div>

													<div class="mb-3">
														<label class="form-label fw-600">Program Studi</label>
														<input type="text" name="prodi" class="form-control" value="' . htmlspecialchars($row['prodi'] ?? '') . '">
													</div>

													<div class="mb-3">
														<label class="form-label fw-600">Angkatan</label>
														<input type="text" name="angkatan" class="form-control" value="' . htmlspecialchars($row['angkatan'] ?? '') . '">
													</div>
												</div>

												<div class="modal-footer">
													<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
														<i class="bi bi-x-circle me-1"></i>Batal
													</button>
													<button type="submit" name="update_mahasiswa" class="btn btn-primary">
														<i class="bi bi-check-circle me-1"></i>Simpan Perubahan
													</button>
												</div>
											</form>
										</div>
									</div>
								</div>';
							}
						} else {
							echo '<tr><td colspan="7" class="text-center text-muted py-4">Belum ada data mahasiswa</td></tr>';
						}
						?>
					</tbody>
				</table>
			</div>

			<div class="info-section">
				<i class="bi bi-info-circle me-2"></i>
				<strong>Total Data:</strong> 
				<?php
				$total = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM mahasiswa"));
				echo $total;
				?> mahasiswa
			</div>
		</div>
	</div>

	<!-- Modal Tambah -->
	<div class="modal fade" id="modalTambah" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header text-white">
					<h5 class="modal-title">
						<i class="bi bi-plus-circle me-2"></i>Tambah Mahasiswa
					</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
				</div>

				<form method="POST" action="manajemen_mahasiswa.php">
					<div class="modal-body">
						<div class="mb-3">
							<label class="form-label fw-600">NIM <span class="text-danger">*</span></label>
							<input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
						</div>

						<div class="mb-3">
							<label class="form-label fw-600">Nama <span class="text-danger">*</span></label>
							<input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
						</div>

						<div class="mb-3">
							<label class="form-label fw-600">Program Studi</label>
							<input type="text" name="prodi" class="form-control" placeholder="Masukkan program studi">
						</div>

						<div class="mb-3">
							<label class="form-label fw-600">Angkatan</label>
							<input type="text" name="angkatan" class="form-control" placeholder="Masukkan angkatan">
						</div>
					</div>

					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
							<i class="bi bi-x-circle me-1"></i>Batal
						</button>
						<button type="submit" name="tambah_mahasiswa" class="btn btn-primary">
							<i class="bi bi-check-circle me-1"></i>Simpan
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

	<script>
		// Search filter
		document.getElementById('searchInput').addEventListener('keyup', function() {
			const searchTerm = this.value.toLowerCase();
			const rows = document.querySelectorAll('#tabelMahasiswa tbody tr');

			rows.forEach(row => {
				const text = row.innerText.toLowerCase();
				row.style.display = text.includes(searchTerm) ? '' : 'none';
			});
		});
	</script>

</body>

</html>
