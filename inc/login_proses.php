<?php 
require("config.php");
$username = $_POST['username'];
$password = $_POST['password'];

$encrypt_pass = md5(addslashes($_POST['password'])); //membuat karakter password menjadi tidak b

$query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password' OR password='$encrypt_pass'");

$cari = mysqli_num_rows($query);
if ( $cari > 0 ){
    $data = mysqli_fetch_assoc($query);  //menampilkan data Object & Array 
    if ($data['level'] == "Admin Restoran"){
        session_start();
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;
        $_SESSION['password'] = $encrypt_pass;
        $_SESSION['level'] = $level;
        header("Location:../admin/index.php");
    } else if ($data['level'] == "Manager Restoran"){
        session_start();
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;
        $_SESSION['password'] = $encrypt_pass;
        $_SESSION['level'] = $level;
        header("Location:../manager/index.php");
    }else if ($data['level'] == "Kasir Restoran"){
        session_start();
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;
        $_SESSION['password'] = $encrypt_pass;
        $_SESSION['level'] = $level;
        header("Location:../kasir/index.php");
    }else if ($data['level'] == "Customer Restoran"){
        session_start();
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;
        $_SESSION['password'] = $encrypt_pass;
        $_SESSION['level'] = $level;
        header("Location:../customer/index.php");
    }
} else {
    echo "<script> alert('Username atau Password yang anda masukkan SALAH'); document.location='../login.php';</script>";
}

?>