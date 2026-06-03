<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>MANAGEMENT UNIT | BANG MAUL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&family=Oxanium:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<nav class="navbar navbar-dark mb-4 p-3 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold heading-cyber" href="../index.php" style="color: var(--cyan);">
            <i class='bx bx-chevron-left'></i> KEMBALI KE PANEL
        </a>
        <a href="tambah.php" class="btn btn-neon btn-sm"><i class='bx bx-plus-circle'></i> TAMBAH UNIT</a>
    </div>
</nav>

<div class="container animate-up">
    <div class="table-card p-4">
        <h4 class="heading-cyber mb-4" style="color: var(--cyan);"><i class='bx bxs-hdd'></i> LIST UNIT PLAYSTATION</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center border-secondary">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Unit</th>
                        <th>Tipe</th>
                        <th>Harga/Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = mysqli_query($conn, "SELECT * FROM ps ORDER BY nama_ps ASC");
                    while($d = mysqli_fetch_array($q)){ 
                        $badge_bg = ($d['status_ps'] == 'Tersedia') ? 'var(--green)' : '#f85149';
                    ?>
                    <tr>
                        <td class="fw-bold"><?= $d['nama_ps']; ?></td>
                        <td><span class="badge border border-secondary text-secondary"><?= $d['tipe']; ?></span></td>
                        <td>Rp <?= number_format($d['harga_per_jam'], 0, ',', '.'); ?></td>
                        <td><span class="badge" style="background: <?= $badge_bg; ?>; color: #000;"><?= $d['status_ps']; ?></span></td>
                        <td>
                            <div class="btn-group gap-1">
                                <a href="edit.php?id=<?= $d['id_ps']; ?>" class="btn btn-outline-warning btn-sm" title="Edit Unit"><i class='bx bx-cog'></i></a>
                                <a href="hapus.php?id=<?= $d['id_ps']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus unit ini?')" title="Hapus Unit"><i class='bx bx-trash'></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>