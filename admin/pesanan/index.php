<<<<<<< HEAD
<?php
session_start();
include '../../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

$query = mysqli_query($koneksi,

"SELECT * FROM pembelian
 ORDER BY id_pembelian DESC"

);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<title>Data Pesanan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.box{
    width:1100px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.table th{
    background:#ffb703;
}

</style>

</head>
<body>

<div class="container">

<div class="box">

<h3 class="mb-4">

Data Pesanan Customer

</h3>

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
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

<td>

<?= $data['tanggal'] ?>

</td>

<td>

<?= $data['nama_pembeli'] ?>

</td>

<td>

Rp <?= number_format($data['total']) ?>

</td>

<td>

<?= $data['status'] ?>

</td>

<td>

<a href="ubah_status.php?id=<?= $data['id_pembelian'] ?>"
class="btn btn-primary btn-sm">

Ubah Status

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="../index.php"
class="btn btn-secondary mt-3">

    Kembali

</a>

</div>

</div>

</body>
=======
<?php
session_start();
include '../../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

$query = mysqli_query($koneksi,

"SELECT * FROM pembelian
 ORDER BY id_pembelian DESC"

);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<title>Data Pesanan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.box{
    width:1100px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.table th{
    background:#ffb703;
}

</style>

</head>
<body>

<div class="container">

<div class="box">

<h3 class="mb-4">

Data Pesanan Customer

</h3>

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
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

<td>

<?= $data['tanggal'] ?>

</td>

<td>

<?= $data['nama_pembeli'] ?>

</td>

<td>

Rp <?= number_format($data['total']) ?>

</td>

<td>

<?= $data['status'] ?>

</td>

<td>

<a href="ubah_status.php?id=<?= $data['id_pembelian'] ?>"
class="btn btn-primary btn-sm">

Ubah Status

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="../index.php"
class="btn btn-secondary mt-3">

    Kembali

</a>

</div>

</div>

</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>