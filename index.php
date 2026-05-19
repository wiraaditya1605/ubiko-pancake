<<<<<<< HEAD
<?php
include 'config/koneksi.php';
$kategori = mysqli_query($koneksi,
"SELECT * FROM kelompok");

if(isset($_GET['kategori'])){

    $id_kategori = $_GET['kategori'];

    $query = mysqli_query($koneksi,

    "SELECT * FROM barang
     WHERE id_kelompok='$id_kategori'
     ORDER BY id_barang DESC"

    );

}else if(isset($_GET['search'])){

    $keyword = $_GET['search'];

    $query = mysqli_query($koneksi,

    "SELECT * FROM barang
     WHERE nama_barang LIKE '%$keyword%'
     ORDER BY id_barang DESC"

    );

}else{

    $query = mysqli_query($koneksi,

    "SELECT * FROM barang
     ORDER BY id_barang DESC"

    );

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubiko Pancake</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background:#f8f9fa;
            font-family:Arial;
        }

        .navbar{
            background:#800080;
        }

        .navbar-brand{
            font-weight:bold;
            font-size:28px;
        }

        .hero{
            background:linear-gradient(rgba(0,0,0,0.5),
            rgba(0,0,0,0.5)),
            url('assets/img/pancake1.png');

            background-size:cover;
            background-position:center;

            height:450px;

            display:flex;
            justify-content:center;
            align-items:center;

            text-align:center;
            color:white;
        }

        .hero h1{
            font-size:55px;
            font-weight:bold;
        }

        .section-title{
            font-weight:bold;
            margin-bottom:30px;
        }

        .product-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            transition:0.3s;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
            background:white;
        }

        .product-card:hover{
            transform:translateY(-5px);
        }

        .product-card img{
            height:250px;
            object-fit:cover;
        }

        .price{
            color:#000000;
            font-size:22px;
            font-weight:bold;
        }

        .btn-buy{
            background:#800080;
            color:white;
            border-radius:10px;
        }

        .btn-buy:hover{
            background:#ff9900;
            color:white;
        }

        footer{
            background:#212529;
            color:white;
            padding:30px;
            margin-top:80px;
            text-align:center;
        }

    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="#">
            Ubiko Pancake
        </a>

        <button class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a href="index.php" class="nav-link">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?halaman=produk"
                    class="nav-link">

                        Produk

                    </a>
                </li>

                <li class="nav-item">
                    <a href="keranjang.php"
                    class="nav-link">

                        Keranjang

                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?halaman=tentang"
                    class="nav-link">

                        Tentang

                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?halaman=kontak"
                    class="nav-link">

                        Kontak

                    </a>
                </li>

                <li class="nav-item">

                    <a href="pesanan.php"
                    class="nav-link">

                    Pesanan Saya

                    </a>

                </li>


                <li class="nav-item me-2">

                    <a href="login_member.php"
                    class="btn btn-light">

                    <i class="fa fa-user"></i>
                    Login

                    </a>

                </li>
                
                <li class="nav-item me-2">

                    <a href="register.php"
                    class="btn btn-warning">

                    <i class="fa fa-user-plus"></i>
                    Register

                    </a>

                </li>

                <li class="nav-item">

                    <a href="admin/login.php"
                    class="btn btn-dark">

                    <i class="fa fa-lock"></i>
                    Admin

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>

<div class="hero">

    <div>

        <h1>Ubiko Pancake</h1>

        <p>
            Pancake Ubi Kekinian dengan Rasa Premium
        </p>

        <a href="#produk"
           class="btn btn-warning btn-lg">

            Lihat Produk

        </a>

    </div>

</div>

<?php

