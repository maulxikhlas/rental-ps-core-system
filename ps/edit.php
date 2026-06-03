<?php 
include '../koneksi.php'; 

// Pastikan ID ada
if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM ps WHERE id_ps='$id'");
$d = mysqli_fetch_array($res);

if(!$d) {
    echo "Unit PS tidak ditemukan!";
    exit();
}

if(isset($_POST['update'])) {
    // SECURITY: Mencegah SQL Injection
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_ps']);
    $tipe   = mysqli_real_escape_string($conn, $_POST['tipe']);
    $harga  = mysqli_real_escape_string($conn, $_POST['harga_per_jam']);
    $status = mysqli_real_escape_string($conn, $_POST['status_ps']);

    // Validasi harga
    if($harga < 0) {
        $error = "Harga tidak boleh negatif!";
    } else {
        mysqli_query($conn, "UPDATE ps SET nama_ps='$nama', tipe='$tipe', harga_per_jam='$harga', status_ps='$status' WHERE id_ps='$id'");
        header("Location: index.php?msg=success");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>EDIT UNIT PS | BANG MAUL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <style>body { background-color: #0b0c10; color: white; }</style>
</head>
<body>
    <div class="container mt-5 animate-up">
        <div class="card bg-dark border-warning p-4 mx-auto shadow-lg" style="max-width: 500px; border-radius: 20px;">
            <h4 class="text-warning fw-bold mb-4 heading-cyber"><i class='bx bx-cog'></i> KONFIGURASI UNIT</h4>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger p-2 small"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold text-secondary">NAMA UNIT</label>
                    <input type="text" name="nama_ps" class="form-control bg-secondary text-white border-0" value="<?= $d['nama_ps']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-secondary">TIPE CONSOLE</label>
                    <select name="tipe" class="form-select bg-secondary text-white border-0">
                        <option value="PS5" <?= ($d['tipe'] == 'PS5') ? 'selected' : ''; ?>>PlayStation 5</option>
                        <option value="PS4" <?= ($d['tipe'] == 'PS4') ? 'selected' : ''; ?>>PlayStation 4</option>
                        <option value="PS3" <?= ($d['tipe'] == 'PS3') ? 'selected' : ''; ?>>PlayStation 3</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-secondary">HARGA SEWA / JAM</label>
                    <input type="number" name="harga_per_jam" class="form-control bg-secondary text-white border-0" value="<?= $d['harga_per_jam']; ?>" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-secondary">STATUS UNIT</label>
                    <select name="status_ps" class="form-select bg-secondary text-white border-0">
                        <option value="Tersedia" <?= ($d['status_ps'] == 'Tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                        <option value="Dipakai" <?= ($d['status_ps'] == 'Dipakai') ? 'selected' : ''; ?>>Dipakai</option>
                    </select>
                </div>
                <button type="submit" name="update" class="btn btn-warning w-100 fw-bold py-2 mt-3">SIMPAN PERUBAHAN</button>
                <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>