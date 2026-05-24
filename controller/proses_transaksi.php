<?php
if(isset($_POST['simpan'])){
  require("eksekusi.php");
  simpantransaksi();
}else if(isset($_GET['aksi'])){
    if($_GET['aksi']=="delete"){
      require("eksekusi.php");
      deletetransaksi();
    }
}else{
  echo "Content Tidak Ada";
}
?>