<?php

include '../../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,
"DELETE FROM member WHERE id_member='$id'");

header("Location:index.php");
?>