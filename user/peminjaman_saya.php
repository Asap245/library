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

$id_user = $_SESSION['id_user'];
$hari_ini = date('Y-m-d');

$cek_telat = mysqli_query(

$conn,

"SELECT * FROM peminjaman

WHERE

status='dipinjam'

AND

tanggal_kembali < '$hari_ini'"
);

while($telat = mysqli_fetch_assoc($cek_telat)){

    $selisih = (

    strtotime($hari_ini)

    -

    strtotime($telat['tanggal_kembali'])

    ) / 86400;

    $denda = $selisih * 2000;

    mysqli_query(

    $conn,

    "UPDATE peminjaman

    SET

    status='terlambat',
    denda='$denda'

    WHERE id='".$telat['id']."'"
    );
}

$query = mysqli_query(

$conn,

"SELECT peminjaman.*,
buku.judul,
buku.cover

FROM peminjaman

JOIN buku
ON peminjaman.id_buku = buku.id

WHERE peminjaman.id_user='$id_user'

ORDER BY peminjaman.id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>
    <link
rel="stylesheet"
href="../assets/css/style.css">
    <title>Peminjaman Saya</title>
</head>
<div class="navbar">

<div class="logo">

Perpustakaan

</div>

<div class="menu">

<a href="dashboard.php">
Kembali
</a>



<a href="../auth/logout.php">
Logout
</a>

</div>

</div>

<div class="container">

<h1 class="page-title">

Peminjaman Saya

</h1>

<div class="grid">

<?php
while($row = mysqli_fetch_assoc($query)){
?>

<div class="card">

<div class="card-body">

<div class="card-title">

<?= $row['judul']; ?>

</div>

<div class="card-text">

Tanggal Pinjam:
<br>

<?= $row['tanggal_pinjam']; ?>

</div>

<div class="card-text">

Tanggal Kembali:
<br>

<?= $row['tanggal_kembali']; ?>

</div>

<div class="card-text">

Status:
<br>

<?php

if($row['status'] == 'dipinjam'){

echo "

<span style='color:orange;font-weight:bold;'>

Dipinjam

</span>

";

} else {

echo "

<span style='color:green;font-weight:bold;'>

Dikembalikan

</span>

";
}
?>

</div>

<div class="card-text">

Denda:
<br>

<strong>

Rp
<?= number_format($row['denda']); ?>

</strong>

</div>

<?php

if(
$row['status'] == 'dipinjam'
){
?>

<div style="margin-top:15px;">

<a
href="kembalikan.php?id=<?= $row['id']; ?>"
class="btn btn-danger">

Kembalikan Buku

</a>

</div>

<?php } ?>
<?php

if(
$row['status'] == 'dipinjam'
){

?>

<div style="margin-top:15px;">

<span
style="
background:red;
color:white;
padding:8px 12px;
border-radius:5px;
">

Sedang Dipinjam

</span>

</div>

<?php } ?>

</div>

</div>

<?php } ?>

</div>

</div>
</html>