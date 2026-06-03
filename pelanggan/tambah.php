<?php 
include '../koneksi.php'; 

if(isset($_POST['submit'])) {
    // SECURITY: Membersihkan input teks dari karakter berbahaya (Anti SQL Injection)
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // INSERT: Kita eksplisit kasih is_deleted = 0 buat member baru
    $query = "INSERT INTO pelanggan (nama, no_hp, alamat, is_deleted) VALUES ('$nama', '$no_hp', '$alamat', 0)";
    
    if(mysqli_query($conn, $query)) {
        header("Location: index.php?msg=success");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>TAMBAH PELANGGAN | CORE SYSTEM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        :root { --cyan: #00f7ff; --dark-bg: #0b0c10; }
        body { background-color: var(--dark-bg); color: white; height: 100vh; display: flex; align-items: center; }
        .card-cyber { 
            background: rgba(31, 40, 51, 0.8); 
            border: 1px solid var(--cyan); 
            border-radius: 15px; 
            box-shadow: 0 0 20px rgba(0, 247, 255, 0.2); 
        }
        .form-control { 
            background-color: #1f2833 !important; 
            color: white !important; 
            border: 1px solid #45a29e !important; 
        }
        .form-control::placeholder { color: #45a29e; opacity: 0.7; }
        .form-control:focus { 
            border-color: var(--cyan) !important; 
            box-shadow: 0 0 10px rgba(0, 247, 255, 0.3) !important; 
        }
        .btn-info { background-color: var(--cyan); border: none; color: #000; transition: 0.3s; }
        .btn-info:hover { box-shadow: 0 0 15px var(--cyan); background-color: var(--cyan); }
    </style>
</head>
<body>
    <div class="container">
        <div class="card card-cyber p-4 mx-auto" style="max-width: 450px;">
            <div class="text-center mb-4">
                <h4 class="text-info fw-bold mb-1">REGISTER MEMBER</h4>
                <p class="text-secondary small">Input data pelanggan baru ke database</p>
            </div>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold text-info mb-1"><i class='bx bx-user'></i> NAMA LENGKAP</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama pelanggan..." required>
                </div>
                
                <div class="mb-3">
                    <label class="small fw-bold text-info mb-1"><i class='bx bx-phone'></i> NOMOR HP / WA</label>
                    <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789" required>
                </div>
                
                <div class="mb-3">
                    <label class="small fw-bold text-info mb-1"><i class='bx bx-map'></i> ALAMAT</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat pelanggan..." required></textarea>
                </div>
                
                <button type="submit" name="submit" class="btn btn-info w-100 fw-bold py-2 mt-2">
                    <i class='bx bx-save'></i> SIMPAN DATA
                </button>
                
                <a href="index.php" class="btn btn-link w-100 text-secondary mt-2 text-decoration-none small">
                    <i class='bx bx-arrow-back'></i> Kembali ke List
                </a>
            </form>
        </div>
    </div>
</body>
</html>