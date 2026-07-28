<?php

include '../config/koneksi.php';

session_start();

if(
!isset($_SESSION['role']) ||
$_SESSION['role'] != 'user'
){
    header("Location: ../auth/login.php");
    exit();
}

$id_buku = $_GET['id'];

$id_user = $_SESSION['id_user'];

$cek = mysqli_query(

$conn,

"SELECT * FROM buku
WHERE id='$id_buku'"
);

$buku = mysqli_fetch_assoc($cek);

if($buku['stok'] <= 0){

    die("Stok habis");
}

$tanggal_pinjam = date('Y-m-d');

$tanggal_kembali =
date(
'Y-m-d',
strtotime('+7 days')
);

$query = mysqli_query(

$conn,

"INSERT INTO peminjaman
(
id_user,
id_buku,
tanggal_pinjam,
tanggal_kembali,
status
)

VALUES

(
'$id_user',
'$id_buku',
'$tanggal_pinjam',
'$tanggal_kembali',
'dipinjam'
)"
);

if($query){

    mysqli_query(

    $conn,

    "UPDATE buku
    SET stok = stok - 1
    WHERE id='$id_buku'"
    );

    header("Location: peminjaman_saya.php");
    exit();
}
?>