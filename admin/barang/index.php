<<<<<<< HEAD
<?php
session_start();
include '../../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
}

$query = mysqli_query($koneksi,"SELECT barang.*, kelompok.nama_kelompok
FROM barang
LEFT JOIN kelompok
ON barang.id_kelompok = kelompok.id_kelompok");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

        .sidebar a:hover{
            background:rgba(255,255,255,0.2);
        }

        .main{
            margin-left:250px;
            padding:30px;
        }

        .content{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .btn-orange{
            background:#fb8500;
            color:white;
        }

        .btn-orange:hover{
            background:#ff9900;
            color:white;
        }

        table img{
            border-radius:10px;
        }

    </style>

</head>
<body>

<div class="sidebar">

    <h2>Ubiko Admin</h2>

    <a href="../index.php">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="index.php">
        <i class="fa fa-box"></i> Data Barang
    </a>

    <a href="../logout.php">
        <i class="fa fa-sign-out-alt"></i> Logout
    </a>

</div>

<div class="main">

    <div class="content">

        <div class="d-flex justify-content-between mb-4">

            <h3>Data Barang</h3>

            <a href="tambah.php" class="btn btn-orange">
                <i class="fa fa-plus"></i> Tambah Barang
            </a>

        </div>

        <table class="table table-bordered table-hover">

            <thead class="table-warning">

                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;

            while($data = mysqli_fetch_array($query)){
            ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td>

                        <img src="../../assets/upload/<?= $data['foto_barang'] ?>"
                        width="80">

                    </td>

                    <td><?= $data['nama_barang'] ?></td>

                    <td>
                        Rp <?= number_format($data['harga']) ?>
                    </td>

                    <td>
                        <?= $data['nama_kelompok'] ?>
                    </td>

                    <td><?= $data['stok'] ?></td>

                    <td>

                        <a href="edit.php?id=<?= $data['id_barang'] ?>"
                        class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a href="hapus.php?id=<?= $data['id_barang'] ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus data?')">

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

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
}

$query = mysqli_query($koneksi,"SELECT barang.*, kelompok.nama_kelompok
FROM barang
LEFT JOIN kelompok
ON barang.id_kelompok = kelompok.id_kelompok");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

        .sidebar a:hover{
            background:rgba(255,255,255,0.2);
        }

        .main{
            margin-left:250px;
            padding:30px;
        }

        .content{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .btn-orange{
            background:#fb8500;
            color:white;
        }

        .btn-orange:hover{
            background:#ff9900;
            color:white;
        }

        table img{
            border-radius:10px;
        }

    </style>

</head>
<body>

<div class="sidebar">

    <h2>Ubiko Admin</h2>

    <a href="../index.php">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="index.php">
        <i class="fa fa-box"></i> Data Barang
    </a>

    <a href="../logout.php">
        <i class="fa fa-sign-out-alt"></i> Logout
    </a>

</div>

<div class="main">

    <div class="content">

        <div class="d-flex justify-content-between mb-4">

            <h3>Data Barang</h3>

            <a href="tambah.php" class="btn btn-orange">
                <i class="fa fa-plus"></i> Tambah Barang
            </a>

        </div>

        <table class="table table-bordered table-hover">

            <thead class="table-warning">

                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;

            while($data = mysqli_fetch_array($query)){
            ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td>

                        <img src="../../assets/upload/<?= $data['foto_barang'] ?>"
                        width="80">

                    </td>

                    <td><?= $data['nama_barang'] ?></td>

                    <td>
                        Rp <?= number_format($data['harga']) ?>
                    </td>

                    <td>
                        <?= $data['nama_kelompok'] ?>
                    </td>

                    <td><?= $data['stok'] ?></td>

                    <td>

                        <a href="edit.php?id=<?= $data['id_barang'] ?>"
                        class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a href="hapus.php?id=<?= $data['id_barang'] ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus data?')">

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