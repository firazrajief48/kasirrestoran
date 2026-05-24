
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
          <li><a class="nav-link scrollto active" href="../index.php">Beranda</a></li>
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

<!--TRANSASKSI-->     
    <div class="container">

    <div class="container">
      <div class="judul-pesanan mt-5">
       
        <h3 class="text-center font-weight-bold">DETAIL PESANAN PELANGGAN</h3>
        
      </div>
      <table class="table table-bordered" id="example">
        <thead class="thead-light">
          <tr>
            <th scope="col">No.</th>
            <th scope="col">ID Pesanan</th>
            <th scope="col">Nama Pesanan</th>
            <th scope="col">Harga Menu</th>
            <th scope="col">Jumlah Menu</th>
            <th scope="col">Sub Harga</th>
          </tr>
        </thead>
        <tbody>
          <?php $nomor=1; ?>
          <?php $totalbelanja = 0; ?>
          <?php 
          
          require("../../inc/config.php");
              $ambil = $conn->query("SELECT * FROM detail_penjualan JOIN makanan ON detail_penjualan.id_makanan=makanan.id_makanan JOIN penjualan ON detail_penjualan.id_penjualan=penjualan.id_penjualan WHERE detail_penjualan.id_penjualan='$_GET[id]' ORDER BY id_detail ASC
                ");

          require("../../inc/config.php");
              $ambil = $conn->query("SELECT * FROM penjualan WHERE no_meja='$_GET[no_meja]'");
           ?>
           <?php while ($data=$ambil->fetch_assoc()) { ?>
           <?php $subharga1=$data['harga']*$data['jumlah_beli']; ?>
          <tr>
            <th scope="row"><?php echo $nomor; ?></th>
            <td><?php echo $data['id_detail']; ?></td>
            <td><?php echo $data['nama_makanan']; ?></td>
            <td>Rp. <?php echo number_format($data['harga']); ?></td>
            <td><?php echo $data['jumlah_beli']; ?></td>
            <td>
              Rp. <?php echo number_format($data['harga']*$data['jumlah_beli']); ?>
            </td>
          </tr>
          <?php $nomor++; ?>
          <?php $totalbelanja+=$subharga1; ?>
        
        </tbody>
         <tfoot>
          <tr>
            <th colspan="5">Total Bayar</th>
            <th>Rp. <?php echo number_format($totalbelanja) ?></th>
          </tr>
          <tr>
            <th colspan="5">Jumlah Uang</th>
            <th>Rp. <?php echo number_format($data['jumlah_uang']); ?></th>
          </tr>
          <tr>
            <th colspan="5">Kembalian</th>
            <th>Rp. <?php echo number_format($data['kembalian']); ?></th>
          </tr>
           <?php } ?>
        </tfoot>
      </table><br>
      
       <!--Cek Data Untuk Menampilkan Username-->
                                <?php
                                require("../../inc/config.php");
                                $sql=mysqli_query($conn, "SELECT * FROM detail_penjualan JOIN penjualan ON detail_penjualan.id_penjualan=penjualan.id_penjualan WHERE detail_penjualan.id_penjualan='$_GET[id]' ");
                                $data2=mysqli_fetch_array($sql);
                                                            ?>
            <!--END-->
        <a href="cetak_struk.php?id=<?php echo $_GET['id'] ?>" class="btn btn-danger btn-sm">Cetak</a>

    </div>
  <!-- Akhir Menu -->
 </section>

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
