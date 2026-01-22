<?php

/**
 * Fungsi Logout
 * Menghapus session user dan mengalihkan ke halaman login
 */
session_start();
// Hapus semua data session
session_destroy();
// Redirect ke halaman login
header("location: login.php");
exit;
?>
