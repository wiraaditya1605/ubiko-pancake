<<<<<<< HEAD
<?php
include '../../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi,

"SELECT detail_pembelian.*, barang.nama_barang

FROM detail_pembelian

LEFT JOIN barang
ON detail_pembelian.id_barang = barang.id_barang

WHERE detail_pembelian.id_pembelian='$id'

");
?>

<!DOCTYPE html>
<html>
<head>

<title>Detail Transaksi</title>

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

</style>

</head>
<body>

<div class="box">

<h3 class="mb-4">Detail Pembelian</h3>

<table class="table table-bordered">

<thead class="table-warning">

<tr>

<th>No</th>
<th>Produk</th>
<th>Jumlah</th>
<th>Subtotal</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($data=mysqli_fetch_array($query)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $data['nama_barang'] ?></td>

<td><?= $data['jumlah'] ?></td>

<td>
Rp <?= number_format($data['subtotal']) ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="index.php"
class="btn btn-secondary">

Kembali

</a>

</div>

</body>
=======
<?php
include '../../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi,

"SELECT detail_pembelian.*, barang.nama_barang

FROM detail_pembelian

LEFT JOIN barang
ON detail_pembelian.id_barang = barang.id_barang

WHERE detail_pembelian.id_pembelian='$id'

");
?>

<!DOCTYPE html>
<html>
<head>

<title>Detail Transaksi</title>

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

</style>

</head>
<body>

<div class="box">

<h3 class="mb-4">Detail Pembelian</h3>

<table class="table table-bordered">

<thead class="table-warning">

<tr>

<th>No</th>
<th>Produk</th>
<th>Jumlah</th>
<th>Subtotal</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($data=mysqli_fetch_array($query)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $data['nama_barang'] ?></td>

<td><?= $data['jumlah'] ?></td>

<td>
Rp <?= number_format($data['subtotal']) ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="index.php"
class="btn btn-secondary">

Kembali

</a>

</div>

</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>