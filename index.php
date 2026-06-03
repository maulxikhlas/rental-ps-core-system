<?php 
session_start();
// CEK LOGIN: Kalau belum login, tendang ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RENTAL PS BANG MAUL | DASHBOARD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&family=Oxanium:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* ==========================================================================
           REVISI UTAMA: CSS UNTUK SCROLLABLE CHART (ANTI-NAMPUR)
           ========================================================================== */
        .chart-scroll-container {
            width: 100%;
            overflow-x: auto; /* Mengaktifkan scroll horizontal saat canvas melar */
            overflow-y: hidden;
            border-radius: 8px;
            padding-bottom: 10px;
        }
        
        /* Custom Scrollbar bergaya Cyberpunk Neon agar senada dengan UI */
        .chart-scroll-container::-webkit-scrollbar {
            height: 8px;
        }
        .chart-scroll-container::-webkit-scrollbar-track {
            background: rgba(31, 40, 51, 0.1);
            border-radius: 10px;
        }
        .chart-scroll-container::-webkit-scrollbar-thumb {
            background: rgba(0, 247, 255, 0.3);
            border-radius: 10px;
        }
        .chart-scroll-container::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 247, 255, 0.6);
        }

        .chart-wrapper {
            /* Memaksa area dalam grafik minimal 1200px agar data harian/bulanan punya ruang geser */
            min-width: 1200px; 
            height: 350px;
            position: relative;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark sticky-top p-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-bold heading-cyber" href="index.php" style="color: var(--cyan);">
            <i class='bx bxs-joystick-alt'></i> BANG MAUL RENTAL
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="badge border border-info text-info py-2 px-3 d-none d-md-block">
                <i class='bx bx-user'></i> Admin: <?= $_SESSION['nama']; ?>
            </span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm" onclick="return confirm('Keluar dari sistem?')">
                <i class='bx bx-log-out'></i> LOGOUT
            </a>
        </div>
    </div>
</nav>

<div class="container py-5 animate-up">
    <div class="row mb-5 text-center">
        <div class="col-12">
            <h1 class="heading-cyber display-3 fw-bold">CORE <span style="color: var(--cyan);">SYSTEM</span></h1>
            <p class="text-secondary fs-5">Pusat Kendali Operasional Rental PlayStation</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <a href="pelanggan/index.php" class="text-decoration-none">
                <div class="stat-card p-4 text-center">
                    <i class='bx bxs-user-account fs-1 mb-2' style="color: var(--cyan);"></i>
                    <p class="text-secondary small fw-bold mb-1">DATABASE USER</p>
                    <h2 class="stat-value">
                        <?php 
                        // PERBAIKAN: Hanya menghitung member yang is_deleted = 0 (Soft Delete Terintegrasi)
                        $q_user = mysqli_query($conn, "SELECT COUNT(*) as total FROM pelanggan WHERE is_deleted = 0");
                        $res_user = mysqli_fetch_assoc($q_user);
                        echo $res_user['total']; 
                        ?>
                    </h2>
                    <div class="btn btn-neon btn-sm mt-3 w-100">KELOLA</div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="ps/index.php" class="text-decoration-none">
                <div class="stat-card p-4 text-center border-success">
                    <i class='bx bxs-devices fs-1 mb-2 text-success'></i>
                    <p class="text-success small fw-bold mb-1">UNIT READY</p>
                    <h2 class="stat-value text-success" style="text-shadow: 0 0 15px rgba(69, 162, 158, 0.5);">
                        <?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM ps WHERE status_ps='Tersedia'")); ?>
                    </h2>
                    <div class="btn btn-neon btn-sm mt-3 w-100">LIST UNIT</div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="rental/index.php" class="text-decoration-none">
                <div class="stat-card p-4 text-center border-warning">
                    <i class='bx bxs-receipt fs-1 mb-2 text-warning'></i>
                    <p class="text-warning small fw-bold mb-1">RIWAYAT SEWA</p>
                    <h2 class="stat-value text-warning" style="text-shadow: 0 0 15px rgba(255, 193, 7, 0.5);">
                        <?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rental")); ?>
                    </h2>
                    <div class="btn btn-neon btn-sm mt-3 w-100">TRANSAKSI</div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <div class="stat-card p-4 text-center border-info">
                <i class='bx bxs-bank fs-1 mb-2 text-info'></i>
                <p class="text-info small fw-bold mb-1">PENDAPATAN</p>
                <h4 class="fw-bold mt-4 mb-2" style="font-family: 'Oxanium'; font-size: 1.4rem;">
                    <?php 
                    $q = mysqli_query($conn, "SELECT SUM(total_harga) AS total FROM rental");
                    $res = mysqli_fetch_array($q);
                    echo "Rp " . number_format($res['total'] ?? 0, 0, ',', '.'); 
                    ?>
                </h4>
                <p class="text-muted small mt-3 border-top pt-2 border-secondary">Audit Data Real-Time</p>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="table-card p-4 bg-dark border-info" style="border: 1px solid var(--cyan); border-radius: 15px;">
                <h4 class="heading-cyber mb-4" style="color: var(--cyan); font-family: 'Oxanium';">
                    <i class='bx bx-stats'></i> ANALYTICS PENDAPATAN Real-Time
                </h4>
                
                <div class="chart-scroll-container">
                    <div class="chart-wrapper">
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

</div>

<footer class="text-center mt-5 py-4 text-secondary opacity-50">
    <small>Kafekoding Database Young Mentor Project &copy; 2026</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php
// AMBIL DATA TRANSAKSI: Batas limit dinaikkan menjadi 20 agar grafik memanjang ke kanan dan memicu fungsi scroll
$label_grafik = [];
$data_grafik = [];
$query_chart = mysqli_query($conn, "SELECT tanggal_rental, total_harga FROM rental ORDER BY id_rental DESC LIMIT 20");
while($row = mysqli_fetch_array($query_chart)) {
    // Menyertakan tanggal dan waktu menit secara detail agar titik data harian tidak bertumpuk lebur
    $label_grafik[] = date('d M (H:i)', strtotime($row['tanggal_rental']));
    $data_grafik[] = (int)$row['total_harga'];
}
$label_grafik = array_reverse($label_grafik);
$data_grafik = array_reverse($data_grafik);
?>

<script>
    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
        type: 'line', 
        data: {
            labels: <?= json_encode($label_grafik); ?>,
            datasets: [{
                label: 'Nominal Transaksi',
                data: <?= json_encode($data_grafik); ?>,
                borderColor: '#00f7ff', 
                backgroundColor: 'rgba(0, 247, 255, 0.1)',
                borderWidth: 3,
                tension: 0.4, 
                pointBackgroundColor: '#00f7ff',
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // WAJIB FALSE: Agar ukuran tinggi & lebar mutlak dikontrol oleh CSS wrapper kita
            plugins: {
                legend: { 
                    display: false 
                },
                tooltip: {
                    backgroundColor: '#1f2833',
                    titleFont: { family: 'Oxanium' },
                    bodyFont: { family: 'Oxanium' },
                    borderColor: '#00f7ff',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#888' }
                },
                x: {
                    grid: { display: false },
                    ticks: { 
                        color: '#888',
                        maxRotation: 45, // Memiringkan teks label tanggal agar rapi dibaca saat digeser
                        minRotation: 45
                    }
                }
            }
        }
    });
</script>

</body>
</html>