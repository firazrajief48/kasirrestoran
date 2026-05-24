<?php
session_start();
if (!isset($_SESSION['username'])){
    header ("location:../index.php");
}else{
    $username=$_SESSION['username'];
}
  
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Kasir</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../assets/img/favicon.png" rel="icon">
  <link href="../assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body>
  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container">
      <div class="header-container d-flex align-items-center justify-content-between">
        <div class="logo">
          <h1 class="text-light"><a href="index.html"><span>Rocket Chicken Resto</span></a></h1>
          <!-- Uncomment below if you prefer to use an image logo -->
          <!-- <a href="index.html"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
        </div>

            <!--Cek Data Untuk Menampilkan Username-->
                                <?php
                                require("../inc/config.php");
                                $sql=mysqli_query($conn, "SELECT * FROM penjualan INNER JOIN user ON penjualan.id_user=user.id_user WHERE username='$username'");
                                $data=mysqli_fetch_array($sql);
                                                            ?>
            <!--END-->

    <nav id="navbar" class="navbar">
          <ul>
          <li><a class="nav-link scrollto active" href="index.php">Home</a></li>
          <li class="dropdown"><a href="#"><span>Pesan</span> <i class="bi bi-chevron-down"></i></a>
              <ul>
                <li><a href="menu_makanan.php">Makanan</a></li>
                <li><a href="menu_paket.php">Paket</a></li>                  
              </ul>
            </li>                                                
        <li> <a href="template.php?aksi=awal&username=<?php echo $data['username']; ?>">Pesanan Anda</a></li>
          <li><a class="nav-link scrollto active" href="../logout.php">Logout</a></li>
          </ul>
          <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->
         
      </div><!-- End Header Container -->
    </div>
  </header><!-- End Header -->

 <main id="main">
    <!-- ======= Breadcrumbs ======= -->
    <section class="breadcrumbs">
    <div class="container">
    <section class="inner-page">

   <?php
                                require("../inc/config.php");
                                $sql=mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
                                while ($data=mysqli_fetch_array($sql)){

                                ?>
                <div class="container-fluid">
                            <h4> Hai  <?php echo $data['nama_lengkap']; ?> <i class="bi bi-emoji-smile"></i>
                            <br><br> Selamat Datang Di Website Rocket Chicken Resto Silahkan Pesan Menu Sesuai Keinginan Anda 
                                <span></span>
                            </h4>
                            <hr class="line-seprate">
                            </div>       
    <!-- End Navbar -->  
        <!-- ======= Team Section ======= -->
    <section id="team" class="team">
      <div class="container">
        <div class="row">
          <div class="col-lg-4">
            <div class="section-title" data-aos="fade-right">
              <h2>Dashboard Customer</h2>             
            </div>
          </div>
          <div class="col-lg-8">
            <div class="row">
              <div class="col-lg-6">
                <div class="member" data-aos="zoom-in" data-aos-delay="100">
                  <div class="pic"><img src="assets/img/team/team-1.jpg" class="img-fluid" alt=""></div>
                  <div class="member-info">
                    <h4><?php echo $data['nama_lengkap']; ?></h4>
                    <span>Customer</span>
                    <p>Memesan Makanan Secara Delivery</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Team Section --> 
      <?php } ?>
   </div>
  </section>








       <!-- Vendor JS Files -->
  <script src="../assets/vendor/purecounter/purecounter.js"></script>
  <script src="../assets/vendor/aos/aos.js"></script>
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="../assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="../assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="../assets/js/main.js"></script>

</body>

</html>