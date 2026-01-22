<?php
session_start();
include 'config/koneksi.php';

// Cek Login
if (!isset($_SESSION['username'])) {
	header("location: auth/login.php");
	exit();
}

// Arahkan ke halaman sesuai role
if ($_SESSION['level'] == 'admin') {
	header("location: admin/index.php");
	exit();
} elseif ($_SESSION['level'] == 'dosen') {
	header("location: dosen/index.php");
	exit();
} elseif ($_SESSION['level'] == 'mahasiswa') {
	header("location: mahasiswa/index.php");
	exit();
}

?>
