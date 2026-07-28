<?php

include '../config/koneksi.php';

session_start();

if(
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'user'
){
    header(
    "Location: ../auth/login.php"
    );

    exit();
}

$id = $_GET['id'];

$query = mysqli_query(

$conn,

"SELECT * FROM peminjaman
WHERE id='$id'"
);

$data = mysqli_fetch_assoc($query);

if($data){

    $tanggal_kembali =
    date('Y-m-d');

    $batas_kembali =
    $data['tanggal_kembali'];

    $denda = 0;

    if(
    strtotime($tanggal_kembali)
    >
    strtotime($batas_kembali)
    ){

        $selisih =

        (
        strtotime($tanggal_kembali)
        -
        strtotime($batas_kembali)
        )

        / (60 * 60 * 24);

        $denda = $selisih * 2000;
    }

    mysqli_query(

    $conn,

    "UPDATE peminjaman SET

    status='dikembalikan',

    denda='$denda'

    WHERE id='$id'"
    );

    mysqli_query(

    $conn,

    "UPDATE buku SET

    stok = stok + 1

    WHERE id='
    ".$data['id_buku']."'
    "
    );
}

header(
"Location: peminjaman_saya.php"
);