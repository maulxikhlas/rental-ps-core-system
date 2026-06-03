<?php
// Pengaturan Database
$host = "localhost";
$user = "root";
$pass = "12345"; // Kosongkan jika pakai Laragon/XAMPP default
$db   = "rental_ps";

// Mengaktifkan koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek Koneksi
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>