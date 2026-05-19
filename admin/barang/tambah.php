<<<<<<< HEAD
<?php
session_start();
include '../../config/koneksi.php';
$merek = mysqli_query($koneksi,
"SELECT * FROM merek");
$kategori = mysqli_query($koneksi,
"SELECT * FROM kelompok");

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
}

if(isset($_POST['simpan'])){

    $nama_barang = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $foto = $_FILES['foto_barang']['name'];
    $tmp  = $_FILES['foto_barang']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../../assets/upload/".$foto
    );

    mysqli_query($koneksi,"INSERT INTO barang VALUES(

        null,
        '$_POST[nama_barang]',
        '$_POST[merek]',
        '$_POST[kategori]',
        '$_POST[harga]',
        '$_POST[stok]',
        '$_POST[deskripsi]',
        '$foto'

    )");

    header("Location:index.php");

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>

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

    </style>

</head>
<body>

<div class="container-box">

    <h3 class="mb-4">Tambah Barang</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">

            <label>Nama Barang</label>

            <input type="text"
                   name="nama_barang"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

        <div class="mb-3">

        <label>Merek</label>

        <select name="merek"
                class="form-control"
                required>

        <option value="">
        -- Pilih Merek --
        </option>

        <?php while($m=mysqli_fetch_array($merek)){ ?>

        <option value="<?= $m['id_merek'] ?>">

        <?= $m['nama_merek'] ?>

        </option>

        <?php } ?>

        </select>
        <label>Kategori</label>

        <select name="kategori"
                class="form-control"
                required>

        <option value="">
        -- Pilih Kategori --
        </option>

        <?php while($k=mysqli_fetch_array($kategori)){ ?>

        <option value="<?= $k['id_kelompok'] ?>">

        <?= $k['nama_kelompok'] ?>

        </option>

        <?php } ?>

        </select>

        </div>
            <label>Harga</label>

            <input type="number"
                   name="harga"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Stok</label>

            <input type="number"
                   name="stok"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="5"></textarea>

        </div>

        <div class="mb-3">

            <label>Foto Barang</label>

            <input type="file"
                   name="foto_barang"
                   class="form-control"
                   required>

        </div>

        <button type="submit"
                name="simpan"
                class="btn btn-orange">

            Simpan Barang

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
$merek = mysqli_query($koneksi,
"SELECT * FROM merek");
$kategori = mysqli_query($koneksi,
"SELECT * FROM kelompok");

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
}

if(isset($_POST['simpan'])){

    $nama_barang = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $foto = $_FILES['foto_barang']['name'];
    $tmp  = $_FILES['foto_barang']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../../assets/upload/".$foto
    );

    mysqli_query($koneksi,"INSERT INTO barang VALUES(

        null,
        '$_POST[nama_barang]',
        '$_POST[merek]',
        '$_POST[kategori]',
        '$_POST[harga]',
        '$_POST[stok]',
        '$_POST[deskripsi]',
        '$foto'

    )");

    header("Location:index.php");

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>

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

    </style>

</head>
<body>

<div class="container-box">

    <h3 class="mb-4">Tambah Barang</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">

            <label>Nama Barang</label>

            <input type="text"
                   name="nama_barang"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

        <div class="mb-3">

        <label>Merek</label>

        <select name="merek"
                class="form-control"
                required>

        <option value="">
        -- Pilih Merek --
        </option>

        <?php while($m=mysqli_fetch_array($merek)){ ?>

        <option value="<?= $m['id_merek'] ?>">

        <?= $m['nama_merek'] ?>

        </option>

        <?php } ?>

        </select>
        <label>Kategori</label>

        <select name="kategori"
                class="form-control"
                required>

        <option value="">
        -- Pilih Kategori --
        </option>

        <?php while($k=mysqli_fetch_array($kategori)){ ?>

        <option value="<?= $k['id_kelompok'] ?>">

        <?= $k['nama_kelompok'] ?>

        </option>

        <?php } ?>

        </select>

        </div>
            <label>Harga</label>

            <input type="number"
                   name="harga"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Stok</label>

            <input type="number"
                   name="stok"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="5"></textarea>

        </div>

        <div class="mb-3">

            <label>Foto Barang</label>

            <input type="file"
                   name="foto_barang"
                   class="form-control"
                   required>

        </div>

        <button type="submit"
                name="simpan"
                class="btn btn-orange">

            Simpan Barang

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