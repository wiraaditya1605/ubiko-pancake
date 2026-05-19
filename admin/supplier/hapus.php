<<<<<<< HEAD
<?php

include '../../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,
"DELETE FROM supplier WHERE id_supplier='$id'");

header("Location:index.php");

=======
<?php

include '../../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,
"DELETE FROM supplier WHERE id_supplier='$id'");

header("Location:index.php");

>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
?>