if(isset($_GET['halaman'])){

    if($_GET['halaman']=="produk"){

        include 'produk.php';

    }

    elseif($_GET['halaman']=="tentang"){

        include 'tentang.php';

    }

    elseif($_GET['halaman']=="kontak"){

        include 'kontak.php';

    }

    elseif($_GET['halaman']=="detail"){

    include 'detail_produk.php';

    }

}else{

?>

<div class="container mt-5" id="produk">
    <div class="mb-4 text-center">

    <a href="index.php"
    class="btn btn-secondary m-1">

    Semua

    </a>

    <?php while($k=mysqli_fetch_array($kategori)){ ?>

    <a href="index.php?kategori=<?= $k['id_kelompok'] ?>"
    class="btn btn-warning m-1">

    <?= $k['nama_kelompok'] ?>

    </a>

    <?php } ?>

    </div>
    <div class="row mb-4">

    <div class="col-md-6 mx-auto">

        <form method="GET">

            <div class="input-group">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari pancake favoritmu...">

                <button class="btn btn-warning">

                    Cari

                </button>

            </div>

        </form>

    </div>

</div>

    <h2 class="section-title text-center">
        Produk Terbaru
    </h2>

    <div class="row g-4">

        <?php while($data=mysqli_fetch_array($query)){ ?>

        <div class="col-md-4">

            <div class="card product-card">

                <img src="assets/upload/<?= $data['foto_barang'] ?>"
                     class="card-img-top">

                <div class="card-body">

                    <h5>
                        <?= $data['nama_barang'] ?>
                    </h5>

                    <p class="text-muted">
                        <?= substr($data['deskripsi'],0,80) ?>
                    </p>

                    <div class="d-flex
                                justify-content-between
                                align-items-center">

                        <span class="price">

                            Rp <?= number_format($data['harga']) ?>

                        </span>

                        <div class="d-flex gap-2">

                            <a href="index.php?halaman=detail&id=<?= $data['id_barang'] ?>"
                                class="btn btn-buy">

                                Detail

                            </a>

                            <a href="beli.php?id=<?= $data['id_barang'] ?>"
                                class="btn btn-success">

                                <i class="fa fa-cart-plus"></i>

                            </a>

                        </div>
                    </div>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<footer>

    <h5>Ubiko Pancake</h5>

    <p>
        Dessert Ubi Modern dan Premium
    </p>

</div>

<?php } ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
=======
<?php
include 'config/koneksi.php';
$kategori = mysqli_query($koneksi,
"SELECT * FROM kelompok");

if(isset($_GET['kategori'])){

    $id_kategori = $_GET['kategori'];

    $query = mysqli_query($koneksi,

    "SELECT * FROM barang
     WHERE id_kelompok='$id_kategori'
     ORDER BY id_barang DESC"

    );

}else if(isset($_GET['search'])){

    $keyword = $_GET['search'];

    $query = mysqli_query($koneksi,

    "SELECT * FROM barang
     WHERE nama_barang LIKE '%$keyword%'
     ORDER BY id_barang DESC"

    );

}else{

    $query = mysqli_query($koneksi,

    "SELECT * FROM barang
     ORDER BY id_barang DESC"

    );

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubiko Pancake</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background:#f8f9fa;
            font-family:Arial;
        }

        .navbar{
            background:#800080;
        }

        .navbar-brand{
            font-weight:bold;
            font-size:28px;
        }

        .hero{
            background:linear-gradient(rgba(0,0,0,0.5),
            rgba(0,0,0,0.5)),
            url('assets/img/pancake1.png');

            background-size:cover;
            background-position:center;

            height:450px;

            display:flex;
            justify-content:center;
            align-items:center;

            text-align:center;
            color:white;
        }

        .hero h1{
            font-size:55px;
            font-weight:bold;
        }

        .section-title{
            font-weight:bold;
            margin-bottom:30px;
        }

        .product-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            transition:0.3s;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
            background:white;
        }

        .product-card:hover{
            transform:translateY(-5px);
        }

        .product-card img{
            height:250px;
            object-fit:cover;
        }

        .price{
            color:#000000;
            font-size:22px;
            font-weight:bold;
        }

        .btn-buy{
            background:#800080;
            color:white;
            border-radius:10px;
        }

        .btn-buy:hover{
            background:#ff9900;
            color:white;
        }

        footer{
            background:#212529;
            color:white;
            padding:30px;
            margin-top:80px;
            text-align:center;
        }

    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="#">
            Ubiko Pancake
        </a>

        <button class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a href="index.php" class="nav-link">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?halaman=produk"
                    class="nav-link">

                        Produk

                    </a>
                </li>

                <li class="nav-item">
                    <a href="keranjang.php"
                    class="nav-link">

                        Keranjang

                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?halaman=tentang"
                    class="nav-link">

                        Tentang

                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?halaman=kontak"
                    class="nav-link">

                        Kontak

                    </a>
                </li>

                <li class="nav-item">

                    <a href="pesanan.php"
                    class="nav-link">

                    Pesanan Saya

                    </a>

                </li>


                <li class="nav-item me-2">

                    <a href="login_member.php"
                    class="btn btn-light">

                    <i class="fa fa-user"></i>
                    Login

                    </a>

                </li>
                
                <li class="nav-item me-2">

                    <a href="register.php"
                    class="btn btn-warning">

                    <i class="fa fa-user-plus"></i>
                    Register

                    </a>

                </li>

                <li class="nav-item">

                    <a href="admin/login.php"
                    class="btn btn-dark">

                    <i class="fa fa-lock"></i>
                    Admin

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>

