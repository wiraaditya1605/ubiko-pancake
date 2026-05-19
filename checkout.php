<<<<<<< HEAD
<?php
session_start();
include 'config/koneksi.php';

// cek member login
if(!isset($_SESSION['member'])){

    echo "

    <script>

        alert('Silakan login member terlebih dahulu!');

        window.location='login_member.php';

    </script>

    ";

    exit;

}

// cek cart
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    header("Location:index.php");
    exit;
}

// cek produk dipilih
if(!isset($_POST['pilih'])){

    die("Pilih produk terlebih dahulu!");

}

$produk_dipilih = $_POST['pilih'];

$total = 0;
$items = [];

// ambil data produk yang dipilih
foreach($produk_dipilih as $id_barang){

    if(!isset($_SESSION['cart'][$id_barang])){
        continue;
    }

    $jumlah = $_SESSION['cart'][$id_barang];
    $ambil = mysqli_query($koneksi,

    "SELECT * FROM barang
     WHERE id_barang='$id_barang'"

    );

    $barang = mysqli_fetch_array($ambil);

    if(!$barang){
        continue;
    }

    $subtotal = $barang['harga'] * $jumlah;

    $total += $subtotal;

    $items[] = [

        'id_barang'   => $barang['id_barang'],
        'nama_barang' => $barang['nama_barang'],
        'harga'       => $barang['harga'],
        'jumlah'      => $jumlah,
        'subtotal'    => $subtotal

    ];

}

// proses checkout
if(isset($_POST['checkout'])){

    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon  = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $tanggal  = date('Y-m-d');

    // simpan pembelian
    mysqli_query($koneksi,"INSERT INTO pembelian(

        id_member,
        nama_pembeli,
        alamat,
        telepon,
        tanggal,
        total,
        status

    ) VALUES(

        '{$_SESSION['member']['id_member']}',
        '$nama',
        '$alamat',
        '$telepon',
        '$tanggal',
        '$total',
        'Pending'

    )");

    // ambil id pembelian
    $id_pembelian = mysqli_insert_id($koneksi);

    // simpan detail pembelian
    foreach($items as $item){

        // cek stok terbaru
        $cek = mysqli_query($koneksi,

        "SELECT * FROM barang
         WHERE id_barang='{$item['id_barang']}'"

        );

        $barang = mysqli_fetch_array($cek);

        // cek stok cukup atau tidak
        if($item['jumlah'] > $barang['stok']){

            die("Stok produk tidak cukup!");

        }

        // kurangi stok
        $stok_baru = $barang['stok'] - $item['jumlah'];

        mysqli_query($koneksi,

        "UPDATE barang SET

        stok='$stok_baru'

        WHERE id_barang='{$item['id_barang']}'"

        );

        // simpan detail transaksi
        mysqli_query($koneksi,"INSERT INTO detail_pembelian VALUES(

            null,
            '$id_pembelian',
            '{$item['id_barang']}',
            '{$item['jumlah']}',
            '{$item['subtotal']}'

        )");

        // hapus produk yang sudah checkout
        unset($_SESSION['cart'][$item['id_barang']]);

    }

    echo "

    <script>

        alert('Checkout berhasil!');

        window.location='index.php';

    </script>

    ";

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
            font-family:Arial;
        }

        .checkout-box{
            width:850px;
            margin:50px auto;
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }

        .btn-orange{
            background:#fb8500;
            color:white;
            border:none;
        }

        .btn-orange:hover{
            background:#ff9900;
            color:white;
        }

        .table th{
            background:#ffb703;
        }

    </style>

</head>
<body>

