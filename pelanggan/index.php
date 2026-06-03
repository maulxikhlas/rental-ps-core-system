<?php 
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DATA PELANGGAN | CORE SYSTEM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        body { background-color: #0b0c10; color: white; }
        .table-cyber { border: 1px solid rgba(0, 247, 255, 0.1); border-radius: 10px; overflow: hidden; }
        .table-cyber thead { background: rgba(0, 247, 255, 0.1); color: var(--cyan); }
        .btn-action { padding: 5px 10px; font-size: 0.8rem; border-radius: 5px; }
        .search-box { background: #1f2833 !important; color: white !important; border: 1px solid #45a29e !important; }
    </style>
</head>
<body>

<div class="container py-5 animate-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="heading-cyber mb-0">DATABASE <span style="color: var(--cyan);">PELANGGAN</span></h2>
            <p class="text-secondary small">Manajemen data member Bang Maul Rental</p>
        </div>
        <div class="d-flex gap-2">
            <a href="tambah.php" class="btn btn-neon btn-sm"><i class='bx bx-user-plus'></i> TAMBAH MEMBER</a>
            <a href="../index.php" class="btn btn-outline-info btn-sm"><i class='bx bx-home-alt'></i></a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <form method="GET">
                <div class="input-group">
                    <input type="text" name="cari" class="form-control search-box" placeholder="Cari nama member..." value="<?= $_GET['cari'] ?? ''; ?>">
                    <button class="btn btn-info" type="submit"><i class='bx bx-search'></i></button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover table-cyber align-middle">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA PELANGGAN</th>
                    <th>NO. TELEPON / WA</th>
                    <th>ALAMAT</th>
                    <th class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $key = mysqli_real_escape_string($conn, $_GET['cari'] ?? '');
                
                // QUERY SAKTI: Cuma ambil yang is_deleted = 0
                $query = "SELECT * FROM pelanggan 
                          WHERE is_deleted = 0 
                          AND nama LIKE '%$key%' 
                          ORDER BY nama ASC";
                
                $res = mysqli_query($conn, $query);
                
                if(mysqli_num_rows($res) == 0) {
                    echo "<tr><td colspan='5' class='text-center py-4 text-muted'>Data pelanggan tidak ditemukan atau kosong.</td></tr>";
                }

                while($row = mysqli_fetch_array($res)) :
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td class="fw-bold text-info"><?= $row['nama']; ?></td>
                    <td><?= $row['no_hp'] ?? '-'; ?></td>
                    <td class="small"><?= $row['alamat'] ?? '-'; ?></td>
                    <td class="text-center">
                        <a href="edit.php?id=<?= $row['id_pelanggan']; ?>" class="btn btn-outline-warning btn-action">
                            <i class='bx bx-edit-alt'></i>
                        </a>
                        <a href="hapus.php?id=<?= $row['id_pelanggan']; ?>" 
                           class="btn btn-outline-danger btn-action" 
                           onclick="return confirm('Yakin ingin mengarsipkan data ini?')">
                            <i class='bx bx-trash'></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>