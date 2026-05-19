<?php

include '../../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,
"DELETE FROM kelompok WHERE id_kelompok='$id'");

header("Location:index.php");

?>