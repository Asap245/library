<?php

include '../config/koneksi.php';

session_start();

$error = "";

if(isset($_POST['register'])){

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(
        $nama == "" ||
        $username == "" ||
        $password == ""
    ){

        $error = "Semua field wajib diisi";

    } else {

        $cek = mysqli_prepare(
            $conn,
            "SELECT * FROM users WHERE username=?"
        );

        mysqli_stmt_bind_param(
            $cek,
            "s",
            $username
        );

        mysqli_stmt_execute($cek);

        $result = mysqli_stmt_get_result($cek);

        if(mysqli_num_rows($result) > 0){

            $error = "Username sudah digunakan";

        } else {

            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = mysqli_prepare(
                $conn,

                "INSERT INTO users
                (nama, username, password, role)

                VALUES
                (?, ?, ?, 'user')"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $nama,
                $username,
                $hash
            );

            $query = mysqli_stmt_execute($stmt);

            if($query){

                header("Location: login.php");
                exit();

            } else {

                $error = "Registrasi gagal";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register User</h2>

<form method="POST">

    <input
    type="text"
    name="nama"
    placeholder="Nama Lengkap">

    <br><br>

    <input
    type="text"
    name="username"
    placeholder="Username">

    <br><br>

    <input
    type="password"
    name="password"
    placeholder="Password">

    <br><br>

    <button
    type="submit"
    name="register">

    Register

    </button>

</form>

<p><?= $error; ?></p>

<a href="login.php">
Login
</a>

</body>
</html>