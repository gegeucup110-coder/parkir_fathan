<?php
// 1. LOGIC PHP (Proses Simpan, Edit, Hapus)
if (isset($_POST['simpan_user'])) {
    $u  = mysqli_real_escape_string($conn, $_POST['username']);
    $r  = mysqli_real_escape_string($conn, $_POST['role']);
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $p  = $_POST['password'];

    if (empty($id)) {
        $p_md5 = md5($p);  
        $query = "INSERT INTO users (username, password, role) VALUES ('$u', '$p_md5', '$r')";
        $m = "User $u berhasil ditambahkan!";
    } else {
        $qp = "";
        if (!empty($p)) {
            $p_md5 = md5($p);
            $qp = ", password='$p_md5'";
        }
        $query = "UPDATE users SET username='$u', role='$r' $qp WHERE id='$id'";
        $m = "Data $u berhasil diperbarui!";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>window.location.href='?page=user&msg=".urlencode($m)."';</script>";
    }
}

if (isset($_GET['hapus_user'])) {
    $id_hapus = mysqli_real_escape_string($conn, $_GET['hapus_user']);
    mysqli_query($conn, "DELETE FROM users WHERE id='$id_hapus'");
    echo "<script>window.location.href='?page=user&msg=User berhasil dihapus!';</script>";
}

$e = ['id' => '', 'username' => '', 'role' => ''];
if (isset($_GET['edit_user'])) {
    $id_edit = mysqli_real_escape_string($conn, $_GET['edit_user']);
    $re = mysqli_query($conn, "SELECT * FROM users WHERE id='$id_edit'");
    if ($re && mysqli_num_rows($re) > 0) {
        $e = mysqli_fetch_assoc($re);
    }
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
            window.history.replaceState({}, document.title, window.location.pathname + "?page=user");
        });
    });
</script>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Manajemen User</h4>
    <span class="badge bg-primary px-3 py-2 rounded-pill">Total User: <?= mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users")) ?></span>
</div>

<div class="card p-4 border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <form method="POST" action="?page=user" class="row g-3">
        <input type="hidden" name="id" value="<?= $e['id'] ?>">
        <div class="col-md-4">
            <label class="small fw-bold text-muted mb-2">Username</label>
            <input type="text" name="username" class="form-control bg-light border-0 shadow-none py-2" value="<?= $e['username'] ?>" required placeholder="Masukkan username...">
        </div>
        <div class="col-md-3">
            <label class="small fw-bold text-muted mb-2">Password</label>
            <input type="password" name="password" class="form-control bg-light border-0 shadow-none py-2" <?= $e['id']?'':'required' ?> placeholder="<?= $e['id']?'Kosongkan jika tetap':'Wajib diisi' ?>">
        </div>
        <div class="col-md-3">
            <label class="small fw-bold text-muted mb-2">Role / Akses</label>
            <select name="role" class="form-select bg-light border-0 shadow-none py-2" required>
                <option value="" disabled <?= $e['id']==''?'selected':'' ?>>-- Pilih Jabatan --</option>
                <option value="owner" <?= $e['role']=='owner'?'selected':'' ?>>Owner</option>
                <option value="admin" <?= $e['role']=='admin'?'selected':'' ?>>Admin</option>
                <option value="kasir" <?= $e['role']=='kasir'?'selected':'' ?>>Kasir</option>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button name="simpan_user" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                <?= $e['id'] ? '<i class="bi bi-save me-1"></i> Update' : '<i class="bi bi-plus-lg me-1"></i> Simpan' ?>
            </button>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
    <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark sticky-top">
                <tr>
                    <th class="text-center py-3" width="70">No</th>
                    <th class="py-3">Username</th>
                    <th class="py-3">Hak Akses</th>
                    <th class="text-center py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no=1; 
                // Urutan Tetap: Owner > Admin > Kasir
                $sql_user = "SELECT * FROM users ORDER BY FIELD(role, 'owner', 'admin', 'kasir'), id ASC";
                $q = mysqli_query($conn, $sql_user); 
                while($d = mysqli_fetch_assoc($q)): 
                ?>
                <tr>
                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                    <td>
                        <span class="fw-bold text-dark ps-2"><?= $d['username'] ?></span>
                    </td>
                    <td>
                        <?php 
                        $badge_color = 'bg-dark';
                        if($d['role'] == 'admin') $badge_color = 'bg-danger';
                        if($d['role'] == 'kasir') $badge_color = 'bg-info text-dark';
                        ?>
                        <span class="badge px-3 py-2 rounded-pill <?= $badge_color ?>">
                            <?= strtoupper($d['role']) ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group shadow-sm" role="group">
                            <a href="?page=user&edit_user=<?= $d['id'] ?>" class="btn btn-warning btn-sm text-white px-3">Edit</a>
                            <button onclick="hapusUser('<?= $d['id'] ?>', '<?= $d['username'] ?>')" class="btn btn-danger btn-sm px-3">Hapus</button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function hapusUser(id, n) {
    Swal.fire({ 
        title: 'Hapus User?', 
        text: "Anda akan menghapus akun '" + n + "' secara permanen!", 
        icon: 'warning', 
        showCancelButton: true, 
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((r) => { 
        if(r.isConfirmed) window.location.href="?page=user&hapus_user="+id; 
    });
}
</script>