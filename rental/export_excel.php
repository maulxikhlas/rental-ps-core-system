<?php
include '../koneksi.php';

// Header sakti biar browser otomatis download jadi file Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Rental_Bang_Maul.xls");
?>

<center>
    <h2 style="margin: 0;">LAPORAN TRANSAKSI RENTAL PS</h2>
    <p style="margin: 5px 0 20px 0;">Audit Data Real-Time - Core System v1.0</p>
</center>

<table border="1">
    <thead style="background-color: #00f7ff; font-weight: bold;">
        <tr>
            <th width="50">NO</th>
            <th width="150">TANGGAL RENTAL</th>
            <th width="200">NAMA PELANGGAN</th>
            <th width="120">UNIT PS</th>
            <th width="100">DURASI</th>
            <th width="150">TOTAL HARGA</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        // Query Join buat narik data lengkap dari 3 tabel
        $query = "SELECT rental.*, pelanggan.nama, ps.nama_ps 
                  FROM rental 
                  JOIN pelanggan ON rental.id_pelanggan = pelanggan.id_pelanggan 
                  JOIN ps ON rental.id_ps = ps.id_ps 
                  ORDER BY id_rental DESC";
        
        $res = mysqli_query($conn, $query);
        while($d = mysqli_fetch_array($res)):
        ?>
        <tr>
            <td align="center"><?= $no++; ?></td>
            <td><?= date('d/m/Y H:i', strtotime($d['tanggal_rental'])); ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['nama_ps']; ?></td>
            <td align="center"><?= $d['jam_main']; ?> Jam</td>
            <td align="right">Rp <?= number_format($d['total_harga'], 0, ',', '.'); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>