<div class="checkout-box">

    <h3 class="mb-4">
        Checkout Pesanan
    </h3>

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>

            </tr>

        </thead>

        <tbody>

        <?php foreach($items as $item){ ?>

            <tr>

                <td>
                    <?= $item['nama_barang'] ?>
                </td>

                <td>
                    Rp <?= number_format($item['harga']) ?>
                </td>

                <td>
                    <?= $item['jumlah'] ?>
                </td>

                <td>
                    Rp <?= number_format($item['subtotal']) ?>
                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

    <h4 class="mb-4">

        Total Belanja :
        Rp <?= number_format($total) ?>

    </h4>

    <form method="POST">

        <?php foreach($produk_dipilih as $id){ ?>

            <input type="hidden"
                   name="pilih[]"
                   value="<?= $id ?>">

        <?php } ?>

        <div class="mb-3">

            <label>Nama Lengkap</label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Alamat</label>

            <textarea name="alamat"
                      class="form-control"
                      rows="4"
                      required></textarea>

        </div>

        <div class="mb-3">

            <label>No HP</label>

            <input type="text"
                   name="telepon"
                   class="form-control"
                   required>

        </div>

        <button type="submit"
                name="checkout"
                class="btn btn-orange">

            Checkout Sekarang

        </button>

        <a href="keranjang.php"
           class="btn btn-secondary">

           Kembali

        </a>

    </form>

</div>

</body>
</html>
```
=======
<?php
session_start();
include 'config/koneksi.php';

// cek member login
if(!isset($_SESSION['member'])){

    echo "

    <script>

        alert('Silakan login member terlebih dahulu!');

        window.location='login_member.php';

    </script>

    ";

    exit;

}

// cek cart
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    header("Location:index.php");
    exit;
}

// cek produk dipilih
if(!isset($_POST['pilih'])){

    die("Pilih produk terlebih dahulu!");

}

$produk_dipilih = $_POST['pilih'];

$total = 0;
$items = [];

// ambil data produk yang dipilih
foreach($produk_dipilih as $id_barang){

    if(!isset($_SESSION['cart'][$id_barang])){
        continue;
    }

    $jumlah = $_SESSION['cart'][$id_barang];
    $ambil = mysqli_query($koneksi,

    "SELECT * FROM barang
     WHERE id_barang='$id_barang'"

    );

    $barang = mysqli_fetch_array($ambil);

    if(!$barang){
        continue;
    }

    $subtotal = $barang['harga'] * $jumlah;

    $total += $subtotal;

    $items[] = [

        'id_barang'   => $barang['id_barang'],
        'nama_barang' => $barang['nama_barang'],
        'harga'       => $barang['harga'],
        'jumlah'      => $jumlah,
        'subtotal'    => $subtotal

    ];

}

// proses checkout
if(isset($_POST['checkout'])){

    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon  = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $tanggal  = date('Y-m-d');

    // simpan pembelian
    mysqli_query($koneksi,"INSERT INTO pembelian(

        id_member,
        nama_pembeli,
        alamat,
        telepon,
        tanggal,
        total,
        status

    ) VALUES(

        '{$_SESSION['member']['id_member']}',
        '$nama',
        '$alamat',
        '$telepon',
        '$tanggal',
        '$total',
        'Pending'

    )");

    // ambil id pembelian
    $id_pembelian = mysqli_insert_id($koneksi);

    // simpan detail pembelian
    foreach($items as $item){

        // cek stok terbaru
        $cek = mysqli_query($koneksi,

        "SELECT * FROM barang
         WHERE id_barang='{$item['id_barang']}'"

        );

        $barang = mysqli_fetch_array($cek);

        // cek stok cukup atau tidak
        if($item['jumlah'] > $barang['stok']){

            die("Stok produk tidak cukup!");

        }

        // kurangi stok
        $stok_baru = $barang['stok'] - $item['jumlah'];

        mysqli_query($koneksi,

        "UPDATE barang SET

        stok='$stok_baru'

        WHERE id_barang='{$item['id_barang']}'"

        );

        // simpan detail transaksi
        mysqli_query($koneksi,"INSERT INTO detail_pembelian VALUES(

            null,
            '$id_pembelian',
            '{$item['id_barang']}',
            '{$item['jumlah']}',
            '{$item['subtotal']}'

        )");

        // hapus produk yang sudah checkout
        unset($_SESSION['cart'][$item['id_barang']]);

    }

    echo "

    <script>

        alert('Checkout berhasil!');

        window.location='index.php';

    </script>

    ";

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
            font-family:Arial;
        }

        .checkout-box{
            width:850px;
            margin:50px auto;
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }

        .btn-orange{
            background:#fb8500;
            color:white;
            border:none;
        }

        .btn-orange:hover{
            background:#ff9900;
            color:white;
        }

        .table th{
            background:#ffb703;
        }

    </style>

</head>
<body>

<div class="checkout-box">

    <h3 class="mb-4">
        Checkout Pesanan
    </h3>

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>

            </tr>

        </thead>

        <tbody>

        <?php foreach($items as $item){ ?>

            <tr>

                <td>
                    <?= $item['nama_barang'] ?>
                </td>

                <td>
                    Rp <?= number_format($item['harga']) ?>
                </td>

                <td>
                    <?= $item['jumlah'] ?>
                </td>

                <td>
                    Rp <?= number_format($item['subtotal']) ?>
                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

    <h4 class="mb-4">

        Total Belanja :
        Rp <?= number_format($total) ?>

    </h4>

    <form method="POST">

        <?php foreach($produk_dipilih as $id){ ?>

            <input type="hidden"
                   name="pilih[]"
                   value="<?= $id ?>">

        <?php } ?>

        <div class="mb-3">

            <label>Nama Lengkap</label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Alamat</label>

            <textarea name="alamat"
                      class="form-control"
                      rows="4"
                      required></textarea>

        </div>

        <div class="mb-3">

            <label>No HP</label>

            <input type="text"
                   name="telepon"
                   class="form-control"
                   required>

        </div>

        <button type="submit"
                name="checkout"
                class="btn btn-orange">

            Checkout Sekarang

        </button>

        <a href="keranjang.php"
           class="btn btn-secondary">

           Kembali

        </a>

    </form>

</div>

</body>
</html>
```
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
