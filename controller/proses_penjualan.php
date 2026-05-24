<?php

$id_penjualan=$_POST['id_penjualan'];
$id_makanan=$_POST['id_makanan'];
$tgl_penjualan=$_POST['tgl_penjualan'];
$jumlah_pembelian=$_POST['jumlah_beli'];
$id_user=$_POST['id_user'];


require ("../inc/config.php");

$jum=count($id_penjualan);

for($a=0;$a<$jum;$a++){
$sql2 = "INSERT INTO penjualan VALUES('$id_penjualan[$a]','$id_makanan[$a]','$tgl_penjualan[$a]','$jumlah_beli[$a]','$id_user[$a]')";
mysqli_query($conn,$sql2);
}

if($sql2){
	echo "<script>alert('Data Berhasil disimpan, Terimakasih'); document.location='../kasir/menu_makanan.php'</script>";
}else{
echo "<script>alert('Data gagal disimpan, coba lagi'); document.location='../kasir/menu_makanan.php'</script>";

}

?>