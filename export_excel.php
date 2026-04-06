<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    exit("Akses Ditolak");
}

// Ambil filter dari URL agar data yang di Excel sama dengan yang di Filter
$tgl_pilih     = isset($_GET['tgl']) ? $_GET['tgl'] : date('Y-m-d');
$jenis_pilih   = isset($_GET['jenis']) ? $_GET['jenis'] : "Semua";

$where = " WHERE 1=1 ";
if(!empty($tgl_pilih)) $where .= " AND DATE(t.jam_keluar) = '$tgl_pilih' ";
if($jenis_pilih != "Semua") $where .= " AND k.jenis_kendaraan = '$jenis_pilih' ";

$sql = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan 
        FROM transaksi t 
        JOIN kendaraan k ON t.kendaraan_id = k.id 
        $where 
        ORDER BY t.jam_keluar DESC";
$q = mysqli_query($conn, $sql);

// PERINTAH DOWNLOAD EXCEL
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Parkir_".($tgl_pilih ? $tgl_pilih : 'SemuaWaktu').".xls");
?>

<center>
    <h2>LAPORAN TRANSAKSI FATHAN PARKIR</h2>
    <p>Tanggal: <?= $tgl_pilih ? $tgl_pilih : 'Seluruh Waktu' ?> | Jenis: <?= $jenis_pilih ?></p>
</center>

<table border="1">
    <thead>
        <tr>
            <th>NO</th>
            <th>PLAT NOMOR</th>
            <th>JENIS</th>
            <th>WAKTU KELUAR</th>
            <th>BIAYA (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        $total = 0;
        while($r = mysqli_fetch_assoc($q)): 
            $total += $r['biaya'];
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $r['plat_nomor'] ?></td>
            <td><?= $r['jenis_kendaraan'] ?></td>
            <td><?= date('H:i:s', strtotime($r['jam_keluar'])) ?></td>
            <td><?= $r['biaya'] ?></td>
        </tr>
        <?php endwhile; ?>
        <tr>
            <td colspan="4" align="right"><b>TOTAL PENDAPATAN</b></td>
            <td><b><?= $total ?></b></td>
        </tr>
    </tbody>
</table>