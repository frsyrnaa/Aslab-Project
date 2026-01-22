<?php
session_start();
include '../config/koneksi.php';

// Cek Login
if (!isset($_SESSION['username'])) {
	header("location: ../auth/login.php");
	exit();
}

// Cek level mahasiswa
if ($_SESSION['level'] != 'mahasiswa') {
	header("location: ../index.php");
	exit();
}

// Ambil data mahasiswa dari user yang login
// Asumsikan ada kolom user_id di tabel mahasiswa atau cari berdasarkan username/nim
$data_mhs = null;
$nilai_data = [];

// Cari data mahasiswa berdasarkan username (atau ubah sesuai relasi database Anda)
$query_mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa LIMIT 1");
if (mysqli_num_rows($query_mhs) > 0) {
	$data_mhs = mysqli_fetch_assoc($query_mhs);
	
	// Ambil nilai/nilai jika ada tabel nilai
	$query_nilai = mysqli_query($koneksi, "SELECT * FROM nilai WHERE nim='{$data_mhs['nim']}'");
	if ($query_nilai) {
		while ($row = mysqli_fetch_assoc($query_nilai)) {
			$nilai_data[] = $row;
		}
	}
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<title>Data Mahasiswa | SIA</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
	<style>
		body {
			background: #f6f9fc;
		}

		.card-header {
			background: linear-gradient(135deg, #007bff, #0056b3);
			color: white;
			border-radius: 10px 10px 0 0;
		}

		.info-card {
			background: #fff;
			border-radius: 10px;
			padding: 20px;
			box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
			margin-bottom: 20px;
		}

		.info-row {
			padding: 10px 0;
			border-bottom: 1px solid #eee;
		}

		.info-row:last-child {
			border-bottom: none;
		}

		.info-label {
			font-weight: 600;
			color: #666;
			width: 150px;
		}

		.navbar {
			border-radius: 0 0 15px 15px;
		}

		.table th {
			background: #007bff;
			color: white;
		}

		.table td {
			vertical-align: middle;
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
					<span class="badge bg-primary ms-1">Mahasiswa</span>
				</span>
				<a href="../auth/logout.php" class="btn btn-danger btn-sm">
					<i class="bi bi-box-arrow-right"></i> Logout
				</a>
			</div>
		</div>
	</nav>

	<div class="container mt-4 mb-5">
		<?php if ($data_mhs): ?>
			<!-- Data Pribadi -->
			<div class="info-card">
				<h5 class="mb-4">
					<i class="bi bi-person-badge text-primary me-2"></i>Data Pribadi
				</h5>

				<div class="info-row">
					<div class="d-flex">
						<span class="info-label">NIM</span>
						<span>: <?= htmlspecialchars($data_mhs['nim']) ?></span>
					</div>
				</div>

				<div class="info-row">
					<div class="d-flex">
						<span class="info-label">Nama</span>
						<span>: <?= htmlspecialchars($data_mhs['nama']) ?></span>
					</div>
				</div>

				<div class="info-row">
					<div class="d-flex">
						<span class="info-label">Email</span>
						<span>: <?= htmlspecialchars($data_mhs['email'] ?? '-') ?></span>
					</div>
				</div>

				<div class="info-row">
					<div class="d-flex">
						<span class="info-label">Program Studi</span>
						<span>: <?= htmlspecialchars($data_mhs['prodi'] ?? '-') ?></span>
					</div>
				</div>

				<div class="info-row">
					<div class="d-flex">
						<span class="info-label">Angkatan</span>
						<span>: <?= htmlspecialchars($data_mhs['angkatan'] ?? '-') ?></span>
					</div>
				</div>
			</div>

			<!-- Data Nilai -->
			<?php if (count($nilai_data) > 0): ?>
				<div class="info-card">
					<h5 class="mb-4">
						<i class="bi bi-file-earmark-bar-graph text-success me-2"></i>Data Nilai
					</h5>

					<div class="table-responsive">
						<table class="table table-striped table-bordered">
							<thead>
								<tr class="text-center">
									<th>Mata Kuliah</th>
									<th>Nilai Tugas</th>
									<th>Nilai UTS</th>
									<th>Nilai UAS</th>
									<th>Nilai Akhir</th>
									<th>Grade</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($nilai_data as $nilai): ?>
									<tr class="text-center">
										<td class="text-start"><?= htmlspecialchars($nilai['mata_kuliah'] ?? '-') ?></td>
										<td><?= htmlspecialchars($nilai['nilai_tugas'] ?? '-') ?></td>
										<td><?= htmlspecialchars($nilai['nilai_uts'] ?? '-') ?></td>
										<td><?= htmlspecialchars($nilai['nilai_uas'] ?? '-') ?></td>
										<td><strong><?= htmlspecialchars($nilai['nilai_akhir'] ?? '-') ?></strong></td>
										<td>
											<span class="badge bg-info">
												<?= htmlspecialchars($nilai['grade'] ?? '-') ?>
											</span>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			<?php else: ?>
				<div class="info-card">
					<div class="alert alert-info" role="alert">
						<i class="bi bi-info-circle me-2"></i>
						Belum ada data nilai
					</div>
				</div>
			<?php endif; ?>

		<?php else: ?>
			<div class="alert alert-warning" role="alert">
				<i class="bi bi-exclamation-triangle me-2"></i>
				Data pribadi Anda belum terdaftar dalam sistem
			</div>
		<?php endif; ?>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>Data Mahasiswa | SIA</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
	<style>
		body {
			background: #f6f9fc;
		}

		.card-header {
			background: linear-gradient(135deg, #007bff, #0056b3);
			color: white;
			border-radius: 10px 10px 0 0;
		}

		.info-card {
			background: #fff;
			border-radius: 10px;
			padding: 20px;
			box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
			margin-bottom: 20px;
		}

		.info-row {
			padding: 10px 0;
			border-bottom: 1px solid #eee;
		}

		.info-row:last-child {
			border-bottom: none;
		}

		.info-label {
			font-weight: 600;
			color: #666;
			width: 150px;
		}

		.navbar {
			border-radius: 0 0 15px 15px;
		}

		.table th {
			background: #007bff;
			color: white;
		}

		.table td {
			vertical-align: middle;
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
					<span class="badge bg-primary ms-1">Mahasiswa</span>
				</span>
				<a href="../auth/logout.php" class="btn btn-danger btn-sm">
					<i class="bi bi-box-arrow-right"></i> Logout
				</a>
			</div>
		</div>
	</nav>

	<div class="container mt-4 mb-5">
		<?php if ($data_mhs): ?>
			<!-- Data Pribadi -->
			<div class="info-card">
				<h5 class="mb-4">
					<i class="bi bi-person-badge text-primary me-2"></i>Data Pribadi
				</h5>

				<div class="info-row">
					<div class="d-flex">
						<span class="info-label">NIM</span>
						<span>: <?= htmlspecialchars($data_mhs['nim']) ?></span>
					</div>
				</div>

				<div class="info-row">
					<div class="d-flex">
						<span class="info-label">Nama</span>
						<span>: <?= htmlspecialchars($data_mhs['nama']) ?></span>
					</div>
				</div>

				<div class="info-row">
					<div class="d-flex">
						<span class="info-label">Email</span>
						<span>: <?= htmlspecialchars($data_mhs['email'] ?? '-') ?></span>
					</div>
				</div>

				<div class="info-row">
					<div class="d-flex">
						<span class="info-label">Program Studi</span>
						<span>: <?= htmlspecialchars($data_mhs['prodi'] ?? '-') ?></span>
					</div>
				</div>

				<div class="info-row">
					<div class="d-flex">
						<span class="info-label">Angkatan</span>
						<span>: <?= htmlspecialchars($data_mhs['angkatan'] ?? '-') ?></span>
					</div>
				</div>
			</div>

			<!-- Data Nilai -->
			<?php if (count($nilai_data) > 0): ?>
				<div class="info-card">
					<h5 class="mb-4">
						<i class="bi bi-file-earmark-bar-graph text-success me-2"></i>Data Nilai
					</h5>

					<div class="table-responsive">
						<table class="table table-striped table-bordered">
							<thead>
								<tr class="text-center">
									<th>Mata Kuliah</th>
									<th>Nilai Tugas</th>
									<th>Nilai UTS</th>
									<th>Nilai UAS</th>
									<th>Nilai Akhir</th>
									<th>Grade</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($nilai_data as $nilai): ?>
									<tr class="text-center">
										<td class="text-start"><?= htmlspecialchars($nilai['mata_kuliah'] ?? '-') ?></td>
										<td><?= htmlspecialchars($nilai['nilai_tugas'] ?? '-') ?></td>
										<td><?= htmlspecialchars($nilai['nilai_uts'] ?? '-') ?></td>
										<td><?= htmlspecialchars($nilai['nilai_uas'] ?? '-') ?></td>
										<td><strong><?= htmlspecialchars($nilai['nilai_akhir'] ?? '-') ?></strong></td>
										<td>
											<span class="badge bg-info">
												<?= htmlspecialchars($nilai['grade'] ?? '-') ?>
											</span>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			<?php else: ?>
				<div class="info-card">
					<div class="alert alert-info" role="alert">
						<i class="bi bi-info-circle me-2"></i>
						Belum ada data nilai
					</div>
				</div>
			<?php endif; ?>

		<?php else: ?>
			<div class="alert alert-warning" role="alert">
				<i class="bi bi-exclamation-triangle me-2"></i>
				Data pribadi Anda belum terdaftar dalam sistem
			</div>
		<?php endif; ?>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>