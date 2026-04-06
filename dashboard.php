<?php
session_start();
include '../config/database.php';
date_default_timezone_set('Asia/Jakarta');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("Location: ../index.php");
    exit();
}

// Menangkap filter dari URL
$tgl_pilih     = isset($_GET['tgl']) ? $_GET['tgl'] : date('Y-m-d');
$jenis_pilih   = isset($_GET['jenis']) ? $_GET['jenis'] : "Semua";

// Logika Query
$where = " WHERE 1=1 ";
if(!empty($tgl_pilih)) $where .= " AND DATE(t.jam_keluar) = '$tgl_pilih' ";
if($jenis_pilih != "Semua") $where .= " AND k.jenis_kendaraan = '$jenis_pilih' ";

$sql = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan 
        FROM transaksi t 
        JOIN kendaraan k ON t.kendaraan_id = k.id 
        $where 
        ORDER BY t.jam_keluar DESC";
$q = mysqli_query($conn, $sql);

$total_duit = 0;
$total_unit = mysqli_num_rows($q);
$data_laporan = [];
while($row = mysqli_fetch_assoc($q)) {
    $total_duit += $row['biaya'];
    $data_laporan[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard - FATHAN PARKIR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        html, body { height: 100%; margin: 0; padding: 0; overflow: hidden; }
        body { display: flex; flex-direction: column; background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .navbar { background: #1a1d20; border-bottom: 3px solid #0d6efd; flex-shrink: 0; }
        .wrapper { flex: 1; display: flex; flex-direction: column; padding: 15px; overflow: hidden; }
        .stat-header { flex-shrink: 0; margin-bottom: 15px; }
        .content-area { flex: 1; display: flex; gap: 15px; overflow: hidden; min-height: 0; }
        .sidebar { width: 280px; flex-shrink: 0; display: flex; flex-direction: column; }
        .card-filter { flex: 1; display: flex; flex-direction: column; background: white; border-radius: 12px; }
        .table-panel { flex: 1; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; flex-direction: column; overflow: hidden; }
        .table-scroll { flex: 1; overflow-y: auto; border-top: 1px solid #eee; }
        thead th { position: sticky; top: 0; background: #ffee00 !important; color: #333; z-index: 10; padding: 12px !important; border: none; }
        .badge-plat { font-family: monospace; background: #212529; color: #fff; padding: 4px 8px; border-radius: 4px; font-weight: bold; }
        footer { background: white; padding: 10px; text-align: center; font-size: 0.8rem; border-top: 1px solid #dee2e6; flex-shrink: 0; }
        
        /* Hilangkan elemen saat print kertas */
        @media print {
            .navbar, .sidebar, .stat-header, footer, .btn-export { display: none !important; }
            .wrapper { padding: 0; overflow: visible; }
            .content-area { display: block; }
            .table-panel { box-shadow: none; border: 1px solid #000; }
            .table-scroll { overflow: visible; }
            body { overflow: visible; height: auto; background: white; }
        }

        @media (max-width: 991px) {
            body { overflow: auto; height: auto; }
            .wrapper { overflow: visible; }
            .content-area { flex-direction: column; overflow: visible; }
            .sidebar { width: 100%; }
            .table-scroll { max-height: 500px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark p-2 shadow">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold small"><i class="bi bi-shield-shaded me-2"></i> OWNER DASHBOARD</span>
        <a href="../logout.php" class="btn btn-outline-danger btn-sm px-3">Logout</a>
    </div>
</nav>

<div class="wrapper">
    <div class="row g-2 stat-header">
        <div class="col-md-4">
            <div class="card p-2 border-start border-primary border-4 shadow-sm h-100">
                <small class="text-muted fw-bold" style="font-size: 0.65rem;">TOTAL PENDAPATAN</small>
                <h5 class="fw-bold text-success mb-0">Rp <?= number_format($total_duit, 0, ',', '.') ?></h5>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-2 border-start border-dark border-4 shadow-sm h-100">
                <small class="text-muted fw-bold" style="font-size: 0.65rem;">TOTAL UNIT</small>
                <h5 class="fw-bold mb-0"><?= $total_unit ?> Unit</h5>
            </div>
        </div>
        <div class="col-md-4 d-none d-md-flex align-items-center justify-content-end">
            <span class="badge bg-white text-dark border p-2 shadow-sm small">
                <i class="bi bi-calendar3 me-1 text-primary"></i> <?= empty($tgl_pilih) ? 'Seluruh Waktu' : date('d M Y', strtotime($tgl_pilih)) ?>
            </span>
        </div>
    </div>

    <div class="content-area">
        <div class="sidebar">
            <div class="card card-filter p-3 shadow-sm">
                <h6 class="fw-bold border-bottom pb-2 mb-3"><i class="bi bi-funnel"></i> Filter Laporan</h6>
                <form method="GET">
                    <div class="mb-3">
                        <label class="small fw-bold">TANGGAL</label>
                        <div class="input-group input-group-sm">
                            <input type="date" name="tgl" id="tglInput" class="form-control" value="<?= $tgl_pilih ?>">
                            <button type="button" class="btn btn-dark" onclick="document.getElementById('tglInput').value=''">X</button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">JENIS KENDARAAN</label>
                        <select name="jenis" class="form-select form-select-sm">
                            <option value="Semua">Semua Jenis</option>
                            <option value="Motor" <?= ($jenis_pilih == 'Motor') ? 'selected' : '' ?>>Motor</option>
                            <option value="Mobil" <?= ($jenis_pilih == 'Mobil') ? 'selected' : '' ?>>Mobil</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold btn-sm py-2 shadow-sm">PROSES FILTER</button>
                    
                    <hr>
                    
                    <a href="export_excel.php?tgl=<?= $tgl_pilih ?>&jenis=<?= $jenis_pilih ?>" class="btn btn-success w-100 btn-sm mb-2 fw-bold btn-export">
                        <i class="bi bi-file-earmark-excel"></i> Export ke Excel
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-light border w-100 btn-sm">
                        <i class="bi bi-printer"></i> Cetak PDF
                    </button>
                </form>
            </div>
        </div>

        <div class="table-panel">
            <div class="p-2 px-3 bg-light d-flex justify-content-between align-items-center">
                <small class="fw-bold text-muted text-uppercase">Detail Transaksi</small>
                <small class="text-muted small">Menampilkan <?= count($data_laporan) ?> data</small>
            </div>
            <div class="table-scroll">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead>
                        <tr class="small">
                            <th>PLAT NOMOR</th>
                            <th>JENIS</th>
                            <th>WAKTU KELUAR</th>
                            <th class="text-end px-4">BIAYA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($data_laporan)): 
                            foreach($data_laporan as $r): ?>
                            <tr>
                                <td><span class="badge-plat"><?= $r['plat_nomor'] ?></span></td>
                                <td class="small fw-semibold">
                                    <i class="bi bi-<?= ($r['jenis_kendaraan'] == 'Motor' ? 'bicycle' : 'car-front') ?> text-primary"></i> 
                                    <?= $r['jenis_kendaraan'] ?>
                                </td>
                                <td class="small text-muted"><?= date('H:i', strtotime($r['jam_keluar'])) ?></td>
                                <td class="text-end fw-bold text-success px-4">Rp <?= number_format($r['biaya'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="4" class="py-5 text-muted">Data tidak ditemukan untuk filter ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<footer>
    <strong>&copy; 2026 FATHAN 12 RPL SMK BINA INFORMATIKA</strong> | Sistem Parkir Digital
</footer>

</body>
</html>