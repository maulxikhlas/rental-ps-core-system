<?php
include '../koneksi.php';

if (isset($_GET['id_ps'])) {
    $id_ps = mysqli_real_escape_string($conn, $_GET['id_ps']);
    
    // Update status PS jadi Tersedia lagi
    $query = "UPDATE ps SET status_ps = 'Tersedia' WHERE id_ps = '$id_ps'";
    
    if (mysqli_query($conn, $query)) {
        echo "Status PS $id_ps berhasil di-sync ke Tersedia.";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>