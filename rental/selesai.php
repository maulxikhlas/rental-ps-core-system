<?php 
include '../koneksi.php'; // Pastiin ini ada buat manggil pass 12345

// Ambil ID PS dari URL
if (isset($_GET['id_ps'])) {
    $id_ps = mysqli_real_escape_string($conn, $_GET['id_ps']);

    // LOGIKA: Update status PS di tabel 'ps' biar jadi Tersedia lagi
    $sql = "UPDATE ps SET status_ps = 'Tersedia' WHERE id_ps = '$id_ps'";
    
    if (mysqli_query($conn, $sql)) {
        // Balik ke halaman monitoring kalo sukses
        header("Location: index.php?msg=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
}
?>