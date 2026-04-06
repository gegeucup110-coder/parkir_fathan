<?php
// Ambil pilihan filter dari URL, defaultnya "Semua"
$filter_status = isset($_GET['status_filter']) ? $_GET['status_filter'] : 'Semua';

// Logika Query dengan Filter
$where_clause = "";
if ($filter_status == 'parkir') {
    $where_clause = " WHERE status='parkir' ";
} elseif ($filter_status == 'selesai') {
    $where_clause = " WHERE status='selesai' ";
}

// PROSES HAPUS
if(isset($_GET['hapus_ken'])){
    $id_hapus = mysqli_real_escape_string($conn, $_GET['hapus_ken']);
    mysqli_query($conn, "DELETE FROM kendaraan WHERE id='$id_hapus'");
    echo "<script>window.location.href='?page=kendaraan&msg=Data Kendaraan Berhasil Dihapus';</script>";
}
?>

<?php if (isset($_GET['msg'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= urldecode($_GET['msg']) ?>',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.history.replaceState({}, document.title, window.location.pathname + "?page=kendaraan&status_filter=<?= $filter_status ?>");
        });
    });
</script>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Log Kendaraan Terdaftar</h4>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2">
            <input type="hidden" name="page" value="kendaraan">
            <select name="status_filter" class="form-select form-select-sm border-0 shadow-sm" onchange="this.form.submit()" style="width: 150px; border-radius: 10px;">
                <option value="Semua" <?= $filter_status == 'Semua' ? 'selected' : '' ?>>-- Semua Status --</option>
                <option value="parkir" <?= $filter_status == 'parkir' ? 'selected' : '' ?>>Sedang Parkir</option>
                <option value="selesai" <?= $filter_status == 'selesai' ? 'selected' : '' ?>>Sudah Keluar</option>
            </select>
        </form>
        <span class="badge bg-dark px-3 py-2 d-flex align-items-center" style="border-radius: 10px;">Total: <?= mysqli_num_rows(mysqli_query($conn, "SELECT id FROM kendaraan $where_clause")) ?></span>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark sticky-top">
                <tr class="text-center">
                    <th class="py-3">Kode</th>
                    <th class="py-3">Plat Nomor</th>
                    <th class="py-3">Jenis</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php 
                $q = mysqli_query($conn, "SELECT * FROM kendaraan $where_clause ORDER BY id DESC");
                if(mysqli_num_rows($q) > 0){
                    while($d = mysqli_fetch_assoc($q)): ?>
                    <tr>
                        <td class="py-3"><b><?= $d['kode_parkir'] ?></b></td>
                        <td class="fw-bold text-primary text-uppercase"><?= $d['plat_nomor'] ?></td>
                        <td class="text-capitalize"><?= $d['jenis_kendaraan'] ?></td>
                        <td>
                            <?php if($d['status'] == 'parkir'): ?>
                                <span class="badge px-3 py-2 rounded-pill bg-warning text-dark animate__animated animate__pulse animate__infinite">
                                    <i class="bi bi-p-circle-fill me-1"></i> PARKIR
                                </span>
                            <?php else: ?>
                                <span class="badge px-3 py-2 rounded-pill bg-success">
                                    <i class="bi bi-check-circle-fill me-1"></i> SELESAI
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button onclick="hapusKen('<?= $d['id'] ?>', '<?= $d['plat_nomor'] ?>')" class="btn btn-light btn-sm px-3 rounded-pill border shadow-sm text-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; 
                } else {
                    echo "<tr><td colspan='5' class='py-5 text-muted'><i>Tidak ada data kendaraan dengan status ini.</i></td></tr>";
                } ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function hapusKen(id, plat) {
    Swal.fire({
        title: 'Hapus Log?',
        text: "Data kendaraan " + plat + " akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((r) => { 
        if(r.isConfirmed) window.location.href='?page=kendaraan&status_filter=<?= $filter_status ?>&hapus_ken='+id; 
    });
}
</script>