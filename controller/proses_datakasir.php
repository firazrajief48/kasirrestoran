<?php 
	if(isset($_POST['simpan'])){
		require("eksekusi.php");
		simpankasir();
	}else if(isset($_POST['update'])){
		require("eksekusi.php");
		updatekasir();
	}else if(isset($_GET['aksi'])){
		if($_GET['aksi']=="delete"){
			require("eksekusi.php");
			deletekasir();
		}
	}else{
		echo "content tidak ada";
	}
?>