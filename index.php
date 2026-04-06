<?php
session_start();
include 'config/database.php';

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = md5($_POST['password']);
    
    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");
    
    if (mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);
        $_SESSION['role'] = $d['role'];
        $_SESSION['user'] = $d['username'];
        
        // Otomatis redirect ke folder: admin/ petugas/ atau owner/
        header("Location: " . $d['role'] . "/dashboard.php");
        exit(); // Bagus dikasih exit setelah header redirect
    } else { 
        $err = "Username atau Password Salah!"; 
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - FATHAN2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #6c757d 0%, #343a40 100%); }
        .login-card { border-radius: 15px; border: none; }
    </style>
</head>
<body class="d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="card login-card bg-white p-4 shadow-lg mx-auto" style="max-width: 400px;">
            <h3 class="text-center mb-1 fw-bold text-primary">Fathan Parkir</h3>
            <p class="text-center text-muted small mb-4">Basement CCM Management</p>
            
            <?php if(isset($err)): ?>
                <div class="alert alert-danger text-center py-2 small"><?= $err ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                </div>
                <button name="login" class="btn btn-primary w-100 shadow-sm py-2">Masuk ke Dashboard</button>
            </form>
            
            <div class="text-center mt-4 text-muted" style="font-size: 10px;">
                &copy; 2026 <b>FATHAN12RPLSMKBINAINFORMATIKA</b>
            </div>
        </div>
    </div>
</body>
</html>