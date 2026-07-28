<?php

include '../config/koneksi.php';

session_start();

if(
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'admin'
){
    header(
    "Location: ../auth/login.php"
    );

    exit();
}

$id = $_GET['id'];

$query = mysqli_query(

$conn,

"SELECT * FROM buku
WHERE id='$id'"
);

$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $jumlah_halaman = $_POST['jumlah_halaman'];
    $stok = $_POST['stok'];
    $sinopsis = $_POST['sinopsis'];
    $id_kategori = $_POST['id_kategori'];

    $cover = $data['cover'];

    if($_FILES['cover']['name'] != ''){

        $namaFile =
        $_FILES['cover']['name'];

        $tmp =
        $_FILES['cover']['tmp_name'];

        $ext =
        strtolower(
        pathinfo(
        $namaFile,
        PATHINFO_EXTENSION
        )
        );

        $allowed =
        ['jpg','jpeg','png'];

        if(
        in_array($ext,$allowed)
        ){

            $cover =
            time().'_'.$namaFile;

            move_uploaded_file(

            $tmp,

            "../uploads/cover/".$cover
            );
        }
    }

    mysqli_query(

    $conn,

    "UPDATE buku SET

    judul='$judul',
    pengarang='$pengarang',
    penerbit='$penerbit',
    tahun_terbit='$tahun_terbit',
    jumlah_halaman='$jumlah_halaman',
    stok='$stok',
    sinopsis='$sinopsis',
    cover='$cover',
    id_kategori='$id_kategori'

    WHERE id='$id'"
    );

    header(
    "Location: dashboard.php"
    );

    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>
Edit Buku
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

<a href="dashboard.php">
Dashboard
</a>

<a href="tambah_buku.php">
Tambah Buku
</a>

<a href="../auth/logout.php">
Logout
</a>

</div>

</div>

<div class="container">

<div class="form-box">

<h1 class="page-title">

Edit Buku

</h1>

<form
method="POST"
enctype="multipart/form-data">

<div class="form-group">

<label>Judul Buku</label>

<input
type="text"
name="judul"
value="<?= $data['judul']; ?>">

</div>

<div class="form-group">

<label>Pengarang</label>

<input
type="text"
name="pengarang"
value="<?= $data['pengarang']; ?>">

</div>

<div class="form-group">

<label>Penerbit</label>

<input
type="text"
name="penerbit"
value="<?= $data['penerbit']; ?>">

</div>

<div class="form-group">

<label>Tahun Terbit</label>

<input
type="number"
name="tahun_terbit"
value="<?= $data['tahun_terbit']; ?>">

</div>

<div class="form-group">

<label>Jumlah Halaman</label>

<input
type="number"
name="jumlah_halaman"
value="<?= $data['jumlah_halaman']; ?>">

</div>

<div class="form-group">

<label>Stok</label>

<input
type="number"
name="stok"
value="<?= $data['stok']; ?>">

</div>

<div class="form-group">

<label>Kategori</label>

<select name="id_kategori">

<?php

$kategori =
mysqli_query(
$conn,
"SELECT * FROM kategori"
);

while($k = mysqli_fetch_assoc($kategori)){

?>

<option
value="<?= $k['id']; ?>"

<?=

($data['id_kategori']
==
$k['id'])

?

'selected'

:

''

?>

>

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="form-group">

<label>Sinopsis</label>

<textarea
name="sinopsis"
rows="6"><?= $data['sinopsis']; ?></textarea>

</div>

<div class="form-group">

<label>Cover Saat Ini</label>

<br><br>

<img
src="../uploads/cover/<?= $data['cover']; ?>"
class="cover-img">

</div>

<div class="form-group">

<label>Ganti Cover</label>

<input
type="file"
name="cover">

</div>

<div class="flex">

<button
type="submit"
name="update"
class="btn btn-success">

Update Buku

</button>

<a
href="dashboard.php"
class="btn">

Kembali

</a>

</div>

</form>

</div>

</div>

</body>
</html>