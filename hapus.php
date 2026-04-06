<?php
session_start();
include '../config/database.php';
if($_SESSION['role'] != 'admin') exit();

$id = $_GET['id'];
$type = $_GET['type'];

if($type == 'user') {
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
} else {
    mysqli_query($conn, "DELETE FROM kendaraan WHERE id='$id'");
}
header("Location: dashboard.php");
?>