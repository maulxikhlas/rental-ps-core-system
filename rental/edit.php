<?php
include '../koneksi.php';

// Pastikan ada ID yang dikirim
if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data lama
$query_lama = mysqli_query($conn, "SELECT * FROM rental WHERE id_rental = '$id'");
$data = mysqli_fetch_array($query_lama);

if(!$data) {
    echo "Data transaksi tidak ditemukan!";
    exit();
}

if(isset($_POST['update'])) {
    // SECURITY: Anti SQL Injection
    $id_p  = mysqli_real_escape_string($conn, $_POST['id_pelanggan']);
    $jam   = mysqli_real_escape_string($conn, $_POST['jam_main']);
    $id_ps = $data['id_ps']; // ID PS tetap pakai yang lama
    
    // VALIDASI: Mencegah angka nol atau negatif
    if ($jam <= 0) {
        $error = "Durasi jam main tidak valid!";
    } else {
        // Ambil harga per jam unit PS tersebut untuk hitung ulang total
        $res_harga = mysqli_query($conn, "SELECT harga_per_jam FROM ps WHERE id_ps = '$id_ps'");
        $row_harga = mysqli_fetch_array($res_harga);
        $total_baru = $row_harga['harga_per_jam'] * $jam;

        $update = "UPDATE rental SET id_pelanggan='$id_p', jam_main='$jam', total_harga='$total_baru' WHERE id_rental='$id'";
        
        if(mysqli_query($conn, $update)) {
            header("Location: index.php?msg=success");
            exit();
        } else {
            $error = "Gagal mengupdate data: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>EDIT TRANSAKSI | BANG MAUL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <style>body { background-color: #0b0c10; color: white; }</style>
</head>
<body>
    <div class="container mt-5 animate-up">
        <div class="card bg-dark border-warning p-4 mx-auto shadow-lg" style="max-width: 500px; border-radius: 20px;">
            <h4 class="text-warning fw-bold mb-4 heading-cyber"><i class='bx bx-edit'></i> EDIT TRANSAKSI</h4>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger small"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold text-secondary">PELANGGAN</label>
                    <select name="id_pelanggan" class="form-select bg-secondary text-white border-0">
                        <?php
                        $p = mysqli_query($conn, "SELECT * FROM pelanggan");
                        while($dp = mysqli_fetch_array($p)) {
                            $sel = ($dp['id_pelanggan'] == $data['id_pelanggan']) ? 'selected' : '';
                            echo "<option value='{$dp['id_pelanggan']}' $sel>{$dp['nama']}</option>";
                        } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-secondary">DURASI BERMAIN (JAM)</label>
                    <input type="number" name="jam_main" class="form-control bg-light" value="<?= $data['jam_main']; ?>" min="1" required>
                </div>
                <div class="mt-4">
                    <button type="submit" name="update" class="btn btn-warning w-100 fw-bold">SIMPAN PERUBAHAN</button>
                    <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>