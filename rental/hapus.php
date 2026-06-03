<?php
// Koneksi langsung ke database
$conn = mysqli_connect("localhost", "root", "", "rental_ps");

// Ambil ID rental yang dikirim lewat URL
$id = $_GET['id'];

// Eksekusi perintah hapus
$query = "DELETE FROM rental WHERE id_rental = '$id'";

if(mysqli_query($conn, $query)) {
    // Kalau berhasil, balik ke halaman riwayat transaksi
    header("Location: index.php");
} else {
    // Kalau gagal, munculkan pesan error
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>