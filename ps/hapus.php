<?php
$conn = mysqli_connect("localhost", "root", "", "rental_ps");
$id = $_GET['id'];

// Hapus data PS
mysqli_query($conn, "DELETE FROM ps WHERE id_ps = '$id'");

header("Location: index.php");
?>