<?php

/**
 * FILE: Koneksi Database
 * Fungsi untuk terhubung ke database MySQL
 * Database: workshop_aslab
 * Username: root
 * Password: (kosong)
 * Host: localhost
 */

// Konfigurasi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "workshop_aslab";

// Proses koneksi ke database menggunakan MySQLi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if (!$koneksi) {
    // Jika koneksi gagal, tampilkan error dan berhenti
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
    // Koneksi berhasil (komentar untuk production mode)
    // echo "Koneksi berhasil";
}