<div class="hero">

    <div>

        <h1>Ubiko Pancake</h1>

        <p>
            Pancake Ubi Kekinian dengan Rasa Premium
        </p>

        <a href="#produk"
           class="btn btn-warning btn-lg">

            Lihat Produk

        </a>

    </div>

</div>

<?php

if(isset($_GET['halaman'])){

    if($_GET['halaman']=="produk"){

        include 'produk.php';

    }

    elseif($_GET['halaman']=="tentang"){

        include 'tentang.php';

    }

    elseif($_GET['halaman']=="kontak"){

        include 'kontak.php';

    }

    elseif($_GET['halaman']=="detail"){

    include 'detail_produk.php';

    }

}else{

?>

<div class="container mt-5" id="produk">
    <div class="mb-4 text-center">

    <a href="index.php"
    class="btn btn-secondary m-1">

    Semua

    </a>

    <?php while($k=mysqli_fetch_array($kategori)){ ?>

    <a href="index.php?kategori=<?= $k['id_kelompok'] ?>"
    class="btn btn-warning m-1">

    <?= $k['nama_kelompok'] ?>

    </a>

    <?php } ?>

    </div>
    <div class="row mb-4">

    <div class="col-md-6 mx-auto">

        <form method="GET">

            <div class="input-group">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari pancake favoritmu...">

                <button class="btn btn-warning">

                    Cari

                </button>

            </div>

        </form>

    </div>

</div>

    <h2 class="section-title text-center">
        Produk Terbaru
    </h2>

    <div class="row g-4">

        <?php while($data=mysqli_fetch_array($query)){ ?>

        <div class="col-md-4">

            <div class="card product-card">

                <img src="assets/upload/<?= $data['foto_barang'] ?>"
                     class="card-img-top">

                <div class="card-body">

                    <h5>
                        <?= $data['nama_barang'] ?>
                    </h5>

                    <p class="text-muted">
                        <?= substr($data['deskripsi'],0,80) ?>
                    </p>

                    <div class="d-flex
                                justify-content-between
                                align-items-center">

                        <span class="price">

                            Rp <?= number_format($data['harga']) ?>

                        </span>

                        <div class="d-flex gap-2">

                            <a href="index.php?halaman=detail&id=<?= $data['id_barang'] ?>"
                                class="btn btn-buy">

                                Detail

                            </a>

                            <a href="beli.php?id=<?= $data['id_barang'] ?>"
                                class="btn btn-success">

                                <i class="fa fa-cart-plus"></i>

                            </a>

                        </div>
                    </div>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<footer>

    <h5>Ubiko Pancake</h5>

    <p>
        Dessert Ubi Modern dan Premium
    </p>

</div>

<?php } ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>