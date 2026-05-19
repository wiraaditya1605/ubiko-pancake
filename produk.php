<<<<<<< HEAD
<?php
include 'config/koneksi.php';

$query = mysqli_query($koneksi,
"SELECT * FROM barang ORDER BY id_barang DESC");
?>

<style>

.product-title{
    font-weight:bold;
    color:#fb8500;
}

.product-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    transition:0.3s;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    background:white;
}

.product-card:hover{
    transform:translateY(-10px);
}

.product-img{
    height:250px;
    object-fit:cover;
}

.btn-orange{
    background:#fb8500;
    color:white;
    border:none;
    border-radius:10px;
}

.btn-orange:hover{
    background:#ff9900;
    color:white;
}

.section-title{
    font-weight:bold;
    color:#333;
}

body{
    background:#f4f6f9;
}

</style>

<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="section-title">
            Produk Ubiko Pancake
        </h1>

        <p class="text-muted">
            Pancake premium dengan rasa terbaik
        </p>

    </div>

    <div class="row">

    <?php while($data=mysqli_fetch_array($query)){ ?>

        <div class="col-md-3 mb-4">

            <div class="card product-card h-100">

                <img src="assets/upload/<?= $data['foto_barang'] ?>"
                     class="product-img w-100">

                <div class="card-body">

                    <h5 class="product-title">

                        <?= $data['nama_barang'] ?>

                    </h5>

                    <h4 class="text-dark mb-3">

                        Rp <?= number_format($data['harga']) ?>

                    </h4>

                    <div class="d-flex
                                justify-content-between
                                align-items-center">

                        <a href="index.php?halaman=detail&id=<?= $data['id_barang'] ?>"
                        class="btn btn-dark">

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

    <?php } ?>

    </div>

=======
<?php
include 'config/koneksi.php';

$query = mysqli_query($koneksi,
"SELECT * FROM barang ORDER BY id_barang DESC");
?>

<style>

.product-title{
    font-weight:bold;
    color:#fb8500;
}

.product-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    transition:0.3s;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    background:white;
}

.product-card:hover{
    transform:translateY(-10px);
}

.product-img{
    height:250px;
    object-fit:cover;
}

.btn-orange{
    background:#fb8500;
    color:white;
    border:none;
    border-radius:10px;
}

.btn-orange:hover{
    background:#ff9900;
    color:white;
}

.section-title{
    font-weight:bold;
    color:#333;
}

body{
    background:#f4f6f9;
}

</style>

<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="section-title">
            Produk Ubiko Pancake
        </h1>

        <p class="text-muted">
            Pancake premium dengan rasa terbaik
        </p>

    </div>

    <div class="row">

    <?php while($data=mysqli_fetch_array($query)){ ?>

        <div class="col-md-3 mb-4">

            <div class="card product-card h-100">

                <img src="assets/upload/<?= $data['foto_barang'] ?>"
                     class="product-img w-100">

                <div class="card-body">

                    <h5 class="product-title">

                        <?= $data['nama_barang'] ?>

                    </h5>

                    <h4 class="text-dark mb-3">

                        Rp <?= number_format($data['harga']) ?>

                    </h4>

                    <div class="d-flex
                                justify-content-between
                                align-items-center">

                        <a href="index.php?halaman=detail&id=<?= $data['id_barang'] ?>"
                        class="btn btn-dark">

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

    <?php } ?>

    </div>

>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
</div>