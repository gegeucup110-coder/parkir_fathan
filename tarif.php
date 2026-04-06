<?php
if(isset($_POST['up_tarif'])){
    mysqli_query($conn, "UPDATE tarif SET harga='".$_POST['harga']."' WHERE id='".$_POST['id']."'");
    echo "<script>window.location.href='?page=tarif&msg=Tarif Diperbarui';</script>";
}
$m = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tarif WHERE id=1"));
$mb = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tarif WHERE id=2"));
?>
<h4 class="fw-bold mb-4">Pengaturan Tarif Parkir</h4>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4 border-0 shadow-sm">
            <h6 class="fw-bold">Motor / Jam</h6>
            <form method="POST"><input type="hidden" name="id" value="1">
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="harga" class="form-control" value="<?= $m['harga'] ?? 0 ?>">
                    <button name="up_tarif" class="btn btn-success">Update</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 border-0 shadow-sm">
            <h6 class="fw-bold">Mobil / Jam</h6>
            <form method="POST"><input type="hidden" name="id" value="2">
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="harga" class="form-control" value="<?= $mb['harga'] ?? 0 ?>">
                    <button name="up_tarif" class="btn btn-success">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>