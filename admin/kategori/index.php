<<<<<<< HEAD
<?php
session_start();
include '../../config/koneksi.php';

$query = mysqli_query($koneksi,
"SELECT * FROM kelompok ORDER BY id_kelompok DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Kategori Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.box{
    width:900px;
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

<div class="d-flex justify-content-between mb-4">

<h3>Data Kategori</h3>

<div>

<a href="../index.php"
class="btn btn-secondary">

Kembali

</a>

<a href="tambah.php"
class="btn btn-orange">

Tambah Kategori

</a>

</div>

</div>

<table class="table table-bordered">

<thead class="table-warning">

<tr>

<th>No</th>
<th>Nama Kategori</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($data=mysqli_fetch_array($query)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $data['nama_kelompok'] ?></td>

<td>

<a href="edit.php?id=<?= $data['id_kelompok'] ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a href="hapus.php?id=<?= $data['id_kelompok'] ?>"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
=======
<?php
session_start();
include '../../config/koneksi.php';

$query = mysqli_query($koneksi,
"SELECT * FROM kelompok ORDER BY id_kelompok DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Kategori Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.box{
    width:900px;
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

<div class="d-flex justify-content-between mb-4">

<h3>Data Kategori</h3>

<div>

<a href="../index.php"
class="btn btn-secondary">

Kembali

</a>

<a href="tambah.php"
class="btn btn-orange">

Tambah Kategori

</a>

</div>

</div>

<table class="table table-bordered">

<thead class="table-warning">

<tr>

<th>No</th>
<th>Nama Kategori</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($data=mysqli_fetch_array($query)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $data['nama_kelompok'] ?></td>

<td>

<a href="edit.php?id=<?= $data['id_kelompok'] ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a href="hapus.php?id=<?= $data['id_kelompok'] ?>"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>