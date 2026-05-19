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
?>