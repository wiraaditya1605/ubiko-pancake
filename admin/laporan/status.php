<<<<<<< HEAD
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

=======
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

>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
?>