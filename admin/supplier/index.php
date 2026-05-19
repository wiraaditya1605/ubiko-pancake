<<<<<<< HEAD
<?php
session_start();
include '../../config/koneksi.php';

$query = mysqli_query($koneksi,
"SELECT * FROM supplier ORDER BY id_supplier DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Supplier</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    background:linear-gradient(180deg,#ffb703,#fb8500);
    padding-top:20px;
}

.sidebar h2{
    color:white;
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 25px;
}

.main{
    margin-left:250px;
    padding:30px;
}

.content{
    background:white;
    padding:25px;
    border-radius:20px;
}

.btn-orange{
    background:#fb8500;
    color:white;
}

</style>

</head>
<body>

<div class="sidebar">

<h2>Ubiko Admin</h2>

<a href="../index.php">
<i class="fa fa-home"></i> Dashboard
</a>

<a href="../barang/index.php">
<i class="fa fa-box"></i> Barang
</a>

<a href="../member/index.php">
<i class="fa fa-users"></i> Member
</a>

<a href="index.php">
<i class="fa fa-truck"></i> Supplier
</a>

<a href="../laporan/index.php">
<i class="fa fa-chart-column"></i> Laporan
</a>

</div>

<div class="main">

<div class="content">

<div class="d-flex justify-content-between mb-4">

<h3>Data Supplier</h3>

<div>

<a href="../index.php"
class="btn btn-secondary">

Kembali

</a>

<a href="tambah.php"
class="btn btn-orange">

Tambah Supplier

</a>

</div>

</div>

<table class="table table-bordered">

<thead class="table-warning">

<tr>

<th>No</th>
<th>Nama Supplier</th>
<th>Telepon</th>
<th>Alamat</th>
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

<td><?= $data['nama_supplier'] ?></td>

<td><?= $data['telepon'] ?></td>

<td><?= $data['alamat'] ?></td>

<td>

<a href="edit.php?id=<?= $data['id_supplier'] ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a href="hapus.php?id=<?= $data['id_supplier'] ?>"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
=======
<?php
session_start();
include '../../config/koneksi.php';

$query = mysqli_query($koneksi,
"SELECT * FROM supplier ORDER BY id_supplier DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Supplier</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    background:linear-gradient(180deg,#ffb703,#fb8500);
    padding-top:20px;
}

.sidebar h2{
    color:white;
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 25px;
}

.main{
    margin-left:250px;
    padding:30px;
}

.content{
    background:white;
    padding:25px;
    border-radius:20px;
}

.btn-orange{
    background:#fb8500;
    color:white;
}

</style>

</head>
<body>

<div class="sidebar">

<h2>Ubiko Admin</h2>

<a href="../index.php">
<i class="fa fa-home"></i> Dashboard
</a>

<a href="../barang/index.php">
<i class="fa fa-box"></i> Barang
</a>

<a href="../member/index.php">
<i class="fa fa-users"></i> Member
</a>

<a href="index.php">
<i class="fa fa-truck"></i> Supplier
</a>

<a href="../laporan/index.php">
<i class="fa fa-chart-column"></i> Laporan
</a>

</div>

<div class="main">

<div class="content">

<div class="d-flex justify-content-between mb-4">

<h3>Data Supplier</h3>

<div>

<a href="../index.php"
class="btn btn-secondary">

Kembali

</a>

<a href="tambah.php"
class="btn btn-orange">

Tambah Supplier

</a>

</div>

</div>

<table class="table table-bordered">

<thead class="table-warning">

<tr>

<th>No</th>
<th>Nama Supplier</th>
<th>Telepon</th>
<th>Alamat</th>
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

<td><?= $data['nama_supplier'] ?></td>

<td><?= $data['telepon'] ?></td>

<td><?= $data['alamat'] ?></td>

<td>

<a href="edit.php?id=<?= $data['id_supplier'] ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a href="hapus.php?id=<?= $data['id_supplier'] ?>"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>