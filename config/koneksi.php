<<<<<<< HEAD
<?php

$koneksi = mysqli_connect(
    "localhost:3307",
    "root",
    "",
    "db_bazar_toko"
);

if(!$koneksi){
    die("Koneksi database gagal : " . mysqli_connect_error());
}

=======
<?php

$koneksi = mysqli_connect(
    "localhost:3307",
    "root",
    "",
    "db_bazar_toko"
);

if(!$koneksi){
    die("Koneksi database gagal : " . mysqli_connect_error());
}

>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
?>