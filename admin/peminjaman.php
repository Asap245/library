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

$query = mysqli_query(

$conn,

"SELECT

peminjaman.*,

users.nama,

buku.judul,
buku.cover

FROM peminjaman

JOIN users
ON peminjaman.id_user = users.id

JOIN buku
ON peminjaman.id_buku = buku.id

ORDER BY peminjaman.id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>
</head>
<body>

<h1>Data Peminjaman</h1>

<a href="dashboard.php">
Kembali
</a>

<hr>

<table border="1" cellpadding="10">

<tr>

<th>Cover</th>
<th>User</th>
<th>Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Dikembalikan</th>
<th>Status</th>
<th>Denda</th>

</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>

<td>

<img
src="../uploads/cover/<?= $row['cover']; ?>"
width="80">

</td>

<td><?= $row['nama']; ?></td>

<td><?= $row['judul']; ?></td>

<td><?= $row['tanggal_pinjam']; ?></td>

<td><?= $row['tanggal_kembali']; ?></td>

<td>

<?= $row['tanggal_dikembalikan']; ?>

</td>

<td><?= $row['status']; ?></td>

<td>

Rp <?= number_format($row['denda']); ?>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>