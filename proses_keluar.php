<?php
session_start();
include '../config/database.php';

if (isset($_GET['kode'])) {
    $kode = mysqli_real_escape_string($conn, $_GET['kode']);
    header("Location: checkout.php?kode=$kode");
    exit;
} else {
    header("Location: dashboard.php");
    exit;
}
?>