<<<<<<< HEAD
<?php
session_start();
include '../../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
}

$query = mysqli_query($koneksi,
"SELECT * FROM pembelian ORDER BY id_pembelian DESC");

$total_penjualan = 0;
$grafik = mysqli_query($koneksi,

"SELECT tanggal, SUM(total) as total_harian
 FROM pembelian
 GROUP BY tanggal
 ORDER BY tanggal ASC"

);

$tanggal = [];
$total_harian = [];

while($g = mysqli_fetch_array($grafik)){

    $tanggal[] = $g['tanggal'];
    $total_harian[] = $g['total_harian'];

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Laporan Pembelian</title>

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

        .card-total{
            background:linear-gradient(45deg,#2a9d8f,#52b788);
            color:white;
            border-radius:20px;
            padding:25px;
            margin-bottom:25px;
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
        <i class="fa fa-box"></i> Data Barang
    </a>

    <a href="index.php">
        <i class="fa fa-chart-column"></i> Laporan
    </a>

    <a href="../logout.php">
        <i class="fa fa-sign-out-alt"></i> Logout
    </a>

</div>

<div class="main">

    <div class="content">

        <h3 class="mb-4">
            Laporan Pembelian
        </h3>

        <a href="cetak.php"
            target="_blank"
            class="btn btn-danger mb-4">

            Cetak PDF

        </a>

<div class="card mb-4">

    <div class="card-body">

        <h4 class="mb-4">
            Grafik Penjualan
        </h4>

        <canvas id="grafikPenjualan"
                height="80"></canvas>
    </div>

</div>

        <table class="table table-bordered table-hover">

            <thead class="table-warning">

                <tr>

                    <th>No</th>
                    <th>Nama Pembeli</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;

            while($data = mysqli_fetch_array($query)){

                $total_penjualan += $data['total'];
            ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td>
                        <?= $data['nama_pembeli'] ?>
                    </td>

                    <td>
                        <?= $data['alamat'] ?>
                    </td>

                    <td>
                        <?= $data['telepon'] ?>
                    </td>

                    <td>
                        <?= $data['tanggal'] ?>
                    </td>

                    <td>

                        Rp <?= number_format($data['total']) ?>

                    </td>

                    <td>

                        <?php if($data['status']=='Pending'){ ?>

                        <span class="badge bg-warning">

                        Pending

                        </span>

                        <?php }elseif($data['status']=='Diproses'){ ?>

                        <span class="badge bg-primary">

                        Diproses

                        </span>

                        <?php }elseif($data['status']=='Dikirim'){ ?>

                        <span class="badge bg-info">

                        Dikirim

                        </span>

                        <?php }else{ ?>

                        <span class="badge bg-success">

                        Selesai

                        </span>

                        <?php } ?>

                    </td>

                    <td>

                        <a href="detail.php?id=<?= $data['id_pembelian'] ?>"
                        class="btn btn-primary btn-sm">

                        Detail

                        </a>

                        <a href="status.php?id=<?= $data['id_pembelian'] ?>&status=Diproses"
                            class="btn btn-warning btn-sm">

                            Proses

                            </a>

                            <a href="status.php?id=<?= $data['id_pembelian'] ?>&status=Dikirim"
                            class="btn btn-info btn-sm">

                            Kirim

                            </a>

                            <a href="status.php?id=<?= $data['id_pembelian'] ?>&status=Selesai"
                            class="btn btn-success btn-sm">

                            Selesai

                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

        <div class="card-total">

            <h4>Total Penjualan</h4>

            <h2>

                Rp <?= number_format($total_penjualan) ?>

            </h2>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('grafikPenjualan');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: <?= json_encode($tanggal) ?>,

        datasets: [{

            label: 'Total Penjualan',

            data: <?= json_encode($total_harian) ?>,

            borderWidth: 1

        }]

    },

    options: {

        responsive: true,

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});

</script>
</body>
=======
<?php
session_start();
include '../../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
}

$query = mysqli_query($koneksi,
"SELECT * FROM pembelian ORDER BY id_pembelian DESC");

$total_penjualan = 0;
$grafik = mysqli_query($koneksi,

"SELECT tanggal, SUM(total) as total_harian
 FROM pembelian
 GROUP BY tanggal
 ORDER BY tanggal ASC"

);

$tanggal = [];
$total_harian = [];

while($g = mysqli_fetch_array($grafik)){

    $tanggal[] = $g['tanggal'];
    $total_harian[] = $g['total_harian'];

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Laporan Pembelian</title>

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

        .card-total{
            background:linear-gradient(45deg,#2a9d8f,#52b788);
            color:white;
            border-radius:20px;
            padding:25px;
            margin-bottom:25px;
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
        <i class="fa fa-box"></i> Data Barang
    </a>

    <a href="index.php">
        <i class="fa fa-chart-column"></i> Laporan
    </a>

    <a href="../logout.php">
        <i class="fa fa-sign-out-alt"></i> Logout
    </a>

</div>

<div class="main">

    <div class="content">

        <h3 class="mb-4">
            Laporan Pembelian
        </h3>

        <a href="cetak.php"
            target="_blank"
            class="btn btn-danger mb-4">

            Cetak PDF

        </a>

<div class="card mb-4">

    <div class="card-body">

        <h4 class="mb-4">
            Grafik Penjualan
        </h4>

        <canvas id="grafikPenjualan"
                height="80"></canvas>
    </div>

</div>

        <table class="table table-bordered table-hover">

            <thead class="table-warning">

                <tr>

                    <th>No</th>
                    <th>Nama Pembeli</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;

            while($data = mysqli_fetch_array($query)){

                $total_penjualan += $data['total'];
            ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td>
                        <?= $data['nama_pembeli'] ?>
                    </td>

                    <td>
                        <?= $data['alamat'] ?>
                    </td>

                    <td>
                        <?= $data['telepon'] ?>
                    </td>

                    <td>
                        <?= $data['tanggal'] ?>
                    </td>

                    <td>

                        Rp <?= number_format($data['total']) ?>

                    </td>

                    <td>

                        <?php if($data['status']=='Pending'){ ?>

                        <span class="badge bg-warning">

                        Pending

                        </span>

                        <?php }elseif($data['status']=='Diproses'){ ?>

                        <span class="badge bg-primary">

                        Diproses

                        </span>

                        <?php }elseif($data['status']=='Dikirim'){ ?>

                        <span class="badge bg-info">

                        Dikirim

                        </span>

                        <?php }else{ ?>

                        <span class="badge bg-success">

                        Selesai

                        </span>

                        <?php } ?>

                    </td>

                    <td>

                        <a href="detail.php?id=<?= $data['id_pembelian'] ?>"
                        class="btn btn-primary btn-sm">

                        Detail

                        </a>

                        <a href="status.php?id=<?= $data['id_pembelian'] ?>&status=Diproses"
                            class="btn btn-warning btn-sm">

                            Proses

                            </a>

                            <a href="status.php?id=<?= $data['id_pembelian'] ?>&status=Dikirim"
                            class="btn btn-info btn-sm">

                            Kirim

                            </a>

                            <a href="status.php?id=<?= $data['id_pembelian'] ?>&status=Selesai"
                            class="btn btn-success btn-sm">

                            Selesai

                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

        <div class="card-total">

            <h4>Total Penjualan</h4>

            <h2>

                Rp <?= number_format($total_penjualan) ?>

            </h2>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('grafikPenjualan');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: <?= json_encode($tanggal) ?>,

        datasets: [{

            label: 'Total Penjualan',

            data: <?= json_encode($total_harian) ?>,

            borderWidth: 1

        }]

    },

    options: {

        responsive: true,

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});

</script>
</body>
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</html>