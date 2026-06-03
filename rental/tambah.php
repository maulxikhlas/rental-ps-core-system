<?php 
session_start();
// CEK LOGIN
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

if(isset($_POST['submit'])) {
    $id_p  = mysqli_real_escape_string($conn, $_POST['id_pelanggan']);
    $id_ps = mysqli_real_escape_string($conn, $_POST['id_ps']);
    $jam   = mysqli_real_escape_string($conn, $_POST['jam_main']);
    
    if ($jam <= 0) {
        header("Location: tambah.php?error=invalid");
        exit();
    }

    // LOGIKA WAKTU
    date_default_timezone_set('Asia/Jakarta'); 
    $tgl_sewa = date('Y-m-d H:i:s');
    $waktu_selesai = date('Y-m-d H:i:s', strtotime($tgl_sewa . " + $jam hours"));

    // Ambil harga asli
    $res = mysqli_query($conn, "SELECT harga_per_jam FROM ps WHERE id_ps = '$id_ps'");
    $row = mysqli_fetch_array($res);
    $total = $row['harga_per_jam'] * $jam;

    // Simpan Transaksi
    $query_rental = "INSERT INTO rental (id_pelanggan, id_ps, tanggal_rental, waktu_selesai, jam_main, total_harga) 
                     VALUES ('$id_p', '$id_ps', '$tgl_sewa', '$waktu_selesai', '$jam', '$total')";
    
    if(mysqli_query($conn, $query_rental)) {
        mysqli_query($conn, "UPDATE ps SET status_ps = 'Dipakai' WHERE id_ps = '$id_ps'");
        header("Location: index.php?msg=success");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RENTAL BARU | CORE SYSTEM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        body { background-color: #0b0c10; color: white; padding-top: 50px; }
        .card { border-radius: 15px; border: 1px solid var(--cyan); box-shadow: 0 0 20px rgba(0, 247, 255, 0.2); }
        .form-select, .form-control { background-color: #1f2833 !important; color: white !important; border: 1px solid #45a29e !important; }
    </style>
</head>
<body>
    <div class="container animate-up">
        <div class="card bg-dark p-4 mx-auto" style="max-width: 500px;">
            <h4 class="text-info fw-bold mb-4"><i class='bx bx-plus-circle'></i> BUAT RENTAL BARU</h4>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold">PELANGGAN</label>
                    <select name="id_pelanggan" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        <?php
                        $p = mysqli_query($conn, "SELECT * FROM pelanggan");
                        while($dp = mysqli_fetch_array($p)) echo "<option value='{$dp['id_pelanggan']}'>{$dp['nama']}</option>";
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="small fw-bold">PILIH PS (READY)</label>
                    <select name="id_ps" class="form-select" required>
                        <option value="">-- Unit yang Tersedia --</option>
                        <?php
                        $ps = mysqli_query($conn, "SELECT * FROM ps WHERE status_ps = 'Tersedia'");
                        while($dps = mysqli_fetch_array($ps)) echo "<option value='{$dps['id_ps']}'>{$dps['nama_ps']} - Rp ".number_format($dps['harga_per_jam'])."/jam</option>";
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="small fw-bold">DURASI (JAM)</label>
                    <div class="input-group">
                        <input type="number" name="jam_main" class="form-control" min="1" value="1" required>
                        <span class="input-group-text bg-info border-0 text-dark fw-bold">JAM</span>
                    </div>
                </div>

                <button type="submit" name="submit" class="btn btn-info w-100 fw-bold mt-3">GAS RENTAL!</button>
                <a href="index.php" class="btn btn-outline-secondary w-100 mt-2 text-decoration-none">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>