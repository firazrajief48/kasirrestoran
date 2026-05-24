<?php
function simpanmenu(){
    $nama = $_POST['nama_makanan'];
    $jenis = $_POST['jenis_makanan'];
    $harga = $_POST['harga'];
    $stock = $_POST['jumlah_stock'];
    $keterangan = $_POST['keterangan'];
    $nama_file = $_FILES['gambar']['name'];
    $source = $_FILES['gambar']['tmp_name'];
    $folder = '../upload/';

require ("../inc/config.php");
 move_uploaded_file($source, $folder.$nama_file);
    $insert = mysqli_query($conn, "INSERT INTO makanan VALUES (NULL, '$nama', '$jenis', '$harga', '$stock', '$keterangan','$nama_file')");

if($insert){
  echo "<script>alert('Data Berhasil disimpan, Terimakasih'); document.location='../manager/makanan/daftar_menu.php'</script>";
}else{
echo "<script>alert('Data gagal disimpan, coba lagi'); document.location='../manager/makanan/tambah_menu.php'</script>";

}
}

function updatemenu(){
$id = $_POST['id_makanan'];
$nama = $_POST['nama_makanan'];
$jenis = $_POST['jenis_makanan'];
$harga = $_POST['harga'];
$stock = $_POST['jumlah_stock'];
$keterangan = $_POST['keterangan'];
$nama_file = $_FILES['gambar']['name'];
$source = $_FILES['gambar']['tmp_name'];
$folder = '../upload/';


require ("../inc/config.php");

move_uploaded_file($source, $folder.$nama_file);
$update = mysqli_query($conn, "UPDATE makanan SET nama_makanan='$nama', jenis_makanan='$jenis', harga='$harga',jumlah_stock='$stock', keterangan='$keterangan' , gambar='$nama_file' WHERE id_makanan='$id' ");

if($update){
  echo "<script>alert('Data Berhasil diupdate, Terimakasih'); document.location='../manager/makanan/daftar_menu.php'</script>";
}else{
echo "<script>alert('Data gagal diupdate, coba lagi'); document.location='../manager/makanan/daftar_menu.php'</script>";

}
}

function deletemenu(){

$id=$_REQUEST['id'];
require ("../inc/config.php");
$delete=mysqli_query($conn, "DELETE FROM makanan WHERE id_makanan='$id'");
if($delete){
    echo "<script>alert('Data Berhasil dihapus, Terimakasih'); document.location='../manager/makanan/daftar_menu.php'</script>";
}else{
echo "<script>alert('Data gagal dihapus, coba lagi'); document.location='../manager/makanan/daftar_menu.php'</script>";

}
}


/*eksekusi data kasir*/
function simpankasir(){
$nama=$_POST['nama_kasir'];
$alamat=$_POST['alamat_kasir'];

require ("../inc/config.php");
$save=mysqli_query($conn, 
    "INSERT INTO kasir(id_kasir,nama_kasir,alamat_kasir)VALUES('','$nama','$alamat')");
if($save){
    echo "<script>alert('Data Berhasil disimpan, Terimakasih'); document.location='../admin/data_kasir.php'</script>";
}else{
echo "<script>alert('Data gagal disimpan, coba lagi'); document.location='../admin/data_kasir.php'</script>";

}
}
/*end eksekusi data kasir*/

