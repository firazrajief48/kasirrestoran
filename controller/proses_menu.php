<?php
if(isset($_POST['simpan'])){
  require("eksekusi.php");
  simpanmenu();
}else if (isset($_POST['update'])){
  require("eksekusi.php");
  updatemenu();
}else if(isset($_GET['aksi'])){
    if($_GET['aksi']=="delete"){
      require("eksekusi.php");
      deletemenu();
    }
}else{
  echo "Content Tidak Ada";
}
?>