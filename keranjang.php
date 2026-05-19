<<<<<<< HEAD
<?php
session_start();
include 'config/koneksi.php';

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// tambah ke keranjang
if(isset($_GET['id'])){

    $id = $_GET['id'];

    if(isset($_SESSION['cart'][$id])){

        $_SESSION['cart'][$id]++;

    }else{

        $_SESSION['cart'][$id] = 1;

    }

    header("Location:keranjang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Keranjang Belanja</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.navbar{
    background:#800080;
}

.cart-box{
    background:white;
    padding:30px;
    border-radius:20px;
    margin-top:50px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.btn-orange{
    background:#800080;
    color:white;
    border:none;
}

.btn-orange:hover{
    background:#6a006a;
    color:white;
}

img{
    border-radius:10px;
    object-fit:cover;
}

.table th{
    background:#ffb703;
}

.empty-cart{
    text-align:center;
    padding:50px;
}

</style>

</head>
<body>

<nav class="navbar navbar-dark">

    <div class="container">

        <a href="index.php"
           class="navbar-brand">

            Ubiko Pancake

        </a>

    </div>

</nav>

<div class="container">

<div class="cart-box">

<h3 class="mb-4">

    <i class="fa fa-shopping-cart"></i>
    Keranjang Belanja

</h3>

<?php if(empty($_SESSION['cart'])){ ?>

    <div class="empty-cart">

        <h4>Keranjang masih kosong</h4>

        <a href="index.php"
           class="btn btn-orange mt-3">

           Belanja Sekarang

        </a>

    </div>

<?php }else{ ?>

<form method="POST" action="checkout.php">

<table class="table table-bordered align-middle">

    <thead>

        <tr>

            <th width="50">Pilih</th>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Aksi</th>

        </tr>

    </thead>

    <tbody>

    <?php

    $no = 1;
    $grand_total = 0;

    foreach($_SESSION['cart'] as $id => $jumlah){

        $query = mysqli_query($koneksi,

        "SELECT * FROM barang
         WHERE id_barang='$id'"

        );

        $data = mysqli_fetch_array($query);

        // jika produk sudah tidak ada
        if(!$data){
            continue;
        }

        $total = $data['harga'] * $jumlah;

        $grand_total += $total;

    ?>

    <tr>

        <td>

            <input type="checkbox"
                   name="pilih[]"
                   value="<?= $id ?>">

        </td>

        <td>

            <?= $no++ ?>

        </td>

        <td>

            <img src="assets/upload/<?= $data['foto_barang'] ?>"
                 width="80"
                 height="80">

        </td>

        <td>

            <?= $data['nama_barang'] ?>

        </td>

        <td>

            Rp <?= number_format($data['harga']) ?>

        </td>

        <td>

            <?= $jumlah ?>

        </td>

        <td>

            Rp <?= number_format($total) ?>

        </td>

        <td>

            <a href="hapus_keranjang.php?id=<?= $id ?>"
               class="btn btn-danger btn-sm">

               <i class="fa fa-trash"></i>

            </a>

        </td>

    </tr>

    <?php } ?>

    </tbody>

</table>

<h4 class="mt-4">

    Total Belanja :
    Rp <?= number_format($grand_total) ?>

</h4>

<a href="index.php"
   class="btn btn-secondary mt-3">

   Belanja Lagi

</a>

<button type="submit"
        class="btn btn-orange mt-3">

    Checkout Pilihan

</button>

</form>

<?php } ?>

</div>

</div>

</body>
=======
<?php
session_start();
include 'config/koneksi.php';

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// tambah ke keranjang
if(isset($_GET['id'])){

    $id = $_GET['id'];

    if(isset($_SESSION['cart'][$id])){

        $_SESSION['cart'][$id]++;

    }else{

        $_SESSION['cart'][$id] = 1;

    }

    header("Location:keranjang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Keranjang Belanja</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.navbar{
    background:#800080;
}

.cart-box{
    background:white;
    padding:30px;
    border-radius:20px;
    margin-top:50px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.btn-orange{
    background:#800080;
    color:white;
    border:none;
}

.btn-orange:hover{
    background:#6a006a;
    color:white;
}

img{
    border-radius:10px;
    object-fit:cover;
}

.table th{
    background:#ffb703;
}

.empty-cart{
    text-align:center;
    padding:50px;
}

</style>

</head>
<body>

<nav class="navbar navbar-dark">

    <div class="container">

        <a href="index.php"
           class="navbar-brand">

            Ubiko Pancake

        </a>

    </div>

</nav>

<div class="container">

<div class="cart-box">

<h3 class="mb-4">

    <i class="fa fa-shopping-cart"></i>
    Keranjang Belanja

</h3>

<?php if(empty($_SESSION['cart'])){ ?>

    <div class="empty-cart">

        <h4>Keranjang masih kosong</h4>

        <a href="index.php"
           class="btn btn-orange mt-3">

           Belanja Sekarang

        </a>

    </div>

<?php }else{ ?>

<form method="POST" action="checkout.php">

<table class="table table-bordered align-middle">

    <thead>

        <tr>

            <th width="50">Pilih</th>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Aksi</th>

        </tr>

    </thead>

    <tbody>

    <?php

    $no = 1;
    $grand_total = 0;

    foreach($_SESSION['cart'] as $id => $jumlah){

        $query = mysqli_query($koneksi,

        "SELECT * FROM barang
         WHERE id_barang='$id'"

        );

        $data = mysqli_fetch_array($query);

        // jika produk sudah tidak ada
        if(!$data){
            continue;
        }

        $total = $data['harga'] * $jumlah;

        $grand_total += $total;

    ?>

    <tr>

        <td>

            <input type="checkbox"
                   name="pilih[]"
                   value="<?= $id ?>">

        </td>

        <td>

            <?= $no++ ?>

        </td>

        <td>

            <img src="assets/upload/<?= $data['foto_barang'] ?>"
                 width="80"
                 height="80">

        </td>

        <td>

            <?= $data['nama_barang'] ?>

        </td>

        <td>

            Rp <?= number_format($data['harga']) ?>

        </td>

        <td>

            <?= $jumlah ?>

        </td>

        <td>

            Rp <?= number_format($total) ?>

        </td>

        <td>

            <a href="hapus_keranjang.php?id=<?= $id ?>"
               class="btn btn-danger btn-sm">

               <i class="fa fa-trash"></i>

            </a>

        </td>

    </tr>

    <?php } ?>

    </tbody>

</table>

<h4 class="mt-4">

    Total Belanja :
    Rp <?= number_format($grand_total) ?>

</h4>

<a href="index.php"
   class="btn btn-secondary mt-3">

   Belanja Lagi

</a>

<button type="submit"
        class="btn btn-orange mt-3">

    Checkout Pilihan

</button>

</form>

<?php } ?>

</div>

</div>

</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>