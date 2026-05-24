
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Kasir | Catatan Transaksi</title>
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

  <!--link tabel bootstrap-->
<link rel="stylesheet" type="text/css" media="screen" href="../../assets/datatables/datatables.min.css">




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
          <li><a class="nav-link scrollto active" href="./index.php">Beranda</a></li>
          <li><a class="nav-link scrollto active" href="transaksi_makanan/menu_makanan.php">Transaksi</a></li>
          <li><a class="nav-link scrollto active" href="../template.php?aksi=awal&username=<?php echo $data['username']; ?>">Catatan Transaksi</a></li>           
          <li><a class="nav-link scrollto active" href="../logout.php">Log Out</a></li>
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
                            <h4>Halaman Catatan Transaksi <?php echo $data['nama_lengkap']; ?></h4>
                            <hr class="line-seprate">
                          </div>

       <form action="" method="get">
        <div class="form-group">
          <input type="hidden" name="aksi" value="awal">
          <input type="text" name="cari" placeholder="Cari Transaksi..." class="form-control"  />
          <br><button class="btn btn-success" type="submit">Cari</button>
        </div>
        
      </form>
      <br>

    <!-- ======= Content Catatan Transaksi ======= -->

                                <table class="table table-borderless table-striped table-earning table-light">
                                        <thead>
                                            <tr class=" text-center">
                                              <th class="text-right">No</th>
                                              <th class="text-right">ID Transaksi</th>
                                              <th class="text-right">Tanggal Transaksi</th>
                                              <th class="text-right">Total Harga</th>
                                              <th class="text-right">Kasir</th>
                                            </tr>
                                        </thead>
                                      <tbody id="mytable">
                                        
                               <!-- Query Cek Data-->
          <?php
          require("../inc/config.php");
          $no=1;
          $sql;
          if(isset($_GET['cari']) AND $_GET['cari'] != ''){
            $keyword = $_GET['cari'];
            $sql=mysqli_query($conn, "SELECT * FROM penjualan INNER JOIN user ON penjualan.id_user=user.id_user WHERE id_penjualan='$keyword'");
          }else{
            $sql=mysqli_query($conn, "SELECT * FROM penjualan INNER JOIN user ON penjualan.id_user=user.id_user WHERE username='$username' ORDER BY id_penjualan DESC");
          }
          while ($data=mysqli_fetch_array($sql)){                                 
          ?>
                                            <tr class="text-center" >
                                              <td><?php echo $no++ ?></td>
                                              <td><?php echo $data['id_penjualan']; ?></td>
                                              <td><?php echo $data['tgl_penjualan']; ?></td>
                                              <td><?php echo $data['total_penjualan']; ?></td>
                                              <td><?php echo $data['nama_lengkap']; ?></td>
                                              <td>
              <a href="transaksi_makanan/cetak_struk.php?id=<?php echo $data['id_penjualan'] ?>" class="btn btn-danger btn-sm">Cetak</a>
              <a href="../controller/proses_transaksi.php?aksi=delete&id=<?php echo $data['id_penjualan'];?>" class="btn btn-sm btn-danger">Hapus</a>
            </td>
                                            </tr>

            <?php } ?>
                                        </tbody>
                                    </table>
   </div>
  </section>



 <?php } ?>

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

 <script src="../../assets/datatables/datatables.min.js"></script>

  <script>
            
        
            // A $( document ).ready() block.
            $( document ).ready(function() {
                $('#data-table').DataTable();
            });

        </script>

</body>

</html>