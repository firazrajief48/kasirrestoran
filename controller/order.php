<?php 
session_start();
$id_makanan = $_GET['id_makanan'];

if (isset($_SESSION['pesanan'][$id_makanan]))
{
	$_SESSION['pesanan'][$id_makanan]+=1;
}

else 
{
	$_SESSION['pesanan'][$id_makanan]=1;
}

/*echo "<script>alert('Produk telah masuk ke pesanan anda');</script>";*/
echo "<script>location= '../kasir/transaksi_makanan/transaksi_makanan.php'</script>";

 ?>



 