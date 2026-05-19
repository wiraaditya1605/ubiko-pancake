<<<<<<< HEAD
<?php
session_start();
include '../../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query($koneksi,

"SELECT * FROM pembelian
 WHERE id_pembelian='$id'"

));

if(isset($_POST['simpan'])){

    $status = $_POST['status'];

    mysqli_query($koneksi,

    "UPDATE pembelian SET

    status='$status'

    WHERE id_pembelian='$id'"

    );

    echo "

    <script>

        alert('Status berhasil diubah');

        window.location='index.php';

    </script>

    ";

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<title>Ubah Status</title>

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
}

</style>

</head>
<body>

<div class="box">

<h3 class="mb-4">

Ubah Status Pesanan

</h3>

<form method="POST">

<div class="mb-3">

<label>Status</label>

<select name="status"
class="form-control">

<option value="Pending">

Pending

</option>

<option value="Diproses">

Diproses

</option>

<option value="Dikirim">

Dikirim

</option>

<option value="Selesai">

Selesai

</option>

</select>

</div>

<button type="submit"
name="simpan"
class="btn btn-primary">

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
session_start();
include '../../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query($koneksi,

"SELECT * FROM pembelian
 WHERE id_pembelian='$id'"

));

if(isset($_POST['simpan'])){

    $status = $_POST['status'];

    mysqli_query($koneksi,

    "UPDATE pembelian SET

    status='$status'

    WHERE id_pembelian='$id'"

    );

    echo "

    <script>

        alert('Status berhasil diubah');

        window.location='index.php';

    </script>

    ";

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<title>Ubah Status</title>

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
}

</style>

</head>
<body>

<div class="box">

<h3 class="mb-4">

Ubah Status Pesanan

</h3>

<form method="POST">

<div class="mb-3">

<label>Status</label>

<select name="status"
class="form-control">

<option value="Pending">

Pending

</option>

<option value="Diproses">

Diproses

</option>

<option value="Dikirim">

Dikirim

</option>

<option value="Selesai">

Selesai

</option>

</select>

</div>

<button type="submit"
name="simpan"
class="btn btn-primary">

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