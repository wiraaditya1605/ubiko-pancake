<<<<<<< HEAD
<?php
session_start();
include 'config/koneksi.php';

if(isset($_POST['daftar'])){

    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $telepon  = $_POST['telepon'];
    $alamat   = $_POST['alamat'];
    $password = md5($_POST['password']);

    // cek email sudah ada atau belum
    $cek = mysqli_query($koneksi,

    "SELECT * FROM member
     WHERE email='$email'"

    );

    if(mysqli_num_rows($cek) > 0){

        echo "

        <script>

            alert('Email sudah terdaftar!');

        </script>

        ";

    }else{

        mysqli_query($koneksi,"INSERT INTO member(

            nama_member,
            email,
            telepon,
            alamat,
            password

        ) VALUES(

            '$nama',
            '$email',
            '$telepon',
            '$alamat',
            '$password'

        )");

        echo "

        <script>

            alert('Register berhasil!');

            window.location='login_member.php';

        </script>

        ";

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<title>Register Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.box{
    width:500px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.btn-orange{
    background:#fb8500;
    color:white;
    border:none;
}

.btn-orange:hover{
    background:#ff9900;
    color:white;
}

</style>

</head>
<body>

<div class="box">

<h3 class="mb-4">

Register Member

</h3>

<form method="POST">

<div class="mb-3">

<label>Nama</label>

<input type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>No HP</label>

<input type="text"
name="telepon"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea name="alamat"
class="form-control"
required></textarea>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
name="password"
class="form-control"
required>

</div>

<button type="submit"
name="daftar"
class="btn btn-orange">

Daftar

</button>

<a href="login_member.php"
class="btn btn-secondary">

Login

</a>

</form>

</div>

</body>
=======
<?php
session_start();
include 'config/koneksi.php';

if(isset($_POST['daftar'])){

    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $telepon  = $_POST['telepon'];
    $alamat   = $_POST['alamat'];
    $password = md5($_POST['password']);

    // cek email sudah ada atau belum
    $cek = mysqli_query($koneksi,

    "SELECT * FROM member
     WHERE email='$email'"

    );

    if(mysqli_num_rows($cek) > 0){

        echo "

        <script>

            alert('Email sudah terdaftar!');

        </script>

        ";

    }else{

        mysqli_query($koneksi,"INSERT INTO member(

            nama_member,
            email,
            telepon,
            alamat,
            password

        ) VALUES(

            '$nama',
            '$email',
            '$telepon',
            '$alamat',
            '$password'

        )");

        echo "

        <script>

            alert('Register berhasil!');

            window.location='login_member.php';

        </script>

        ";

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<title>Register Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.box{
    width:500px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.btn-orange{
    background:#fb8500;
    color:white;
    border:none;
}

.btn-orange:hover{
    background:#ff9900;
    color:white;
}

</style>

</head>
<body>

<div class="box">

<h3 class="mb-4">

Register Member

</h3>

<form method="POST">

<div class="mb-3">

<label>Nama</label>

<input type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>No HP</label>

<input type="text"
name="telepon"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea name="alamat"
class="form-control"
required></textarea>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
name="password"
class="form-control"
required>

</div>

<button type="submit"
name="daftar"
class="btn btn-orange">

Daftar

</button>

<a href="login_member.php"
class="btn btn-secondary">

Login

</a>

</form>

</div>

</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>