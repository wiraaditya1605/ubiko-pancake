<<<<<<< HEAD
<?php
session_start();

$id = $_GET['id'];

// hapus produk dari cart
unset($_SESSION['cart'][$id]);

echo "

<script>

    alert('Produk berhasil dihapus dari keranjang');

    window.location='keranjang.php';

</script>

";
=======
<?php
session_start();

$id = $_GET['id'];

// hapus produk dari cart
unset($_SESSION['cart'][$id]);

echo "

<script>

    alert('Produk berhasil dihapus dari keranjang');

    window.location='keranjang.php';

</script>

";
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
?>