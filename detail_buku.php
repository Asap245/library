<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';

session_start();

if(!isset($_GET['id'])){
    die("ID buku tidak ditemukan");
}

$id = (int)$_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT 
        buku.*,
        kategori.nama_kategori
    FROM buku
    LEFT JOIN kategori 
        ON buku.id_kategori = kategori.id
    WHERE buku.id = '$id'"
);

if(!$query){
    die(mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);

if(!$data){
    die("Data buku tidak ditemukan");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Buku</title>

<style>
body{
    font-family:Arial;
    background:#f5f5f5;
    padding:40px;
}

.container{
    max-width:1000px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    display:flex;
    gap:30px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.cover img{
    width:300px;
    border-radius:10px;
}

.detail{
    flex:1;
}

.info{
    margin-bottom:10px;
}

.label{
    font-weight:bold;
}

.btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:purple;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>

</head>
<body>

<div class="container">

<div class="cover">
<img src="uploads/cover/<?= $data['cover']; ?>" alt="cover">
</div>

<div class="detail">

<h1>Detail Buku</h1>

<div class="info">
<span class="label">Kode Buku:</span>
<?= $data['kode_buku']; ?>
</div>

<div class="info">
<span class="label">Pengarang:</span>
<?= $data['pengarang']; ?>
</div>

<div class="info">
<span class="label">Penerbit:</span>
<?= $data['penerbit']; ?>
</div>

<div class="info">
<span class="label">Tahun Terbit:</span>
<?= $data['tahun_terbit']; ?>
</div>

<div class="info">
<span class="label">Jumlah Halaman:</span>
<?= $data['jumlah_halaman']; ?>
</div>

<div class="info">
<span class="label">Kategori:</span>
<?= $data['nama_kategori']; ?>
</div>

<div class="info">
<span class="label">Stok:</span>
<?= $data['stok']; ?>
</div>

<h3>Sinopsis</h3>
<p><?= nl2br($data['sinopsis']); ?></p>

<?php
if(isset($_SESSION['role']) && $_SESSION['role'] == 'user' && $data['stok'] > 0){
?>

<?php } ?>

<br>

<?php
if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){
?>
<a href="admin/dashboard.php" class="btn">
Kembali
</a>
<?php } else { ?>
<a href="user/dashboard.php" class="btn">
Kembali
</a>
<?php } ?>

</div>

</div>

</body>
</html>