/*Simpan Transaksi*/
function simpantransaksi(){
require ("../inc/config.php");
 session_start();
if(isset($_SESSION['pesanan'])){  

}
 foreach ($_SESSION['pesanan'] as $id_makanan => $value) {

 }
    $id_makanan=$_POST['id_makanan'];
    $tgl_penjualan = date("Y-m-d");
    $jumlah=$_POST['jumlah_beli'];
    $totalbelanja=$_POST['total_penjualan'];
    $id_user=$_POST['id_user'];
    $meja=$_POST['meja'];

/*Memasukkan jumlah uang dan menghitung total kembalian*/
    $jumlah_uang=$_POST['jumlah_uang'];
    $kembalian=$jumlah_uang-$totalbelanja;

/*Mengurangi jumlah stock pada table makanan setelah ada pelanggan yang melakukan pembelian */
    $selStok = mysqli_query($conn, "SELECT * FROM makanan WHERE id_makanan='$id_makanan'");
    $stok = mysqli_fetch_array($selStok);
    $jumlah_stock=$_POST['jumlah_stock'];
    $sisa=$jumlah_stock-$jumlah;
    if ($jumlah_uang < $totalbelanja) {
     echo "<script>alert('Uang Tidak Cukup!'); document.location='../kasir/transaksi_makanan/transaksi_makanan.php'</script>";  
      die();
    }

         if($jumlah_stock < $jumlah){
    echo "<script>alert('Stok Tidak Cukup!'); document.location='../kasir/menu_makanan.php'</script>";  
    }else{

    // Menyimpan data ke tabel pnjualan
          $insert = mysqli_query($conn, "INSERT INTO penjualan (id_penjualan, tgl_penjualan, total_penjualan, id_user, meja) VALUES ('',
            '$tgl_penjualan', '$totalbelanja', '$id_user', '$meja')");

    // Mendapatkan ID dari penjualan
          $id_terbaru = $conn->insert_id;

    // Menyimpan data ke tabel detail penjualan
          foreach ($_SESSION["pesanan"] as $id_makanan => $jumlah)
          {
            $insert = mysqli_query($conn, "INSERT INTO detail_penjualan (id_penjualan,id_makanan, jumlah_beli,id_user, jumlah_uang, kembalian) 
            VALUES ( '$id_terbaru','$id_makanan', '$jumlah', '$id_user', '$jumlah_uang', '$kembalian') ");
          }  

     // Mengosongkan pesanan
    unset($_SESSION["pesanan"]);  

    if($insert){
     //update stok
      $updatestok = mysqli_query($conn, "UPDATE makanan SET jumlah_stock='$sisa' WHERE id_makanan='$id_makanan' ");

      echo "<script>alert('Pesanan Berhasil!'); document.location='../kasir/template.php?aksi=awal'</script>";
    
    }
    }
  } 


function deletetransaksi(){
$id=$_REQUEST['id'];
require ("../inc/config.php");
$delete=mysqli_query($conn, "DELETE FROM penjualan WHERE id_penjualan='$id'");
if($delete){
    echo "<script>alert('Data Berhasil dihapus, Terimakasih'); document.location='../kasir/template.php?aksi=awal'</script>";
}else{
echo "<script>alert('Data gagal dihapus, coba lagi'); document.location='../kasir/catatan_transaksi.php'</script>";

}
}


/*Simpan Transaksi Paket*/
function simpantransaksipaket(){
require ("../inc/config.php");
 session_start();
if(isset($_SESSION['pesanan_paket'])){  

}
 foreach ($_SESSION['pesanan_paket'] as $id_paket => $value) {

 }
    $id_paket=$_POST['id_paket'];
    $tgl_penjualan_paket = date("Y-m-d");
    $jumlah=$_POST['jumlah_beli'];
    $totalbelanja=$_POST['total_transaksi'];
    $id_user=$_POST['id_user'];

/*Memasukkan jumlah uang dan menghitung total kembalian*/
    $jumlah_uang=$_POST['jumlah_uang'];
    $kembalian=$jumlah_uang-$totalbelanja;

/*Mengurangi jumlah stock pada table makanan setelah ada pelanggan yang melakukan pembelian */
    $selStok = mysqli_query($conn, "SELECT * FROM paket WHERE id_paket='$id_paket'");
    $stok = mysqli_fetch_array($selStok);
    $jumlah_stock=$_POST['jumlah'];
    $sisa=$jumlah_stock-$jumlah;

         if($jumlah_stock < $jumlah){
    echo "<script>alert('Stok Tidak Cukup!'); document.location='../kasir/menu_makanan.php'</script>";  
    }else{

    // Menyimpan data ke tabel pnjualan
          $insert = mysqli_query($conn, "INSERT INTO penjualan_paket (id_penjualanpaket, tgl_penjualan_paket, total_transaksi, id_user) VALUES ('',
            '$tgl_penjualan_paket', '$totalbelanja', '$id_user')");

    // Mendapatkan ID dari penjualan
          $id_terbaru = $conn->insert_id;

    // Menyimpan data ke tabel detail penjualan
          foreach ($_SESSION["pesanan_paket"] as $id_paket => $jumlah)
          {
            $insert = mysqli_query($conn, "INSERT INTO detail_penjualan_paket (id_penjualanpaket,id_paket, jumlah_beli,id_user, jumlah_uang, kembalian) 
            VALUES ( '$id_terbaru','$id_paket', '$jumlah', '$id_user', '$jumlah_uang', '$kembalian') ");
          }  

     // Mengosongkan pesanan
    unset($_SESSION["pesanan_paket"]);  

    if($insert){
     //update stok
      $updatestok = mysqli_query($conn, "UPDATE paket SET jumlah='$sisa' WHERE id_paket='$id_paket' ");

      echo "<script>alert('Pesanan Berhasil!'); document.location='../kasir/template.php?aksi=paket'</script>";
    
    }
    }
  } 

?>






