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

?>