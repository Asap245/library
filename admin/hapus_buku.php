<?php

include '../config/koneksi.php';

session_start();

if(
!isset($_SESSION['role']) ||
$_SESSION['role'] != 'admin'
){
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM buku WHERE id='$id'"
);

header("Location: dashboard.php");
exit();

?>