<<<<<<< HEAD
<?php
include 'config/koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID produk tidak ditemukan";
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($koneksi,
"SELECT * FROM barang WHERE id_barang='$id'");

$data = mysqli_fetch_array($query);

if (!$data) {
    echo "Produk tidak ditemukan di database";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
            font-family:Arial;
        }

        .navbar{
            background:#800080;
        }

        .detail-box{
            background:white;
            padding:30px;
            border-radius:20px;
            margin-top:50px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }

        .detail-img{
            width:100%;
            border-radius:20px;
            height:450px;
            object-fit:cover;
        }

        .price{
            color:#000000;
            font-size:32px;
            font-weight:bold;
        }

        .btn-buy{
            background:#800080;
            color:white;
            border-radius:12px;
            padding:12px 25px;
        }

        .btn-buy:hover{
            background:#800080;
            color:white;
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

    <div class="detail-box">

        <div class="row">

            <div class="col-md-6">

                <img src="assets/upload/<?= $data['foto_barang'] ?>"
                     class="detail-img">

            </div>

            <div class="col-md-6">

                <h2>
                    <?= $data['nama_barang'] ?>
                </h2>

                <h3 class="price mt-3">

                    Rp <?= number_format($data['harga']) ?>

                </h3>

                <p class="mt-4">

                    <?= $data['deskripsi'] ?>

                </p>

                <h5 class="mt-4">

                    Stok :
                    <?= $data['stok'] ?>

                </h5>

                <a href="keranjang.php?id=<?= $data['id_barang'] ?>"
                    class="btn btn-buy mt-4">

                    Tambah Keranjang

                </a>

                <a href="index.php"
                   class="btn btn-secondary mt-4">

                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>

</body>
=======
<?php
include 'config/koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID produk tidak ditemukan";
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($koneksi,
"SELECT * FROM barang WHERE id_barang='$id'");

$data = mysqli_fetch_array($query);

if (!$data) {
    echo "Produk tidak ditemukan di database";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
            font-family:Arial;
        }

        .navbar{
            background:#800080;
        }

        .detail-box{
            background:white;
            padding:30px;
            border-radius:20px;
            margin-top:50px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }

        .detail-img{
            width:100%;
            border-radius:20px;
            height:450px;
            object-fit:cover;
        }

        .price{
            color:#000000;
            font-size:32px;
            font-weight:bold;
        }

        .btn-buy{
            background:#800080;
            color:white;
            border-radius:12px;
            padding:12px 25px;
        }

        .btn-buy:hover{
            background:#800080;
            color:white;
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

    <div class="detail-box">

        <div class="row">

            <div class="col-md-6">

                <img src="assets/upload/<?= $data['foto_barang'] ?>"
                     class="detail-img">

            </div>

            <div class="col-md-6">

                <h2>
                    <?= $data['nama_barang'] ?>
                </h2>

                <h3 class="price mt-3">

                    Rp <?= number_format($data['harga']) ?>

                </h3>

                <p class="mt-4">

                    <?= $data['deskripsi'] ?>

                </p>

                <h5 class="mt-4">

                    Stok :
                    <?= $data['stok'] ?>

                </h5>

                <a href="keranjang.php?id=<?= $data['id_barang'] ?>"
                    class="btn btn-buy mt-4">

                    Tambah Keranjang

                </a>

                <a href="index.php"
                   class="btn btn-secondary mt-4">

                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>

</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>