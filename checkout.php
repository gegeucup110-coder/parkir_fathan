<?php
session_start();
include '../config/database.php';
date_default_timezone_set('Asia/Jakarta');

if(!isset($_SESSION['role'])) { header("Location: ../index.php"); exit(); }

$petugas = $_SESSION['user'] ?? 'Petugas';
$kode = isset($_GET['kode']) ? mysqli_real_escape_string($conn, $_GET['kode']) : '';

$res = mysqli_query($conn, "SELECT k.*, a.tarif_per_jam, a.nama_area, NOW() as jam_sekarang 
                            FROM kendaraan k 
                            JOIN area a ON k.id_area = a.id 
                            WHERE k.kode_parkir='$kode' AND k.status='parkir'");
$data = mysqli_fetch_assoc($res);

if(!$data) {
    echo "<script>alert('Tiket Tidak Ditemukan!'); window.location='dashboard.php';</script>";
    exit;
}

// Kalkulasi Durasi & Biaya
$masuk = new DateTime($data['jam_masuk']);
$sekarang = new DateTime($data['jam_sekarang']);
$diff = $masuk->diff($sekarang);
$total_jam = $diff->h + ($diff->days * 24);
if ($diff->i > 0) $total_jam++;
if ($total_jam == 0) $total_jam = 1;
$total_biaya = $total_jam * $data['tarif_per_jam'];

if(isset($_POST['bayar_final'])) {
    $uang_terima = $_POST['uang_terima'];
    $kembalian = $uang_terima - $total_biaya;
    
    if($kembalian >= 0) {
        $id_v = $data['id'];
        mysqli_query($conn, "INSERT INTO transaksi (kendaraan_id, jam_keluar, biaya, uang_bayar, uang_kembali) 
                             VALUES ('$id_v', NOW(), '$total_biaya', '$uang_terima', '$kembalian')");
        mysqli_query($conn, "UPDATE kendaraan SET status='selesai' WHERE id='$id_v'");
        $cetak = true;
    } else {
        $error_bayar = "Uang Pembayaran Kurang!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout - FATHAN PARKIR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; font-family: 'Inter', sans-serif; }
        .receipt { max-width: 400px; background: #fff; margin: 20px auto; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); font-family: 'Courier New', monospace; }
        .line { border-top: 1px dashed #eee; margin: 15px 0; }
        @media print { .no-print { display:none; } .receipt { box-shadow: none; margin: 0; padding: 0; width: 100%; } }
    </style>
</head>
<body>

<div class="container py-5">
    <?php if(!isset($cetak)): ?>
    <div class="card mx-auto" style="max-width: 450px; border-radius: 20px; border:none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <div class="bg-primary p-4 text-center text-white rounded-top-4">
            <h1 class="fw-bold mb-0"><?= $data['plat_nomor'] ?></h1>
            <small>KODE: <?= $data['kode_parkir'] ?></small>
        </div>
        <div class="card-body p-4">
            <div class="row text-center mb-4">
                <div class="col-6 border-end">
                    <small class="text-muted d-block">DURASI</small>
                    <span class="fw-bold fs-4"><?= $total_jam ?> Jam</span>
                </div>
                <div class="col-6">
                    <small class="text-muted d-block">TOTAL TAGIHAN</small>
                    <span class="fw-bold fs-4 text-danger">Rp <?= number_format($total_biaya) ?></span>
                </div>
            </div>
            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold text-muted">NOMINAL TUNAI</label>
                    <input type="number" name="uang_terima" class="form-control form-control-lg fw-bold text-primary" placeholder="0" required autofocus>
                    <?php if(isset($error_bayar)): ?><small class="text-danger fw-bold"><?= $error_bayar ?></small><?php endif; ?>
                </div>
                <button name="bayar_final" class="btn btn-primary btn-lg w-100 fw-bold py-3 mb-2">BAYAR & SELESAI</button>
                <a href="dashboard.php" class="btn btn-link w-100 text-muted text-decoration-none">Batal</a>
            </form>
        </div>
    </div>

    <?php else: ?>
    <div class="receipt">
        <div class="text-center">
            <h4 class="mb-0 fw-bold">FATHAN PARKIR</h4>
            <p class="small">Cibinong City Mall</p>
        </div>
        <div class="line"></div>
        <div class="small">
            <div class="d-flex justify-content-between"><span>KODE</span> <span><?= $kode ?></span></div>
            <div class="d-flex justify-content-between"><span>PLAT</span> <span><?= $data['plat_nomor'] ?></span></div>
            <div class="d-flex justify-content-between"><span>MASUK</span> <span><?= date('H:i', strtotime($data['jam_masuk'])) ?></span></div>
            <div class="d-flex justify-content-between"><span>KELUAR</span> <span><?= date('H:i') ?></span></div>
            <div class="d-flex justify-content-between"><span>DURASI</span> <span><?= $total_jam ?> JAM</span></div>
        </div>
        <div class="line"></div>
        <div class="fw-bold">
            <div class="d-flex justify-content-between"><span>TOTAL</span> <span>Rp <?= number_format($total_biaya) ?></span></div>
            <div class="d-flex justify-content-between"><span>BAYAR</span> <span>Rp <?= number_format($uang_terima) ?></span></div>
            <div class="d-flex justify-content-between"><span>KEMBALI</span> <span>Rp <?= number_format($kembalian) ?></span></div>
        </div>
        <div class="line"></div>
        <div class="text-center small">
            <p>PETUGAS: <?= $petugas ?></p>
            <strong>TERIMA KASIH</strong>
        </div>
        <div class="no-print mt-4">
            <button onclick="window.print()" class="btn btn-dark w-100 py-2 mb-2">CETAK</button>
            <a href="dashboard.php" class="btn btn-outline-secondary w-100">KEMBALI</a>
        </div>
    </div>
    <script>window.onload = function() { window.print(); }</script>
    <?php endif; ?>
</div>

</body>
</html>