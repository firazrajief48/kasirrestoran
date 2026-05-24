<?php

session_start(); // memulai session, session digunakan untuk menyimpan data sementara kedalam session itu sendiri 
if (isset($_SESSION['username'])){ //fungsi isset digunakan untuk mengecek apakah sebuah variable sudah didefinisikan atau belum 
    header ("Location: 404.php");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Login Pengguna</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.ico" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container">
      <div class="header-container d-flex align-items-center justify-content-between">
        <div class="logo">
          <h1 class="text-light"><a href="index.html"><span>D' BATU RESTAURANT</span></a></h1> 
          <!-- Uncomment below if you prefer to use an image logo -->
          <!-- <a href="index.html"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
        </div>

      </div><!-- End Header Container -->
    </div>
  </header><!-- End Header -->


  <main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section class="breadcrumbs">
      <div class="container">
        <section class="inner-page">
      <div class="container">
         <div class="page-header align-items-start min-vh-100">
      <span class="mask bg-gradient-dark opacity-6"></span>
      <div class="container my-auto">
        <div class="row">
          <div class="col-lg-5 col-md-8 col-12 mx-auto">
            <div class="card z-index-0 fadeIn3 fadeInBottom">
              <div class="card-header p-1 position-relative mt-n1 mx-4 z-index-2">
                <div class="border-radius-lg py-3 pe-1">
    
    <div class="login-box-body">
      <h4><CENTER><strong> SISTEM APLIKASI KASIR RESTORAN</strong> </CENTER></h4>
      <h5><CENTER> D' Batu Restaurant</CENTER></h5>

      <CENTER><p class="login-box-msg">Login Website</p></CENTER>
      <div class="row mt-3">
              </div>
              </div>
              </div>
              <div class="card-body">                
                <form action="inc/login_proses.php" method="post">
                  
                      <label class="form-label">Username</label>
                      <div class="input-group input-group-outline mb-3">
                      <input type="text" class="form-control" name="username">
                      </div>                
                    <label class="form-label">Password</label>
                    <div class="input-group input-group-outline mb-3">
                    <input type="password" name="password" class="form-control">
                    </div>
                  <div class="text-center">
                    <button type="submit" class="btn bg-success w-50 my-4 mb-2 text-light">LOGIN</button>
                    <div>
                    </div>
                    </div>
                    <div class="social-auth-links text-center mt-2 mb-3">
                    <a href="index.php" class="btn btn-block btn-primary">
                    <i class="fa fa-sign-in mr-2"></i> Kembali Ke Beranda
                    </a>
                    <!-- <a href="admin.php" class="btn btn-block btn-danger">
                    <i class="fa fa-lock mr-2"></i> Login Admin
                    </a> -->
                    </div>

                  
                  
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      </div>
    </section>
 </div>
    </section><!-- End Breadcrumbs -->
  </main><!-- End #main -->

      <!-- COPYRIGHT-->
            <section class="p-t-60 p-b-20">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="copyright">
                                <CENTER><b>Copyright © 2022 <a href="#">Aplikasi Kasir Restoran</a> . All Rights Reserved . Template By <a href='https://www.youtube.com/channel/UCosBwQ5EVVw86D7YCuEg03A' title='' target='_blank'>Firaz Rajief</a>.</b></CENTER>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
      <!-- END COPYRIGHT-->

 

  

  <!-- Vendor JS Files -->
  <script src="assets/vendor/purecounter/purecounter.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>