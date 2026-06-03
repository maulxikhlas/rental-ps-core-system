<?php
include '../koneksi.php';
$id = $_GET['id'];

// Logika Soft Delete
$query = "UPDATE pelanggan SET is_deleted = 1 WHERE id_pelanggan = '$id'";

if(mysqli_query($conn, $query)) {
    header("Location: index.php?msg=deleted");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>