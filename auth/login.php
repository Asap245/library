<?php

include '../config/koneksi.php';

session_start();

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM users WHERE username=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $username
    );

    mysqli_stmt_execute($stmt);

    $result =
    mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0){

        $data =
        mysqli_fetch_assoc($result);

        if(
        password_verify(
        $password,
        $data['password']
        )
        ){

            $_SESSION['id_user'] =
            $data['id'];

            $_SESSION['username'] =
            $data['username'];

            $_SESSION['role'] =
            $data['role'];

            if($data['role'] == 'admin'){

                header(
                "Location: ../admin/dashboard.php"
                );

            } else {

                header(
                "Location: ../user/dashboard.php"
                );
            }

            exit();

        } else {

            $error =
            "Password salah";
        }

    } else {

        $error =
        "Username tidak ditemukan";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Login</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    background:

    linear-gradient(
    rgba(0,0,0,0.6),
    rgba(0,0,0,0.6)
    ),

    url('../assets/bg.jpg');

    background-size:cover;

    background-position:center;
}

.login-box{

    width:400px;

    background:rgba(255,255,255,0.1);

    backdrop-filter:blur(10px);

    padding:40px;

    border-radius:15px;

    color:white;

    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

.login-box h1{

    text-align:center;

    margin-bottom:30px;
}

.form-group{

    margin-bottom:20px;
}

.form-group label{

    display:block;

    margin-bottom:8px;
}

.form-group input{

    width:100%;

    padding:12px;

    border:none;

    border-radius:5px;
}

button{

    width:100%;

    padding:12px;

    border:none;

    border-radius:5px;

    background:#7b2cbf;

    color:white;

    font-size:16px;

    cursor:pointer;
}

button:hover{

    background:#5a189a;
}

.error{

    background:#ffdddd;

    color:#900;

    padding:10px;

    margin-bottom:20px;

    border-radius:5px;
}

.register{

    text-align:center;

    margin-top:20px;
}

.register a{

    color:#fff;
}

</style>

</head>

<body>

<div class="login-box">

<h1>

Perpustakaan

</h1>

<?php if($error != ""){ ?>

<div class="error">

<?= $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="form-group">

<label>Username</label>

<input
type="text"
name="username">

</div>

<div class="form-group">

<label>Password</label>

<input
type="password"
name="password">

</div>

<button
type="submit"
name="login">

Login

</button>

</form>

<div class="register">

Belum punya akun?

<a href="register.php">

Daftar

</a>

</div>

</div>

</body>
</html>