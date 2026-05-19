<<<<<<< HEAD
<?php
include '../../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi,
"SELECT * FROM member WHERE id_member='$id'");

$data = mysqli_fetch_array($query);

if(isset($_POST['update'])){

    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $telepon  = $_POST['telepon'];
    $alamat   = $_POST['alamat'];

    mysqli_query($koneksi,"UPDATE member SET

        nama_member='$nama',
        email='$email',
        telepon='$telepon',
        alamat='$alamat'

        WHERE id_member='$id'

    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.box{
    width:700px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:20px;
}

.btn-orange{
    background:#fb8500;
    color:white;
}

</style>

</head>
<body>

<div class="box">

<h3 class="mb-4">Edit Member</h3>

<form method="POST">

<div class="mb-3">

<label>Nama</label>

<input type="text"
       name="nama"
       value="<?= $data['nama_member'] ?>"
       class="form-control">

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
       name="email"
       value="<?= $data['email'] ?>"
       class="form-control">

</div>

<div class="mb-3">

<label>Telepon</label>

<input type="text"
       name="telepon"
       value="<?= $data['telepon'] ?>"
       class="form-control">

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea name="alamat"
          class="form-control"><?= $data['alamat'] ?></textarea>

</div>

<button class="btn btn-orange"
        name="update">

Update

</button>

<a href="index.php"
   class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</body>
=======
<?php
include '../../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi,
"SELECT * FROM member WHERE id_member='$id'");

$data = mysqli_fetch_array($query);

if(isset($_POST['update'])){

    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $telepon  = $_POST['telepon'];
    $alamat   = $_POST['alamat'];

    mysqli_query($koneksi,"UPDATE member SET

        nama_member='$nama',
        email='$email',
        telepon='$telepon',
        alamat='$alamat'

        WHERE id_member='$id'

    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.box{
    width:700px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:20px;
}

.btn-orange{
    background:#fb8500;
    color:white;
}

</style>

</head>
<body>

<div class="box">

<h3 class="mb-4">Edit Member</h3>

<form method="POST">

<div class="mb-3">

<label>Nama</label>

<input type="text"
       name="nama"
       value="<?= $data['nama_member'] ?>"
       class="form-control">

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
       name="email"
       value="<?= $data['email'] ?>"
       class="form-control">

</div>

<div class="mb-3">

<label>Telepon</label>

<input type="text"
       name="telepon"
       value="<?= $data['telepon'] ?>"
       class="form-control">

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea name="alamat"
          class="form-control"><?= $data['alamat'] ?></textarea>

</div>

<button class="btn btn-orange"
        name="update">

Update

</button>

<a href="index.php"
   class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>