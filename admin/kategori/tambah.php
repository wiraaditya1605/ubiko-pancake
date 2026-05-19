<<<<<<< HEAD
<?php
include '../../config/koneksi.php';

if(isset($_POST['simpan'])){

    mysqli_query($koneksi,"INSERT INTO kelompok VALUES(

        null,
        '$_POST[nama]'

    )");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Kategori</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.box{
    width:600px;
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

<h3 class="mb-4">Tambah Kategori</h3>

<form method="POST">

<div class="mb-3">

<label>Nama Kategori</label>

<input type="text"
name="nama"
class="form-control"
required>

</div>

<button class="btn btn-orange"
name="simpan">

Simpan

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

if(isset($_POST['simpan'])){

    mysqli_query($koneksi,"INSERT INTO kelompok VALUES(

        null,
        '$_POST[nama]'

    )");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Kategori</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.box{
    width:600px;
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

<h3 class="mb-4">Tambah Kategori</h3>

<form method="POST">

<div class="mb-3">

<label>Nama Kategori</label>

<input type="text"
name="nama"
class="form-control"
required>

</div>

<button class="btn btn-orange"
name="simpan">

Simpan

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