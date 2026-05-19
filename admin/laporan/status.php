<?php

include '../../config/koneksi.php';

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($koneksi,

"UPDATE pembelian SET

status='$status'

WHERE id_pembelian='$id'"

);

header("Location:index.php");

?>