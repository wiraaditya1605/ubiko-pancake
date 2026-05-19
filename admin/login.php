<<<<<<< HEAD
<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($koneksi,
        "SELECT * FROM user
         WHERE username='$username'
         AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0){

        $_SESSION['login'] = true;

        header("Location:index.php");

    }else{

        $error = "Username atau Password salah!";

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: linear-gradient(135deg,#ffb703,#fb8500);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial;
        }

        .login-box{
            width:400px;
            background:white;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .logo{
            text-align:center;
            margin-bottom:20px;
        }

        .logo h1{
            font-weight:bold;
            color:#fb8500;
        }

        .form-control{
            height:50px;
            border-radius:12px;
        }

        .btn-login{
            background:#fb8500;
            color:white;
            height:50px;
            border-radius:12px;
            font-weight:bold;
        }

        .btn-login:hover{
            background:#ff9900;
            color:white;
        }

    </style>

</head>
<body>

<div class="login-box">

    <div class="logo">
        <h1>Ubiko Pancake</h1>
        <p>Admin Login</p>
    </div>

    <?php if(isset($error)) { ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <input type="text"
                   name="username"
                   class="form-control"
                   placeholder="Masukkan Username"
                   required>
        </div>

        <div class="mb-3">
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan Password"
                   required>
        </div>

        <button type="submit"
                name="login"
                class="btn btn-login w-100">

            Login

        </button>

    </form>

</div>

</body>
=======
<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($koneksi,
        "SELECT * FROM user
         WHERE username='$username'
         AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0){

        $_SESSION['login'] = true;

        header("Location:index.php");

    }else{

        $error = "Username atau Password salah!";

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: linear-gradient(135deg,#ffb703,#fb8500);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial;
        }

        .login-box{
            width:400px;
            background:white;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .logo{
            text-align:center;
            margin-bottom:20px;
        }

        .logo h1{
            font-weight:bold;
            color:#fb8500;
        }

        .form-control{
            height:50px;
            border-radius:12px;
        }

        .btn-login{
            background:#fb8500;
            color:white;
            height:50px;
            border-radius:12px;
            font-weight:bold;
        }

        .btn-login:hover{
            background:#ff9900;
            color:white;
        }

    </style>

</head>
<body>

<div class="login-box">

    <div class="logo">
        <h1>Ubiko Pancake</h1>
        <p>Admin Login</p>
    </div>

    <?php if(isset($error)) { ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <input type="text"
                   name="username"
                   class="form-control"
                   placeholder="Masukkan Username"
                   required>
        </div>

        <div class="mb-3">
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan Password"
                   required>
        </div>

        <button type="submit"
                name="login"
                class="btn btn-login w-100">

            Login

        </button>

    </form>

</div>

</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>