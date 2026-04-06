<?php
include '../config/database.php';
session_start(); 

if (!isset($_GET['kode'])) {
    die("Kode tidak ditemukan.");
}

$kode = mysqli_real_escape_string($conn, $_GET['kode']);
$query = mysqli_query($conn, "SELECT k.*, a.nama_area FROM kendaraan k 
                               JOIN area a ON k.id_area = a.id 
                               WHERE k.kode_parkir = '$kode'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data parkir tidak ditemukan di database.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk-<?= $data['kode_parkir'] ?></title>
    <style>
        @page { 
            size: 58mm auto; 
            margin: 0; 
        }
        body { 
            font-family: 'Courier New', Courier, monospace; 
            width: 48mm;  
            margin: 0 auto; 
            padding: 5px; 
            font-size: 11px; 
            line-height: 1.1;
            text-align: center;
        }
        .header { font-weight: bold; font-size: 12px; }
        .divider { border-top: 1px dashed #000; margin: 4px 0; }
        .kode-box { 
            font-size: 20px; 
            font-weight: bold; 
            border: 1px solid #000; 
            margin: 5px 0; 
            padding: 2px;
            display: block;
        }
        .plat { font-size: 14px; font-weight: bold; }
        .footer { font-size: 9px; margin-top: 5px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print();">

    <div class="header">
        FATHAN PARKIR<br>
        <span style="font-size: 9px;">Cibinong City Mall</span>
    </div>
    
    <div class="divider"></div>
    <div style="font-size: 9px;">TIKET MASUK</div>
    
    <div class="kode-box"><?= $data['kode_parkir'] ?></div>
    
    <div class="plat"><?= $data['plat_nomor'] ?></div>
    <div>Area: <?= $data['nama_area'] ?></div>
    
    <div class="divider"></div>
    
    <div style="text-align: left; font-size: 9px;">
        Tgl: <?= date('d/m/y H:i', strtotime($data['jam_masuk'])) ?><br>
        Kasir: <?= $_SESSION['nama'] ?? 'Admin' ?>
    </div>
    
    <div class="divider"></div>
    
    <div class="footer">
        SIMPAN TIKET INI<br>
        Denda Hilang: Rp 50rb<br>
        --- Terima Kasih ---
    </div>

    <div class="no-print" style="margin-top: 10px;">
        <button onclick="window.print()">Cetak</button>
        <button onclick="window.close()">Tutup</button>
    </div>

</body>
</html>