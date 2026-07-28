<?php

include '../config/koneksi.php';

session_start();

if(
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'admin'
){
    header("Location: ../auth/login.php");
    exit();
}

$limit = 5;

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

if($search != ""){

    $where = "
    WHERE
    buku.judul LIKE '%$search%'
    OR
    buku.pengarang LIKE '%$search%'
    ";
}

$total_query = mysqli_query(

$conn,

"SELECT COUNT(*) as total

FROM buku

$where"
);

$total_data =
mysqli_fetch_assoc($total_query)['total'];

$total_page =
ceil($total_data / $limit);

if($search != ""){

$query = mysqli_query(

$conn,

"SELECT

buku.*,
kategori.nama_kategori

FROM buku

LEFT JOIN kategori
ON buku.id_kategori = kategori.id

WHERE

buku.judul LIKE '%$search%'

OR

buku.pengarang LIKE '%$search%'

ORDER BY

CASE

WHEN buku.judul LIKE '$search%' THEN 1

WHEN buku.pengarang LIKE '$search%' THEN 2

ELSE 3

END,

buku.judul ASC

LIMIT $start, $limit"
);

} else {

$query = mysqli_query(

$conn,

"SELECT

buku.*,
kategori.nama_kategori

FROM buku

LEFT JOIN kategori
ON buku.id_kategori = kategori.id

ORDER BY buku.id DESC

LIMIT $start, $limit"
);

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>
Dashboard Admin
</title>

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="navbar">

<div class="logo">

Admin Perpustakaan

</div>

<div class="menu">


<a href="tambah_buku.php">
Tambah Buku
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

<form method="GET" class="search-box">

<input
type="text"
name="search"
placeholder="Cari judul atau pengarang..."
value="<?= $search; ?>">

<button
type="submit"
class="search-btn">

Cari

</button>

<a
href="dashboard.php"
class="reset-btn">

Reset

</a>

</form>
<table>

<tr>

<th>No</th>
<th>Cover</th>
<th>Judul</th>
<th>Pengarang</th>
<th>Kategori</th>
<th>Stok</th>
<th>Aksi</th>

</tr>

<?php

$no = $start + 1;

while($row = mysqli_fetch_assoc($query)){

?>

<tr>

<td>

<?= $no++; ?>

</td>

<td>

<img
src="../uploads/cover/<?= $row['cover']; ?>"
class="cover-img">
</td>

<td>

<a
href="../detail_buku.php?id=<?= $row['id']; ?>">

<?= $row['judul']; ?>

</a>

</td>

<td>

<?= $row['pengarang']; ?>

</td>

<td>

<?= $row['nama_kategori']; ?>

</td>

<td>

<?= $row['stok']; ?>

</td>

<td class="flex">

<a
href="edit_buku.php?id=<?= $row['id']; ?>"
class="btn btn-warning">

Edit

</a>

<a
href="hapus_buku.php?id=<?= $row['id']; ?>"
class="btn btn-danger"
onclick="return confirm('Yakin hapus buku?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<?php for($i=1; $i <= $total_page; $i++){ ?>

<a
href="?page=<?= $i; ?>&search=<?= $search; ?>"
class="btn">

<?= $i; ?>

</a>

<?php } ?>

</div>

<script>

const searchInput =
document.querySelector(
'input[name="search"]'
);

searchInput.addEventListener(
'input',
function(){

    if(this.value == ''){

        window.location =
        'dashboard.php';
    }
});

</script>

</body>
</html>