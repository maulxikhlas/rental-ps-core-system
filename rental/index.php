<?php 
session_start();
if (!isset($_SESSION['login'])) { 
    header("Location: ../login.php"); 
    exit; 
}
include '../koneksi.php';
date_default_timezone_set('Asia/Jakarta');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CORE MONITORING | BANG MAUL RENTAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@700&family=Oxanium:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        :root { --cyan: #00f7ff; --dark-bg: #0b0c10; }
        body { background-color: var(--dark-bg); color: white; font-family: 'Rajdhani', sans-serif; }
        .heading-cyber { text-transform: uppercase; letter-spacing: 2px; text-shadow: 0 0 10px rgba(0, 247, 255, 0.5); }
        .table-cyber { border: 1px solid rgba(0, 247, 255, 0.1); border-radius: 12px; overflow: hidden; background: rgba(31, 40, 51, 0.4); }
        .table-cyber thead { background: rgba(0, 247, 255, 0.1); color: var(--cyan); border-bottom: 2px solid var(--cyan); }
        .timer-display { font-family: 'Oxanium', cursive; letter-spacing: 1px; }
        .btn-neon { background: transparent; border: 1px solid var(--cyan); color: var(--cyan); transition: 0.3s; }
        .btn-neon:hover { background: var(--cyan); color: #000; box-shadow: 0 0 15px var(--cyan); }
        .status-label { font-size: 0.75rem; letter-spacing: 1px; padding: 0.5em 1em; }
    </style>
</head>
<body>

<div class="container py-5 animate-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="heading-cyber text-info fw-bold mb-0">LIVE <span class="text-white">MONITORING</span></h2>
            <p class="text-secondary small mb-0"><i class='bx bx-pulse bx-flashing'></i> Real-time status tracking activated.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="export_excel.php" class="btn btn-success btn-sm d-flex align-items-center gap-1 border-0 shadow-sm">
                <i class='bx bxs-file-export'></i> EXPORT EXCEL
            </a>
            <a href="tambah.php" class="btn btn-info btn-sm fw-bold shadow-sm d-flex align-items-center gap-1">
                <i class='bx bx-plus-circle'></i> RENTAL BARU
            </a>
            <a href="../index.php" class="btn btn-outline-info btn-sm">
                <i class='bx bx-home-alt'></i>
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <form method="GET">
                <div class="input-group shadow-sm">
                    <input type="text" name="cari" class="form-control bg-dark text-white border-secondary" placeholder="Cari nama pelanggan..." value="<?= $_GET['cari'] ?? ''; ?>">
                    <button class="btn btn-info" type="submit"><i class='bx bx-search'></i></button>
                    <?php if(isset($_GET['cari'])): ?>
                        <a href="index.php" class="btn btn-outline-danger"><i class='bx bx-x'></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle table-cyber">
            <thead>
                <tr>
                    <th class="ps-3">PELANGGAN</th>
                    <th>UNIT PS</th>
                    <th>SISA WAKTU</th>
                    <th>STATUS</th>
                    <th class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $key = mysqli_real_escape_string($conn, $_GET['cari'] ?? '');
                // QUERY DATABASE DENGAN JOIN 3 TABEL
                $q = "SELECT rental.*, pelanggan.nama, ps.nama_ps, ps.id_ps as ps_id 
                      FROM rental 
                      JOIN pelanggan ON rental.id_pelanggan = pelanggan.id_pelanggan 
                      JOIN ps ON rental.id_ps = ps.id_ps 
                      WHERE pelanggan.nama LIKE '%$key%'
                      ORDER BY rental.id_rental DESC";
                
                $res = mysqli_query($conn, $q);
                
                if(mysqli_num_rows($res) == 0) {
                    echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Belum ada data transaksi yang ditemukan.</td></tr>";
                }

                while($row = mysqli_fetch_array($res)) :
                    // Logika Perhitungan Selisih Waktu
                    $sekarang = time();
                    $selesai  = strtotime($row['waktu_selesai'] ?? '');
                    $diff     = ($selesai > 0) ? ($selesai - $sekarang) : 0;
                ?>
                <tr>
                    <td class="ps-3 fw-bold text-info"><?= strtoupper($row['nama']); ?></td>
                    <td><span class="badge border border-info text-info"><?= $row['nama_ps']; ?></span></td>
                    <td>
                        <div class="timer-display h5 mb-0 <?= ($diff > 0) ? 'text-warning' : 'text-danger'; ?>" 
                             data-seconds="<?= $diff; ?>" 
                             data-ps="<?= $row['ps_id']; ?>" 
                             data-nama="<?= $row['nama']; ?>">
                             --:--:--
                        </div>
                    </td>
                    <td>
                        <span class="badge status-label rounded-pill <?= ($diff > 0) ? 'bg-success' : 'bg-danger'; ?>">
                            <?= ($diff > 0) ? '<i class="bx bx-play-circle"></i> SEDANG MAIN' : '<i class="bx bx-check-circle"></i> SELESAI'; ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="nota.php?id=<?= $row['id_rental']; ?>" target="_blank" class="btn btn-outline-light btn-sm btn-action">
                            <i class='bx bx-printer'></i> STRUK
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function startTimer() {
    document.querySelectorAll('.timer-display').forEach(function(el) {
        let seconds = parseInt(el.getAttribute('data-seconds'));
        let psId = el.getAttribute('data-ps');
        let nama = el.getAttribute('data-nama');
        let hasWarned = false;

        if (seconds > 0) {
            let countdown = setInterval(function() {
                // Notifikasi 5 Menit (300 Detik)
                if (seconds == 300 && !hasWarned) {
                    alert("⚠️ SYSTEM ALERT: Waktu " + nama + " sisa 5 menit!");
                    hasWarned = true;
                }

                // Kondisi Waktu Habis
                if (seconds <= 0) {
                    el.innerHTML = "00:00:00";
                    el.classList.replace('text-warning', 'text-danger');
                    
                    let badge = el.closest('tr').querySelector('.status-label');
                    if(badge) {
                        badge.classList.replace('bg-success', 'bg-danger');
                        badge.innerHTML = '<i class="bx bx-check-circle"></i> SELESAI';
                    }

                    // AUTO-SYNC DATABASE (FETCH API)
                    fetch('update_otomatis.php?id_ps=' + psId)
                        .then(res => res.text())
                        .then(txt => console.log("Database Synced: " + txt));

                    clearInterval(countdown);
                    return;
                }

                seconds--;
                el.setAttribute('data-seconds', seconds);

                // Format HH:MM:SS
                let h = Math.floor(seconds / 3600);
                let m = Math.floor((seconds % 3600) / 60);
                let s = seconds % 60;
                
                h = h < 10 ? "0" + h : h;
                m = m < 10 ? "0" + m : m;
                s = s < 10 ? "0" + s : s;

                el.innerHTML = h + ":" + m + ":" + s;
            }, 1000);
        } else {
            el.innerHTML = "00:00:00";
            el.classList.add('text-danger');
        }
    });
}
window.onload = startTimer;
</script>
</body>
</html>