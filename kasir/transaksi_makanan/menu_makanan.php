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

  <title>Kasir | Daftar Menu</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../../assets/img/favicon.ico" rel="icon">
  <link href="../../assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../../assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../../assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="../../assets/css/style.css" rel="stylesheet">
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
   <!--Cek Data Untuk Menampilkan Username-->
                                <?php
                                require("../../inc/config.php");
                                $sql=mysqli_query($conn, "SELECT * FROM penjualan INNER JOIN user ON penjualan.id_user=user.id_user WHERE username='$username'");
                                $data=mysqli_fetch_array($sql);
                                                            ?>
            <!--END-->

        <nav id="navbar" class="navbar">
          <ul>
          <li><a class="nav-link scrollto active" href="../index.php">Beranda</a></li>
          <li><a class="nav-link scrollto active" href="transaksi_makanan/menu_makanan.php">Transaksi</a></li>
          <li><a class="nav-link scrollto active" href="../template.php?aksi=awal&username=<?php echo $data['username']; ?>">Catatan Transaksi</a></li>           
          <li><a class="nav-link scrollto active" href="../../logout.php">Log Out</a></li>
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
    <div class="col-lg-4">
            <div class="section-title" data-aos="fade-right">
              <h2>Transaksi Daftar Menu</h2>
            </div>
          </div></section></div></section>
       
    <!-- End Navbar -->
    <!-- Menu -->
    <section>
      <div class="container">
    <div class="row mt-3">
      <!--Query Untuk menampilkan data makanan-->
          <?php 
          include('../../inc/config.php');
          $query = mysqli_query($conn, 'SELECT * FROM makanan');
          $result = mysqli_fetch_all($query, MYSQLI_ASSOC);
          ?>
          <?php foreach($result as $result) : ?>
          <div class="col-md-3 mt-4">
            <div class="card brder-dark">
              <img src="../../upload/<?php echo $result['gambar'] ?>" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title font-weight-bold text-center"><?php echo $result['nama_makanan'] ?></h5><br>
            <label class="card-text"><strong>Rp. </strong> <?php echo number_format($result['harga']); ?></label><br>
             <label class="card-text"><strong>Stok :</strong> <?php echo $result['jumlah_stock'] ?></label><br><br>

               <!--Saat di klik tambahkan akan menuju ke file order.php sesuai dengan id_makanan -->

                <a href="../../controller/order.php?id_makanan=<?php echo $result['id_makanan']; ?>" class="btn btn-success btn-sm btn-block ">Tambahkan Pesanan</a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
         </div> 
  </section>
  <!-- Akhir Menu -->    

         
  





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
  <script src="../../assets/vendor/purecounter/purecounter.js"></script>
  <script src="../../assets/vendor/aos/aos.js"></script>
  <script src="../../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../../assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../../assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="../../assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="../../assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="../../assets/js/main.js"></script>
</body>

</html>