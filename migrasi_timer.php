<?php
include 'koneksi.php';
// Tambah kolom waktu_selesai untuk hitung mundur
$sql = "ALTER TABLE rental ADD COLUMN waktu_selesai DATETIME AFTER jam_main";
if(mysqli_query($conn, $sql)) {
    echo "<h1>Database Siap!</h1>";
} else {
    echo "Sudah ada atau Gagal: " . mysqli_error($conn);
}
?>