<!DOCTYPE html>
<html lang="en">

<head>
 <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Administrator | Tambah Pengguna</title>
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
  
         
                                       <!--form action-->               
             <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">

  <!-- ======= Form Section ======= -->
    <section id="contact" class="contact">
      <div class="container">
        <div class="row">
          <div class="col-lg-5" data-aos="fade-right">
            <div class="section-title">
              <h2>Tambah Pengguna</h2>
            </div>
          </div>

    <form action="../controller/simpan_user.php" method="POST" role="form">
              <div class="row">
                <div class="col-md-6 form-group">
                  <input type="text" name="username" class="form-control" id="name" placeholder="Masukkan Username Pengguna" required>
                </div>
                <div class="col-md-6 form-group mt-3 mt-md-0">
                  <input type="Password" class="form-control" name="password" id="pass" placeholder="Masukkan Password Pengguna" required>
                </div>
              </div>
              <br>
              <div class="row">
                <div class="col-md-6 form-group">
                  <input type="text" name="nama_lengkap" class="form-control" id="name" placeholder="Masukkan Nama Lengkap Pengguna" required>
                </div>
                <div class="col-md-6 form-group mt-3 mt-md-0">
            <select id="sts" class="form-control" name="level">
            <option selected>Jabatan Pengguna</option>
            <option value="Kasir Restoran">Kasir</option>
            <option value="Admin Restoran">Admin</option>
            <option value="Manager Restoran">Manager</option>
            </select>
                </div>
              </div>
              <br>
                <div class="col-md-5.5">
                      <select name="id_kasir" id="select" class="form-control">
                      <option  value="pilihan">~Pilih Nama~ *(Khusus Untuk Kasir Yang Sudah Terdaftar)</option>
                      <?php
                      require("../inc/config.php");
                      $sql=mysqli_query($conn, "SELECT * FROM kasir ORDER BY id_kasir ASC");
                      while($data=mysqli_fetch_array($sql)){
                      ?>
                      <option value="<?php echo $data['id_kasir']; ?>"><?php echo $data['id_kasir']. 
                      ' . ' .$data['nama_kasir']; ?></option>
                      <?php } ?>
                      </select>
                      </div>

                      <br>
              <div class="text-center">
                <div class="text-center">
                    <h2><b><button type="register" class="btn btn-success btn-sm w-40 mt-4 mb-0">TAMBAHKAN PENGGUNA</button><b/><h2/>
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