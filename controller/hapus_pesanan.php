<?php 
session_start();
 
$id_makanan = $_GET["id_makanan"];

unset($_SESSION["pesanan"][$id_makanan]);

//echo "<script>alert('Produk telah dihapus');</script>"; 
echo "<script>location= '../kasir/transaksi_makanan/transaksi_makanan.php'</script>";


?>