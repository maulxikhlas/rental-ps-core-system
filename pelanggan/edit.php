<?php 
include '../koneksi.php'; 
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'"));

if(isset($_POST['update'])) {
    // SECURITY: Anti SQL Injection
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    mysqli_query($conn, "UPDATE pelanggan SET nama='$nama', no_hp='$no_hp', alamat='$alamat' WHERE id_pelanggan='$id'");
    header("Location: index.php?msg=success");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EDIT PELANGGAN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background-color: #0b0c10; color: white; }</style>
</head>
<body>
    <div class="container mt-5">
        <div class="card bg-dark border-warning p-4 mx-auto" style="max-width: 500px;">
            <h4 class="text-warning fw-bold mb-4">EDIT DATA PELANGGAN</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold">NAMA LENGKAP</label>
                    <input type="text" name="nama" class="form-control bg-secondary text-white border-0" value="<?= $data['nama']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">NOMOR HP</label>
                    <input type="text" name="no_hp" class="form-control bg-secondary text-white border-0" value="<?= $data['no_hp']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">ALAMAT</label>
                    <textarea name="alamat" class="form-control bg-secondary text-white border-0" required><?= $data['alamat']; ?></textarea>
                </div>
                <button type="submit" name="update" class="btn btn-warning w-100 fw-bold">UPDATE DATA</button>
                <a href="index.php" class="btn btn-link w-100 text-muted mt-2 text-decoration-none">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>