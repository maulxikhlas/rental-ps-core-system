<?php 
include '../koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT rental.*, pelanggan.nama, ps.nama_ps, ps.harga_per_jam 
                              FROM rental 
                              JOIN pelanggan ON rental.id_pelanggan = pelanggan.id_pelanggan 
                              JOIN ps ON rental.id_ps = ps.id_ps 
                              WHERE id_rental = '$id'");
$data = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>STRUK RENTAL - <?= $data['nama']; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; color: #000; padding: 20px; background: #fff; }
        .nota-box { width: 280px; border: 1px dashed #000; padding: 15px; margin: auto; }
        .header { text-align: center; border-bottom: 1px solid #000; padding-bottom: 10px; margin-bottom: 10px; }
        .title { font-weight: bold; font-size: 1.1rem; }
        .content { font-size: 0.85rem; line-height: 1.4; }
        .footer { text-align: center; margin-top: 15px; font-size: 0.75rem; border-top: 1px solid #000; padding-top: 10px; }
        .total { font-weight: bold; font-size: 1rem; margin-top: 10px; text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 8px 15px; cursor: pointer; font-weight: bold;">CETAK STRUK</button>
        <a href="index.php" style="margin-left: 10px; color: red; text-decoration: none;">[KEMBALI]</a>
    </div>

    <div class="nota-box">
        <div class="header">
            <div class="title">BANG MAUL RENTAL</div>
            <div style="font-size: 0.7rem;">Cyber Gaming Hub - Padang</div>
            <div style="font-size: 0.7rem;">ID: #<?= $data['id_rental']; ?></div>
        </div>

        <div class="content">
            Tgl: <?= date('d/m/Y H:i', strtotime($data['tanggal_rental'])); ?><br>
            Cust: <?= $data['nama']; ?><br>
            ----------------------------<br>
            Unit: <?= $data['nama_ps']; ?><br>
            Durasi: <?= $data['jam_main']; ?> Jam<br>
            Harga: Rp <?= number_format($data['harga_per_jam'], 0, ',', '.'); ?>/jam<br>
            ----------------------------
        </div>

        <div class="total">
            TOTAL: Rp <?= number_format($data['total_harga'], 0, ',', '.'); ?>
        </div>

        <div class="footer">
            GGWP! JANGAN LUPA BALIK LAGI.<br>
            #MaulRentalSystem2026
        </div>
    </div>

</body>
</html>