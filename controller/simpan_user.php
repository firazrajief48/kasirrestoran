<?php
//Include file koneksi ke database
include "../inc/config.php";

//menerima nilai dari kiriman form pendaftaran
$username=$_POST["username"];
$password=$_POST["password"]; //untuk password digunakan enskripsi md5
$nama_lengkap=$_POST["nama_lengkap"];
$level=$_POST["level"];
$id_kasir=$_POST["id_kasir"];



//Menginput data ke tabel
  $hasil=mysqli_query($conn, "INSERT INTO user (username,password,nama_lengkap,level,id_kasir) VALUES('$username','$password','$nama_lengkap','$level','$id_kasir')");

//Kondisi apakah berhasil atau tidak
  if ($hasil) 
  {
	echo "<script>
				alert('Berhasil Menambah User !');
				document.location='../admin/index.php';
		  </script>";
  }
  else 
  {
	echo "<script>
				alert('Registrasi Anda Gagal !');
				document.location='admin/tambah_user.php';
		  </script>";
  }

?>