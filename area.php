<?php
// logic simpan & update
if (isset($_POST['simpan_area'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_area']);
    $tipe = $_POST['tipe_kendaraan'];
    $kap  = $_POST['kapasitas'];
    $tarif = $_POST['tarif'];
    $id    = $_POST['id_area'];

    if (!empty($id)) {
        mysqli_query($conn, "UPDATE area SET nama_area='$nama', tipe_kendaraan='$tipe', kapasitas='$kap', tarif_per_jam='$tarif' WHERE id='$id'");
        $status = "Diperbarui";
    } else {
        mysqli_query($conn, "INSERT INTO area (nama_area, tipe_kendaraan, kapasitas, tarif_per_jam) VALUES ('$nama', '$tipe', '$kap', '$tarif')");
        $status = "Ditambahkan";
    }
    echo "<script>window.location='?page=area&msg=$status';</script>";
}

// Logic Hapus
if (isset($_GET['hapus'])) {
    $id_h = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM area WHERE id = '$id_h'");
    echo "<script>window.location='?page=area&msg=Dihapus';</script>";
}

// Data buat Edit
$id_e = ""; $n_e = ""; $t_e = ""; $k_e = ""; $tr_e = "";
if (isset($_GET['edit'])) {
    $id_e = $_GET['edit'];
    $de = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM area WHERE id = '$id_e'"));
    $n_e = $de['nama_area']; $t_e = $de['tipe_kendaraan']; $k_e = $de['kapasitas']; $tr_e = $de['tarif_per_jam'];
}
?>

<div class="container-fluid p-0">
    <div class="card shadow border-0 mb-4" style="border-radius: 20px;">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Pengaturan Harga per Basement (Regular & VIP)</h5>
            <form method="POST" class="row g-3 align-items-end">
                <input type="hidden" name="id_area" value="<?= $id_e ?>">
                <div class="col-md-3">
                    <label class="small fw-bold mb-1 text-muted">Nama Area</label>
                    <input type="text" name="nama_area" class="form-control rounded-3" value="<?= $n_e ?>" placeholder="Contoh: Vip Motor" required>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold mb-1 text-muted">Tipe</label>
                    <select name="tipe_kendaraan" class="form-select rounded-3" required>
                        <option value="Motor" <?= ($t_e == 'Motor') ? 'selected' : '' ?>>Motor</option>
                        <option value="Mobil" <?= ($t_e == 'Mobil') ? 'selected' : '' ?>>Mobil</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold mb-1 text-muted">Kapasitas</label>
                    <input type="number" name="kapasitas" class="form-control rounded-3" value="<?= $k_e ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold mb-1 text-success">Harga / Jam (Rp)</label>
                    <input type="number" name="tarif" class="form-control rounded-3" value="<?= $tr_e ?>" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="simpan_area" class="btn btn-primary w-100 fw-bold shadow-sm py-2" style="border-radius: 10px;">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow border-0" style="border-radius: 20px; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="bg-white">
                    <tr class="text-muted small uppercase" style="letter-spacing: 1px;">
                        <th class="py-4">Nama Area</th>
                        <th>Jenis</th>
                        <th>Kapasitas</th>
                        <th>Harga / Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    <?php 
                    $q = mysqli_query($conn, "SELECT * FROM area ORDER BY id ASC");
                    while($r = mysqli_fetch_assoc($q)): ?>
                    <tr>
                        <td class="fw-bold text-dark"><?= $r['nama_area'] ?></td>
                        <td>
                            <span class="badge <?= $r['tipe_kendaraan']=='Mobil' ? 'bg-info' : 'bg-warning' ?> text-dark px-3 rounded-pill" style="font-size: 11px;">
                                <?= $r['tipe_kendaraan'] ?>
                            </span>
                        </td>
                        <td class="text-muted small"><?= $r['kapasitas'] ?> Slot</td>
                        <td class="fw-bold text-success">Rp <?= number_format($r['tarif_per_jam']) ?></td>
                        <td style="width: 200px;">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="?page=area&edit=<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary px-3 fw-bold shadow-sm d-flex align-items-center gap-1" style="border-radius: 8px;">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <button onclick="confirmHapus(<?= $r['id'] ?>)" class="btn btn-sm btn-outline-danger px-3 fw-bold shadow-sm d-flex align-items-center gap-1" style="border-radius: 8px;">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmHapus(id) {
    Swal.fire({
        title: 'Hapus Area?',
        text: "Data yang dihapus nggak bisa balik lagi ya!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) { 
            window.location.href = '?page=area&hapus=' + id; 
        }
    })
}
</script>