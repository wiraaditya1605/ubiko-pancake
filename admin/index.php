<<<<<<< HEAD
<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
}

include '../config/koneksi.php';

// total produk
$produk = mysqli_query($koneksi,
"SELECT * FROM barang");

$total_produk = mysqli_num_rows($produk);

// total transaksi
$transaksi = mysqli_query($koneksi,
"SELECT * FROM pembelian");

$total_transaksi = mysqli_num_rows($transaksi);

// total pendapatan
$pendapatan = mysqli_query($koneksi,
"SELECT SUM(total) as total FROM pembelian");

$data_pendapatan = mysqli_fetch_array($pendapatan);

$total_pendapatan = $data_pendapatan['total'];
// total member
$member = mysqli_query($koneksi,
"SELECT * FROM member");

$total_member = mysqli_num_rows($member);

// pesanan pending
$pending = mysqli_query($koneksi,

"SELECT * FROM pembelian
 WHERE status='Pending'"

);

$total_pending = mysqli_num_rows($pending);

// stok habis
$stok_habis = mysqli_query($koneksi,

"SELECT * FROM barang
 WHERE stok <= 0"

);

$total_stok_habis = mysqli_num_rows($stok_habis);

// transaksi terbaru
$transaksi_terbaru = mysqli_query($koneksi,

"SELECT * FROM pembelian
 ORDER BY id_pembelian DESC
 LIMIT 5"

);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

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
            transition:0.3s;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.2);
        }

        .main{
            margin-left:250px;
            padding:30px;
        }

        .topbar{
            background:white;
            padding:20px;
            border-radius:15px;
            margin-bottom:30px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .card-box{
            border-radius:20px;
            padding:25px;
            color:white;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .bg1{
            background:linear-gradient(45deg,#ff9f1c,#ffbf69);
        }

        .bg2{
            background:linear-gradient(45deg,#2a9d8f,#52b788);
        }

        .bg3{
            background:linear-gradient(45deg,#4361ee,#4895ef);
        }

        .bg4{
            background:linear-gradient(45deg,#d62828,#f77f00);
        }

    </style>

</head>
<body>

<div class="sidebar">

    <h2>Ubiko Admin</h2>

    <a href="#">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="barang/index.php">
        <i class="fa fa-box"></i> Data Barang
    </a>

    <a href="member/index.php">
        <i class="fa fa-users"></i> Member
    </a>

    <a href="supplier/index.php">
        <i class="fa fa-truck"></i> Supplier
    </a>

    <a href="kategori/index.php">
        <i class="fa fa-layer-group"></i> Kategori
    </a>

    <a href="pesanan/index.php">
        <i class="fa fa-cart-shopping"></i> Pembelian
    </a>

    <a href="laporan/index.php">
        <i class="fa fa-chart-column"></i> Laporan
    </a>

    <a href="../index.php" target="_blank">
        <i class="fa fa-globe"></i> Website
    </a>

    <a href="logout.php">
        <i class="fa fa-sign-out-alt"></i> Logout
    </a>

</div>

<div class="main">

    <div class="topbar">

        <h3>Dashboard Admin</h3>
        <p>

            Selamat datang di Sistem Ubiko Pancake

            <br>

            <?= date('d F Y') ?>

        </p>

    </div>

    <div class="row g-4">

        <div class="col-md-3">

            <div class="card-box bg1">

                <h5>Total Produk</h5>
                <h2><?= $total_produk ?></h2>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg2">

                <h5>Total Member</h5>
                <h2><?= $total_member ?></h2>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg3">

                <h5>Total Penjualan</h5>
                <h2><?= $total_transaksi ?></h2>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg4">

                <h5>Total Pendapatan</h5>

                <h2>
                Rp <?= number_format($total_pendapatan) ?>
                </h2>

            </div>

        </div>

<div class="col-md-3">

    <div class="card-box bg1">

        <h5>Pesanan Pending</h5>

        <h2>

            <?= $total_pending ?>

        </h2>

    </div>

</div>

<div class="col-md-3">

    <div class="card-box bg2">

        <h5>Stok Habis</h5>

        <h2>

            <?= $total_stok_habis ?>

        </h2>

    </div>

</div>

    </div>

<div class="mt-5">

    <div class="topbar">

        <h4 class="mb-4">

            Transaksi Terbaru

        </h4>

        <table class="table table-bordered">

            <thead class="table-warning">

                <tr>

                    <th>No</th>
                    <th>Customer</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $no=1;

            while($t=mysqli_fetch_array($transaksi_terbaru)){
            ?>

            <tr>

                <td>

                    <?= $no++ ?>

                </td>

                <td>

                    <?= $t['nama_pembeli'] ?>

                </td>

                <td>

                    <?= $t['tanggal'] ?>

                </td>

                <td>

                    Rp <?= number_format($t['total']) ?>

                </td>

                <td>

                    <?= $t['status'] ?>

                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</div>

</body>
=======
<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
}

include '../config/koneksi.php';

// total produk
$produk = mysqli_query($koneksi,
"SELECT * FROM barang");

$total_produk = mysqli_num_rows($produk);

// total transaksi
$transaksi = mysqli_query($koneksi,
"SELECT * FROM pembelian");

$total_transaksi = mysqli_num_rows($transaksi);

// total pendapatan
$pendapatan = mysqli_query($koneksi,
"SELECT SUM(total) as total FROM pembelian");

$data_pendapatan = mysqli_fetch_array($pendapatan);

$total_pendapatan = $data_pendapatan['total'];
// total member
$member = mysqli_query($koneksi,
"SELECT * FROM member");

$total_member = mysqli_num_rows($member);

// pesanan pending
$pending = mysqli_query($koneksi,

"SELECT * FROM pembelian
 WHERE status='Pending'"

);

$total_pending = mysqli_num_rows($pending);

// stok habis
$stok_habis = mysqli_query($koneksi,

"SELECT * FROM barang
 WHERE stok <= 0"

);

$total_stok_habis = mysqli_num_rows($stok_habis);

// transaksi terbaru
$transaksi_terbaru = mysqli_query($koneksi,

"SELECT * FROM pembelian
 ORDER BY id_pembelian DESC
 LIMIT 5"

);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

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
            transition:0.3s;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.2);
        }

        .main{
            margin-left:250px;
            padding:30px;
        }

        .topbar{
            background:white;
            padding:20px;
            border-radius:15px;
            margin-bottom:30px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .card-box{
            border-radius:20px;
            padding:25px;
            color:white;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .bg1{
            background:linear-gradient(45deg,#ff9f1c,#ffbf69);
        }

        .bg2{
            background:linear-gradient(45deg,#2a9d8f,#52b788);
        }

        .bg3{
            background:linear-gradient(45deg,#4361ee,#4895ef);
        }

        .bg4{
            background:linear-gradient(45deg,#d62828,#f77f00);
        }

    </style>

</head>
<body>

<div class="sidebar">

    <h2>Ubiko Admin</h2>

    <a href="#">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="barang/index.php">
        <i class="fa fa-box"></i> Data Barang
    </a>

    <a href="member/index.php">
        <i class="fa fa-users"></i> Member
    </a>

    <a href="supplier/index.php">
        <i class="fa fa-truck"></i> Supplier
    </a>

    <a href="kategori/index.php">
        <i class="fa fa-layer-group"></i> Kategori
    </a>

    <a href="pesanan/index.php">
        <i class="fa fa-cart-shopping"></i> Pembelian
    </a>

    <a href="laporan/index.php">
        <i class="fa fa-chart-column"></i> Laporan
    </a>

    <a href="../index.php" target="_blank">
        <i class="fa fa-globe"></i> Website
    </a>

    <a href="logout.php">
        <i class="fa fa-sign-out-alt"></i> Logout
    </a>

</div>

<div class="main">

    <div class="topbar">

        <h3>Dashboard Admin</h3>
        <p>

            Selamat datang di Sistem Ubiko Pancake

            <br>

            <?= date('d F Y') ?>

        </p>

    </div>

    <div class="row g-4">

        <div class="col-md-3">

            <div class="card-box bg1">

                <h5>Total Produk</h5>
                <h2><?= $total_produk ?></h2>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg2">

                <h5>Total Member</h5>
                <h2><?= $total_member ?></h2>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg3">

                <h5>Total Penjualan</h5>
                <h2><?= $total_transaksi ?></h2>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg4">

                <h5>Total Pendapatan</h5>

                <h2>
                Rp <?= number_format($total_pendapatan) ?>
                </h2>

            </div>

        </div>

<div class="col-md-3">

    <div class="card-box bg1">

        <h5>Pesanan Pending</h5>

        <h2>

            <?= $total_pending ?>

        </h2>

    </div>

</div>

<div class="col-md-3">

    <div class="card-box bg2">

        <h5>Stok Habis</h5>

        <h2>

            <?= $total_stok_habis ?>

        </h2>

    </div>

</div>

    </div>

<div class="mt-5">

    <div class="topbar">

        <h4 class="mb-4">

            Transaksi Terbaru

        </h4>

        <table class="table table-bordered">

            <thead class="table-warning">

                <tr>

                    <th>No</th>
                    <th>Customer</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $no=1;

            while($t=mysqli_fetch_array($transaksi_terbaru)){
            ?>

            <tr>

                <td>

                    <?= $no++ ?>

                </td>

                <td>

                    <?= $t['nama_pembeli'] ?>

                </td>

                <td>

                    <?= $t['tanggal'] ?>

                </td>

                <td>

                    Rp <?= number_format($t['total']) ?>

                </td>

                <td>

                    <?= $t['status'] ?>

                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</div>

</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>