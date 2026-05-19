<<<<<<< HEAD
<?php
session_start();
include '../../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
}

$id = $_GET['id'];

$query = mysqli_query($koneksi,
"SELECT * FROM barang WHERE id_barang='$id'");

$data = mysqli_fetch_array($query);

if(isset($_POST['update'])){

    $nama_barang = $_POST['nama_barang'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    $deskripsi   = $_POST['deskripsi'];

    $foto = $_FILES['foto_barang']['name'];
    $tmp  = $_FILES['foto_barang']['tmp_name'];

    // cek jika upload foto baru
    if($foto != ''){

        move_uploaded_file(
            $tmp,
            "../../assets/upload/".$foto
        );

        mysqli_query($koneksi,"UPDATE barang SET

            nama_barang = '$nama_barang',
            harga       = '$harga',
            stok        = '$stok',
            deskripsi   = '$deskripsi',
            foto_barang = '$foto'

            WHERE id_barang='$id'

        ");

    }else{

        mysqli_query($koneksi,"UPDATE barang SET

            nama_barang = '$nama_barang',
            harga       = '$harga',
            stok        = '$stok',
            deskripsi   = '$deskripsi'

            WHERE id_barang='$id'

        ");

    }

    header("Location:index.php");

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
            font-family:Arial;
        }

        .container-box{
            width:700px;
            margin:40px auto;
            background:white;
            padding:30px;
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

        img{
            border-radius:15px;
            margin-top:10px;
        }

    </style>

</head>
<body>

<div class="container-box">

    <h3 class="mb-4">Edit Barang</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">

            <label>Nama Barang</label>

            <input type="text"
                   name="nama_barang"
                   class="form-control"
                   value="<?= $data['nama_barang'] ?>"
                   required>

        </div>

        <div class="mb-3">

            <label>Harga</label>

            <input type="number"
                   name="harga"
                   class="form-control"
                   value="<?= $data['harga'] ?>"
                   required>

        </div>

        <div class="mb-3">

            <label>Stok</label>

            <input type="number"
                   name="stok"
                   class="form-control"
                   value="<?= $data['stok'] ?>"
                   required>

        </div>

        <div class="mb-3">

            <label>Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="5"><?= $data['deskripsi'] ?></textarea>

        </div>

        <div class="mb-3">

            <label>Foto Lama</label>

            <br>

            <img src="../../assets/upload/<?= $data['foto_barang'] ?>"
                 width="120">

        </div>

        <div class="mb-3">

            <label>Ganti Foto</label>

            <input type="file"
                   name="foto_barang"
                   class="form-control">

        </div>

        <button type="submit"
                name="update"
                class="btn btn-orange">

            Update Barang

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

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
}

$id = $_GET['id'];

$query = mysqli_query($koneksi,
"SELECT * FROM barang WHERE id_barang='$id'");

$data = mysqli_fetch_array($query);

if(isset($_POST['update'])){

    $nama_barang = $_POST['nama_barang'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    $deskripsi   = $_POST['deskripsi'];

    $foto = $_FILES['foto_barang']['name'];
    $tmp  = $_FILES['foto_barang']['tmp_name'];

    // cek jika upload foto baru
    if($foto != ''){

        move_uploaded_file(
            $tmp,
            "../../assets/upload/".$foto
        );

        mysqli_query($koneksi,"UPDATE barang SET

            nama_barang = '$nama_barang',
            harga       = '$harga',
            stok        = '$stok',
            deskripsi   = '$deskripsi',
            foto_barang = '$foto'

            WHERE id_barang='$id'

        ");

    }else{

        mysqli_query($koneksi,"UPDATE barang SET

            nama_barang = '$nama_barang',
            harga       = '$harga',
            stok        = '$stok',
            deskripsi   = '$deskripsi'

            WHERE id_barang='$id'

        ");

    }

    header("Location:index.php");

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
            font-family:Arial;
        }

        .container-box{
            width:700px;
            margin:40px auto;
            background:white;
            padding:30px;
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

        img{
            border-radius:15px;
            margin-top:10px;
        }

    </style>

</head>
<body>

<div class="container-box">

    <h3 class="mb-4">Edit Barang</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">

            <label>Nama Barang</label>

            <input type="text"
                   name="nama_barang"
                   class="form-control"
                   value="<?= $data['nama_barang'] ?>"
                   required>

        </div>

        <div class="mb-3">

            <label>Harga</label>

            <input type="number"
                   name="harga"
                   class="form-control"
                   value="<?= $data['harga'] ?>"
                   required>

        </div>

        <div class="mb-3">

            <label>Stok</label>

            <input type="number"
                   name="stok"
                   class="form-control"
                   value="<?= $data['stok'] ?>"
                   required>

        </div>

        <div class="mb-3">

            <label>Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="5"><?= $data['deskripsi'] ?></textarea>

        </div>

        <div class="mb-3">

            <label>Foto Lama</label>

            <br>

            <img src="../../assets/upload/<?= $data['foto_barang'] ?>"
                 width="120">

        </div>

        <div class="mb-3">

            <label>Ganti Foto</label>

            <input type="file"
                   name="foto_barang"
                   class="form-control">

        </div>

        <button type="submit"
                name="update"
                class="btn btn-orange">

            Update Barang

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