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

$error = "";

$kategori = mysqli_query(
$conn,
"SELECT * FROM kategori"
);

if(isset($_POST['simpan'])){

    $kode = "BK-" . time();

    $judul = trim($_POST['judul']);

    $pengarang = trim($_POST['pengarang']);

    $penerbit = trim($_POST['penerbit']);

    $tahun = $_POST['tahun'];

    $halaman = $_POST['halaman'];

    $stok = $_POST['stok'];

    $sinopsis = trim($_POST['sinopsis']);

    $id_kategori = $_POST['id_kategori'];

    $cover = $_FILES['cover']['name'];

    if($cover != ""){

        $tmp = $_FILES['cover']['tmp_name'];

        $ext = strtolower(
            pathinfo(
                $cover,
                PATHINFO_EXTENSION
            )
        );

        $allowed = ['jpg','jpeg','png'];

        if(!in_array($ext, $allowed)){

            $error = "Cover harus JPG atau PNG";

        } else {

            $newName =
            time() . "-" . rand(100,999)
            . "." . $ext;

            move_uploaded_file(
                $tmp,
                "../uploads/cover/" . $newName
            );

            $cover = $newName;
        }

    } else {

        $cover = "default.png";
    }

    if($error == ""){

        $stmt = mysqli_prepare(

        $conn,

        "INSERT INTO buku
        (
        kode_buku,
        judul,
        pengarang,
        penerbit,
        tahun_terbit,
        jumlah_halaman,
        stok,
        sinopsis,
        cover,
        id_kategori
        )

        VALUES

        (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(

        $stmt,

        "ssssiiissi",

        $kode,
        $judul,
        $pengarang,
        $penerbit,
        $tahun,
        $halaman,
        $stok,
        $sinopsis,
        $cover,
        $id_kategori
        );

        $query = mysqli_stmt_execute($stmt);

        if($query){

            header("Location: dashboard.php");
            exit();

        } else {

            $error = "Gagal menambah buku";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link
rel="stylesheet"
href="../assets/css/style.css">
    <title>Tambah Buku</title>
</head>
<div class="navbar">

<div class="logo">

Admin Perpustakaan

</div>

<div class="menu">

<a href="dashboard.php" class="btn">
Kembali
</a>

<a href="../auth/logout.php">
Logout
</a>

</div>

</div>

<div class="container">

<div class="form-box">

<h1 class="page-title">

Tambah Buku

</h1>

<form
method="POST"
enctype="multipart/form-data">

<div class="form-group">

<label>Judul</label>

<input
type="text"
name="judul">

</div>

<div class="form-group">

<label>Pengarang</label>

<input
type="text"
name="pengarang">

</div>

<div class="form-group">

<label>Penerbit</label>

<input
type="text"
name="penerbit">

</div>

<div class="form-group">

<label>Tahun Terbit</label>

<input
type="number"
name="tahun_terbit">

</div>

<div class="form-group">

<label>Jumlah Halaman</label>

<input
type="number"
name="jumlah_halaman">

</div>

<div class="form-group">

<label>Stok</label>

<input
type="number"
name="stok">

</div>

<div class="form-group">

<label>Sinopsis</label>

<textarea
name="sinopsis"
rows="5"></textarea>

</div>

<div class="form-group">

<label>Cover</label>

<input
type="file"
name="cover">

</div>

<button
type="submit"
name="simpan"
class="btn">

Simpan Buku

</button>

</form>

</div>

</div>
</html>