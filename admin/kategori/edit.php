<<<<<<< HEAD
<?php
include '../../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi,
"SELECT * FROM kelompok WHERE id_kelompok='$id'");

$data = mysqli_fetch_array($query);

if(isset($_POST['update'])){

    mysqli_query($koneksi,"UPDATE kelompok SET

        nama_kelompok='$_POST[nama]'

        WHERE id_kelompok='$id'

    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Kategori</title>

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

<h3 class="mb-4">Edit Kategori</h3>

<form method="POST">

<div class="mb-3">

<label>Nama Kategori</label>

<input type="text"
name="nama"
value="<?= $data['nama_kelompok'] ?>"
class="form-control">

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
"SELECT * FROM kelompok WHERE id_kelompok='$id'");

$data = mysqli_fetch_array($query);

if(isset($_POST['update'])){

    mysqli_query($koneksi,"UPDATE kelompok SET

        nama_kelompok='$_POST[nama]'

        WHERE id_kelompok='$id'

    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Kategori</title>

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

<h3 class="mb-4">Edit Kategori</h3>

<form method="POST">

<div class="mb-3">

<label>Nama Kategori</label>

<input type="text"
name="nama"
value="<?= $data['nama_kelompok'] ?>"
class="form-control">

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