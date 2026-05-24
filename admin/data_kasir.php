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

  <title>Administrator | Tambahkan Kasir</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../assets/img/favicon.ico" rel="icon">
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
          <h1 class="text-light"><a href="index.html"><span>D' BATU RESTAURANT</span></a></h1>
          <!-- Uncomment below if you prefer to use an image logo -->
          <!-- <a href="index.html"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
        </div>

         <nav id="navbar" class="navbar">
          <ul>
          <li><a class="nav-link scrollto active" href="index.php">Beranda</a></li>
          <li class="dropdown"><a href="#"><span>Pengguna</span> <i class="bi bi-chevron-down"></i></a>
              <ul>
                <li><a href="tambah_user.php">Tambah Pengguna</a></li>
                <li><a href="data_kasir.php">Tambah Data Kasir</a></li>                  
              </ul>
            </li>
           <li class="dropdown"><a href="#"><span>Makanan</span> <i class="bi bi-chevron-down"></i></a>
              <ul>
                <li><a href="makanan/daftar_menu.php">Menu Makanan</a></li>
                <li><a href="makanan/tambah_menu.php">Tambah Menu Makanan</a></li>                  
              </ul>
            </li>
           
             <li><a class="nav-link scrollto active" href="catatan_transaksi.php">Catatan Transaksi</a></li>
            <li><a class="nav-link scrollto active" href="aktivitas_pegawai.php">Log Aktivitas</a></li>
             <li><a class="nav-link scrollto active" href="../logout.php">Log Out</a></li>
          </ul>
          <i class="bi bi-list mobile-nav-toggle"></i>
        </nav><!-- .navbar -->

      </div><!-- End Header Container -->
    </div>
  </header><!-- End Header -->


    <!-- ======= Breadcrumbs ======= -->
    <section class="breadcrumbs">
    <div class="container">
  
         
                                       <!--form action-->               
             <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
<br><br>


   <div style="margin-top: 30px">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-header">Data Kasir</div>
                                    <div class="card-body">
                                        <div class="card-title">
                                            <h3 class="text-center title-2">Masukkan Data</h3>
                                        </div>
                                        <hr>
                                    <form action="../controller/proses_datakasir.php" method="post" novalidate="novalidate">
                                            <div class="form-group">
                                                <label for="cc-payment" class="control-label mb-1">Nama Kasir</label>
                                                <input id="cc-pament" name="nama_kasir" type="text" class="form-control cc-name valid" data-val="true" data-val-required="Tolong tulis Nama dengan lengkap"
                                                    autocomplete="cc-name" aria-required="true" aria-invalid="false" aria-describedby="cc-name-error">
                                                <span class="help-block field-validation-valid" data-valmsg-for="cc-name" data-valmsg-replace="true">
                                                </span>
                                            </div>
                                            <div class="form-group has-success">
                                                <label for="cc-name" class="control-label mb-1">Alamat</label>
                                                <input id="cc-name" name="alamat_kasir" type="text" class="form-control cc-name valid" data-val="true" 
                                                data-val-required=" isi Alamat dengan benar"
                                                data-val-cc-number=" isi Alamat dengan benar"
                                                    autocomplete="cc-name" aria-required="true" aria-invalid="false" aria-describedby="cc-name-error">
                                                <span class="help-block" data-valmsg-for="cc-number" data-valmsg-replace="true"></span>
                                            </div>                                          
                                            <div>
                                                <CENTER><button id="payment-button" type="submit" class="btn bg-success w-40 my-4 mb-2 text-light" name="simpan">
                                                    <span id="payment-button-amount">TAMBAHKAN DATA KASIR</span>
                                                    <span id="payment-button-sending" style="display:none;">Sending…</span>
                                                </button><CENTER/>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h2><CENTER><strong>DATA KASIR YANG TERDAFTAR</strong><CENTER/><h2/>
                                    </div>
                                    <div class="card-body card-block">
                                        <div class="card-title">
                                            <h3 class="text-center title-2"></h3>
                                            <hr>
                                        </div>
                                        <div class="form-group">
                                          <!--REPORT DATA KASIR-->
                <div style="height : 305px;">
                <div> 
                    <div>
                        <div>
                            <div>
                                <div class="table-responsive table--no-card m-b-30">
                                    <table class="table table-borderless table-striped table-earning">
                                        <thead>
                                            <tr>
                                                <th class="text-right">ID Kasir</th>
                                                <th class="text-right">Nama Lengkap</th>
                                                <th class="text-right">Alamat</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                <?php
                                require("../inc/config.php");
                                $sql=mysqli_query($conn, "SELECT * FROM kasir order by id_kasir
                                    ASC");
                                while ($data=mysqli_fetch_array($sql)){

                                ?>
                                            <tr>
                                                <td><?php echo $data['id_kasir']; ?></td>
                                                <td><?php echo $data['nama_kasir']; ?></td>
                                                <td><?php echo $data['alamat_kasir']; ?></td>
                                            </tr>
                                <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                                
      </div>
    </section>
 </div>
    </section><!-- End Breadcrumbs -->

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

  </main><!-- End #main -->

 

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>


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