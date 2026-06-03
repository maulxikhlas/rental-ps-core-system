<?php 
include '../koneksi.php'; 

if(isset($_POST['submit'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_ps']);
    $tipe   = mysqli_real_escape_string($conn, $_POST['tipe']);
    $harga  = mysqli_real_escape_string($conn, $_POST['harga_per_jam']);

    // VALIDASI: Mencegah harga negatif
    if($harga < 0) {
        header("Location: tambah.php?err=price");
        exit();
    }

    mysqli_query($conn, "INSERT INTO ps (nama_ps, tipe, harga_per_jam, status_ps) VALUES ('$nama', '$tipe', '$harga', 'Tersedia')");
    header("Location: index.php?msg=success");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TAMBAH PS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background-color: #0b0c10; color: white; }</style>
</head>
<body>
    <div class="container mt-5">
        <div class="card bg-dark border-success p-4 mx-auto" style="max-width: 500px;">
            <h4 class="text-success fw-bold mb-4">TAMBAH UNIT PS</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold">NAMA UNIT</label>
                    <input type="text" name="nama_ps" class="form-control bg-secondary text-white border-0" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">TIPE</label>
                    <select name="tipe" class="form-select bg-secondary text-white border-0">
                        <option value="PS5">PlayStation 5</option>
                        <option value="PS4">PlayStation 4</option>
                        <option value="PS3">PlayStation 3</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">HARGA PER JAM</label>
                    <input type="number" name="harga_per_jam" class="form-control bg-secondary text-white border-0" min="0" required>
                </div>
                <button type="submit" name="submit" class="btn btn-success w-100 fw-bold">SIMPAN UNIT</button>
                <a href="index.php" class="btn btn-link w-100 text-muted mt-2 text-decoration-none">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>