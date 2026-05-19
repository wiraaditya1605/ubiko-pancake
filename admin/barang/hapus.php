<?php
include '../../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi,
"SELECT * FROM barang WHERE id_barang='$id'");

$data = mysqli_fetch_array($query);

$foto = $data['foto_barang'];

if(file_exists("../../assets/upload/".$foto)){

    unlink("../../assets/upload/".$foto);

}

mysqli_query($koneksi,
"DELETE FROM barang WHERE id_barang='$id'");

header("Location:index.php");
?>