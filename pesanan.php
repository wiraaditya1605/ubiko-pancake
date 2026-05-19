<<<<<<< HEAD
<?php
session_start();
include 'config/koneksi.php';

// cek login member
if(!isset($_SESSION['member'])){

    echo "

    <script>

        alert('Silakan login member terlebih dahulu!');

        window.location='login_member.php';

    </script>

    ";

    exit;

}

$id_member = $_SESSION['member']['id_member'];

$query = mysqli_query($koneksi,

"SELECT * FROM pembelian

WHERE id_member='$id_member'

ORDER BY id_pembelian DESC"

);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Pesanan Saya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.box{
    width:950px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.title{
    font-weight:bold;
    color:#800080;
}

.table th{
    background:#ffb703;
}

.badge-status{
    background:#fb8500;
    color:white;
    padding:8px 15px;
    border-radius:20px;
}

</style>

</head>
<body>

<div class="container">

    <div class="box">

        <div class="d-flex
                    justify-content-between
                    align-items-center
                    mb-4">

            <h3 class="title">

                <i class="fa fa-shopping-bag"></i>
                Pesanan Saya

            </h3>

            <a href="index.php"
               class="btn btn-secondary">

               Kembali

            </a>

        </div>

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Total</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;

            while($data=mysqli_fetch_array($query)){
            ?>

                <tr>

                    <td>

                        <?= $no++ ?>

                    </td>

                    <td>

                        <?= $data['tanggal'] ?>

                    </td>

                    <td>

                        <?= $data['nama_pembeli'] ?>

                    </td>

                    <td>

                        Rp <?= number_format($data['total']) ?>

                    </td>

                    <td>

                        <span class="badge-status">

                            <?= $data['status'] ?>

                        </span>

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
include 'config/koneksi.php';

// cek login member
if(!isset($_SESSION['member'])){

    echo "

    <script>

        alert('Silakan login member terlebih dahulu!');

        window.location='login_member.php';

    </script>

    ";

    exit;

}

$id_member = $_SESSION['member']['id_member'];

$query = mysqli_query($koneksi,

"SELECT * FROM pembelian

WHERE id_member='$id_member'

ORDER BY id_pembelian DESC"

);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Pesanan Saya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.box{
    width:950px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.title{
    font-weight:bold;
    color:#800080;
}

.table th{
    background:#ffb703;
}

.badge-status{
    background:#fb8500;
    color:white;
    padding:8px 15px;
    border-radius:20px;
}

</style>

</head>
<body>

<div class="container">

    <div class="box">

        <div class="d-flex
                    justify-content-between
                    align-items-center
                    mb-4">

            <h3 class="title">

                <i class="fa fa-shopping-bag"></i>
                Pesanan Saya

            </h3>

            <a href="index.php"
               class="btn btn-secondary">

               Kembali

            </a>

        </div>

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Total</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;

            while($data=mysqli_fetch_array($query)){
            ?>

                <tr>

                    <td>

                        <?= $no++ ?>

                    </td>

                    <td>

                        <?= $data['tanggal'] ?>

                    </td>

                    <td>

                        <?= $data['nama_pembeli'] ?>

                    </td>

                    <td>

                        Rp <?= number_format($data['total']) ?>

                    </td>

                    <td>

                        <span class="badge-status">

                            <?= $data['status'] ?>

                        </span>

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