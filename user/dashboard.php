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



$limit = 8;

$page = isset($_GET['page'])
? (int)$_GET['page']
: 1;

if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;


$search = isset($_GET['search'])
? trim($_GET['search'])
: '';

$where = "";

if($search != ''){

    $where = "

    WHERE

    buku.judul LIKE '%$search%'

    OR

    buku.pengarang LIKE '%$search%'
    ";
}

$query_total = mysqli_query(

$conn,

"SELECT COUNT(*) as total

FROM buku

$where"
);

$total_data =
mysqli_fetch_assoc($query_total)['total'];

$total_page =
ceil($total_data / $limit);


$query = mysqli_query(

$conn,

"SELECT
buku.*,
kategori.nama_kategori

FROM buku

JOIN kategori
ON buku.id_kategori = kategori.id

$where

ORDER BY buku.id DESC

LIMIT $start,$limit"
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Dashboard User
</title>

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="navbar">

<div class="logo">
Perpustakaan
</div>

<div class="menu">

<a href="peminjaman_saya.php">
Peminjaman Saya
</a>

<a href="../auth/logout.php">
Logout
</a>

</div>

</div>

<div class="container">

<h1 class="page-title">
Daftar Buku
</h1>

<form
method="GET"
class="search-wrapper">

<div class="search-modern">

<input
type="text"
name="search"
placeholder="Cari judul atau pengarang..."
value="<?= htmlspecialchars($search); ?>">

<button type="submit">

Cari

</button>

<?php if($search != ''){ ?>

<a
href="dashboard.php"
class="reset-search">

Reset

</a>

<?php } ?>

</div>

</form>


<div class="grid">

<?php

if(mysqli_num_rows($query) > 0){

while($row = mysqli_fetch_assoc($query)){

?>

<div class="card">

<img
src="../uploads/cover/<?= $row['cover']; ?>">

<div class="card-body">

<div class="card-title">

<?= $row['judul']; ?>

</div>

<div class="card-text">

<?= $row['pengarang']; ?>

</div>

<div class="card-text">

Kategori:
<?= $row['nama_kategori']; ?>

</div>

<div class="card-text">

Stok:
<?= $row['stok']; ?>

</div>

<div class="flex">

<a
href="../detail_buku.php?id=<?= $row['id']; ?>"
class="btn">

Detail

</a>

<?php if($row['stok'] > 0){ ?>

<a
href="pinjam.php?id=<?= $row['id']; ?>"
class="btn btn-success">

Pinjam

</a>

<?php } else { ?>

<span
style="
background:red;
color:white;
padding:10px;
border-radius:8px;
font-size:14px;
">

Stok Habis

</span>

<?php } ?>

</div>

</div>

</div>

<?php
}
} else {
?>

<div
style="
color:white;
font-size:18px;
">

Buku tidak ditemukan.

</div>

<?php } ?>

</div>

<div
style="
margin-top:35px;
display:flex;
gap:10px;
flex-wrap:wrap;
justify-content:center;
">

<?php
for($i = 1; $i <= $total_page; $i++){
?>

<a
href="?page=<?= $i; ?>&search=<?= urlencode($search); ?>"
class="btn"

<?=

($page == $i)

?

"style='background:#c77dff;'"

:

''

?>

>

<?= $i; ?>

</a>

<?php } ?>

</div>

</div>

</body>
</html>