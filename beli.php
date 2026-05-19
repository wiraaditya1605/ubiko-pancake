<<<<<<< HEAD
<?php
session_start();

$id = $_GET['id'];

// jika produk sudah ada di cart
if(isset($_SESSION['cart'][$id])){

    $_SESSION['cart'][$id] += 1;

}else{

    $_SESSION['cart'][$id] = 1;

}

// kembali ke keranjang
header("Location:keranjang.php");
=======
<?php
session_start();

$id = $_GET['id'];

// jika produk sudah ada di cart
if(isset($_SESSION['cart'][$id])){

    $_SESSION['cart'][$id] += 1;

}else{

    $_SESSION['cart'][$id] = 1;

}

// kembali ke keranjang
header("Location:keranjang.php");
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
?>