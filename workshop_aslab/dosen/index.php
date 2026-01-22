<?php

/**
 * FILE: Dosen Dashboard
 * Halaman untuk dosen melihat daftar mahasiswa dan input nilai
 * Fitur: View daftar mahasiswa, input/update nilai, auto-calculate nilai akhir dan grade
 * Akses: Hanya user dengan level 'dosen'
 */
session_start();
include '../config/koneksi.php';

/**
 * Fungsi Cek Login
 * Memastikan user sudah login sebelum akses halaman dosen
 */
if (!isset($_SESSION['username'])) {
	header("location: ../auth/login.php");
	exit();
}

/**
 * Fungsi Cek Level Dosen
 * Memastikan hanya user dengan level 'dosen' yang dapat mengakses halaman ini
 */
if ($_SESSION['level'] != 'dosen') {
	header("location: ../index.php");
	exit();
}

$pesan = '';
$tipe_pesan = '';

/**
 * Fungsi Simpan/Update Nilai Mahasiswa
 * Memproses input nilai dari dosen
 * Fitur: 
 * - Input nilai tugas, UTS, UAS
 * - Otomatis hitung nilai akhir (Tugas 20% + UTS 30% + UAS 50%)
 * - Otomatis tentukan grade berdasarkan nilai akhir
 * - Validasi: jika nilai sudah ada maka UPDATE, jika belum maka INSERT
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
	
	// Query untuk cek apakah nilai sudah ada
	$cek = mysqli_query($koneksi, "SELECT * FROM nilai WHERE nim='$nim' AND mata_kuliah='$mata_kuliah'");
	
	if (mysqli_num_rows($cek) > 0) {
		// Jika nilai sudah ada, lakukan UPDATE
		$query = "UPDATE nilai SET nilai_tugas='$nilai_tugas', nilai_uts='$nilai_uts', nilai_uas='$nilai_uas', nilai_akhir='$nilai_akhir', grade='$grade' WHERE nim='$nim' AND mata_kuliah='$mata_kuliah'";
		$pesan_text = "Data nilai berhasil diupdate!";
	} else {
		// Jika nilai belum ada, lakukan INSERT
		$query = "INSERT INTO nilai (nim, mata_kuliah, nilai_tugas, nilai_uts, nilai_uas, nilai_akhir, grade) VALUES ('$nim', '$mata_kuliah', '$nilai_tugas', '$nilai_uts', '$nilai_uas', '$nilai_akhir', '$grade')";
		$pesan_text = "Data nilai berhasil disimpan!";
	}
	
	if (mysqli_query($koneksi, $query)) {
		$pesan = $pesan_text;
		$tipe_pesan = "success";
	} else {
		$pesan = "Gagal menyimpan data: " . mysqli_error($koneksi);
		$tipe_pesan = "danger";
	}
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<title>Dashboard Dosen | SIA</title>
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

		.content-card {
			background: white;
			border-radius: 15px;
			box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
			overflow: hidden;
			margin-bottom: 20px;
		}

		.card-body-custom {
			padding: 25px;
		}

		.nav-tabs {
			border-bottom: 2px solid #e0e0e0;
			gap: 10px;
		}

		.nav-link {
			color: #666;
			border: none;
			padding: 12px 20px;
			border-radius: 8px 8px 0 0;
			font-weight: 600;
			transition: all 0.3s;
		}

		.nav-link:hover {
			background: #f0f0f0;
		}

		.nav-link.active {
			color: white;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
		}

		.table th {
			background: #007bff;
			color: white;
		}

		.form-label {
			font-weight: 600;
			color: #333;
		}

		.input-nilai {
			text-align: center;
		}
	</style>
</head>

<body>

	<nav class="navbar navbar-dark bg-primary">
		<div class="container-fluid">
			<a class="navbar-brand" href="#">
				<i class="bi bi-mortarboard-fill me-2"></i>SIA
			</a>
			<div class="d-flex align-items-center">
				<span class="text-white me-3">
					<i class="bi bi-person-circle me-1"></i>
					<?= htmlspecialchars($_SESSION['username']); ?>
					<span class="badge bg-success ms-1">Dosen</span>
				</span>
				<a href="../auth/logout.php" class="btn btn-danger btn-sm">
					<i class="bi bi-box-arrow-right"></i> Logout
				</a>
			</div>
		</div>
	</nav>

	<div class="container container-main mt-4 mb-5">

		<!-- Alert Pesan -->
		<?php if ($pesan != ''): ?>
			<div class="alert alert-<?= $tipe_pesan ?> alert-dismissible fade show" role="alert">
				<?= $pesan ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
			</div>
		<?php endif; ?>

		<!-- Tabs -->
		<ul class="nav nav-tabs mb-4" role="tablist">
			<li class="nav-item">
				<a class="nav-link active" href="#tab-data" data-bs-toggle="tab">
					<i class="bi bi-people me-2"></i>Data Mahasiswa
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" href="#tab-nilai" data-bs-toggle="tab">
					<i class="bi bi-file-earmark-bar-graph me-2"></i>Input Nilai
				</a>
			</li>
		</ul>

		<!-- Tab Pane -->
		<div class="tab-content">

			<!-- Tab 1: Data Mahasiswa -->
			<div class="tab-pane fade show active" id="tab-data">
				<div class="card-container">
					<h5 class="mb-4">
						<i class="bi bi-people-fill text-primary me-2"></i>Daftar Mahasiswa
					</h5>

					<div class="mb-3">
						<input type="text" id="searchMahasiswa" class="form-control" placeholder="Cari NIM atau Nama...">
					</div>

					<div class="table-responsive">
						<table class="table table-striped table-bordered table-hover" id="tabelMahasiswa">
							<thead>
								<tr class="text-center">
									<th width="3%">No</th>
									<th width="10%">NIM</th>
									<th width="25%">Nama</th>
									<th width="20%">Email</th>
									<th width="15%">Program Studi</th>
									<th width="12%">Angkatan</th>
									<th width="15%">Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								$data_mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim ASC");

								if (mysqli_num_rows($data_mhs) > 0) {
									while ($row = mysqli_fetch_assoc($data_mhs)) {
										echo "<tr>
											<td class='text-center'>" . $no++ . "</td>
											<td class='text-center'><strong>" . htmlspecialchars($row['nim']) . "</strong></td>
											<td>" . htmlspecialchars($row['nama']) . "</td>
											<td>" . htmlspecialchars($row['email'] ?? '-') . "</td>
											<td>" . htmlspecialchars($row['prodi'] ?? '-') . "</td>
											<td class='text-center'>" . htmlspecialchars($row['angkatan'] ?? '-') . "</td>
											<td class='text-center'>
												<button class='btn btn-sm btn-primary' data-bs-toggle='modal' data-bs-target='#modalInputNilai' onclick=\"setNIM('" . $row['nim'] . "', '" . htmlspecialchars($row['nama']) . "')\">
													<i class='bi bi-pencil'></i> Input Nilai
												</button>
											</td>
										</tr>";
									}
								} else {
									echo '<tr><td colspan="7" class="text-center text-muted">Belum ada data mahasiswa</td></tr>';
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>

			<!-- Tab 2: Input Nilai -->
			<div class="tab-pane fade" id="tab-nilai">
				<div class="card-container">
					<h5 class="mb-4">
						<i class="bi bi-file-earmark-bar-graph text-success me-2"></i>Input Nilai Mahasiswa
					</h5>

					<div class="row">
						<div class="col-md-6">
							<form method="POST" action="index.php">
								<div class="mb-3">
									<label class="form-label">NIM Mahasiswa <span class="text-danger">*</span></label>
									<select name="nim" class="form-select" required>
										<option value="">-- Pilih Mahasiswa --</option>
										<?php
										$mhs = mysqli_query($koneksi, "SELECT nim, nama FROM mahasiswa ORDER BY nim ASC");
										while ($m = mysqli_fetch_assoc($mhs)) {
											echo "<option value='" . htmlspecialchars($m['nim']) . "'>" . htmlspecialchars($m['nim'] . " - " . $m['nama']) . "</option>";
										}
										?>
									</select>
								</div>

								<div class="mb-3">
									<label class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
									<input type="text" name="mata_kuliah" class="form-control" placeholder="Contoh: Pemrograman Web" required>
								</div>

								<div class="mb-3">
									<label class="form-label">Nilai Tugas (0-100) <span class="text-danger">*</span></label>
									<input type="number" name="nilai_tugas" class="form-control input-nilai" min="0" max="100" step="0.1" placeholder="0" required>
									<small class="text-muted">Bobot: 20%</small>
								</div>

								<div class="mb-3">
									<label class="form-label">Nilai UTS (0-100) <span class="text-danger">*</span></label>
									<input type="number" name="nilai_uts" class="form-control input-nilai" min="0" max="100" step="0.1" placeholder="0" required>
									<small class="text-muted">Bobot: 30%</small>
								</div>

								<div class="mb-3">
									<label class="form-label">Nilai UAS (0-100) <span class="text-danger">*</span></label>
									<input type="number" name="nilai_uas" class="form-control input-nilai" min="0" max="100" step="0.1" placeholder="0" required>
									<small class="text-muted">Bobot: 50%</small>
								</div>

								<div class="alert alert-info">
									<strong>Perhitungan Nilai Akhir:</strong>
									<p class="mb-0">
										(Tugas × 20%) + (UTS × 30%) + (UAS × 50%)
									</p>
								</div>

								<button type="submit" name="simpan_nilai" class="btn btn-success w-100">
									<i class="bi bi-check-circle me-1"></i>Simpan Nilai
								</button>
							</form>
						</div>

						<div class="col-md-6">
							<div class="card">
								<div class="card-header bg-info text-white">
									<strong>Panduan Grading</strong>
								</div>
								<div class="card-body">
									<table class="table table-sm">
										<tr>
											<td><strong>Nilai</strong></td>
											<td><strong>Grade</strong></td>
										</tr>
										<tr>
											<td>85 - 100</td>
											<td><span class="badge bg-success">A</span></td>
										</tr>
										<tr>
											<td>75 - 84</td>
											<td><span class="badge bg-info">B</span></td>
										</tr>
										<tr>
											<td>65 - 74</td>
											<td><span class="badge bg-warning">C</span></td>
										</tr>
										<tr>
											<td>55 - 64</td>
											<td><span class="badge bg-danger">D</span></td>
										</tr>
										<tr>
											<td>0 - 54</td>
											<td><span class="badge bg-dark">E</span></td>
										</tr>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>

	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

	<script>
		// Search mahasiswa
		document.getElementById('searchMahasiswa').addEventListener('keyup', function() {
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
