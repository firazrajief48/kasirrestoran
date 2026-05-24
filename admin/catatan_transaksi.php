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

  <title>Administrator | Catatan Transaksi</title>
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
   <!--link tabel bootstrap-->
  <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

 <link rel="stylesheet" media="screen" href="../assets/datatables/datatables.min.css">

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
           <li class="dropdown"><a href="#"><span>Menu</span> <i class="bi bi-chevron-down"></i></a>
              <ul>
                <li><a href="makanan/daftar_menu.php">Daftar Menu</a></li>
                <li><a href="makanan/tambah_menu.php">Tambah Daftar Menu</a></li>                  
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

 <main id="main">
    <!-- ======= Breadcrumbs ======= -->
    <section class="breadcrumbs">
    <div class="container">
    <section class="inner-page">
                                
       <form action="" method="get">
        <div class="form-group">
          <input type="hidden" name="aksi" value="awal">
          <input type="text" name="cari" placeholder="Masukkan Nama atau Tanggal transaksi" class="form-control"  />
        </div>
        <div class="form-group">
          <br>
          <select class="form-control" onchange="searchBy()" name="berdasarkan">
            <option value="cari_berdasarkan">Cari Berdasarkan</option>
            <option value="nama_lengkap">Nama</option>
            <option value="tgl_penjualan">Tanggal</option>
          </select>
        </div>
        <br>
          <button class="btn btn-success" type="submit">Cari</button>
        
      </form>
          
      <div class="container">
        <div >
          <div >
                            <table id="data-table" class="table table-striped table-borderless">
                                        <thead>
                                            <tr>
                                              <th>No</th>
                                              <th>Id Transaksi</th>
                                              <th>Nama Pegawai</th>
                                              <th>Tgl Transaksi</th>
                                              <th>Total</th>
                                            </tr>
                                        </thead>
                                    <tbody>
                                <?php
                                 require("../inc/config.php");
                                $no=1;
                               $sql;
                                 if(isset($_GET['cari']) AND $_GET['cari'] != ''){
                                 $keyword = $_GET['cari'];
                                 $berdasarkan = $_GET['berdasarkan'];
                                 $sql=mysqli_query($conn, "SELECT * FROM penjualan INNER JOIN user ON penjualan.id_user=user.id_user WHERE $berdasarkan LIKE '%$keyword%' ");

                                }else{
                                $sql=mysqli_query($conn, "SELECT * FROM detail_penjualan JOIN makanan ON detail_penjualan.id_makanan=makanan.id_makanan JOIN penjualan ON detail_penjualan.id_penjualan=penjualan.id_penjualan JOIN user ON detail_penjualan.id_user=user.id_user ORDER BY id_detail ASC
                                ");}
                                $total = 0;
                                while ($data=mysqli_fetch_array($sql)){   
                                $total += $data['total_penjualan'];                          
                                ?>

                                             <tr>
                                              <td><?php echo $no++ ?></td>
                                              <td><?php echo $data['id_penjualan']; ?></td>
                                              <td><?php echo $data['nama_lengkap']; ?></td>
                                              <td><?php echo $data['tgl_penjualan']; ?></td>
                                              <td><?php echo $data['total_penjualan']; ?></td>
                                            </tr>

                                <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                 <div >
                            
                                <?php
                                 require("../inc/config.php");
                                $no=1;
                                $sql;
                                 if(isset($_GET['cari']) AND $_GET['cari'] != ''){
                                 $keyword = $_GET['cari'];
                                 $berdasarkan = $_GET['berdasarkan'];
                                 $sql=mysqli_query($conn, "SELECT * FROM penjualan INNER JOIN user ON penjualan.tgl_penjualan=penjualan.id_penjualan WHERE $berdasarkan LIKE '%$keyword%' ");

                                }else{
                                $sql=mysqli_query($conn, "SELECT * FROM detail_penjualan JOIN makanan ON detail_penjualan.id_makanan=makanan.id_makanan JOIN penjualan ON detail_penjualan.id_penjualan=penjualan.id_penjualan JOIN user ON detail_penjualan.id_user=user.id_user ORDER BY id_detail ASC
                                ");}
                                while ($data=mysqli_fetch_array($sql)){                                 
                                ?>
                                           
                                <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <br>
                               <h4>Total Penjualan : <?php  echo $total ?></h4>
                               <?php 
                               if (isset($_GET['cari']) && isset($_GET['berdasarkan'])) {
                                ?>
                                  <a href="cetak/cetak_transaksi.php?cari=<?=$keyword?>&berdasarkan=<?=$berdasarkan?>" class="btn btn-danger">Cetak</a>

                                <?php }else{ ?>
                                  <a href="cetak/cetak_transaksi.php" class="btn btn-danger">Cetak</a>
                                <?php } ?>

                               
        <!-- <form method="post" action="cetak/cetak_transaksi.php">
      <button id="payment-button" type="submit" class="btn btn-danger btn-xl" style="" name="cetak">
        <i class="fa fa-print fa-lg"></i>&nbsp;
          <span id="payment-button-amount">Cetak</span>
          <span id="payment-button-sending" style="display: none;">Sending....</span>
        </button>
      </form>  -->

                                </div>
        </div>
      </div>
    </section><!-- End Team Section --> 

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

   <script src="../assets/datatables/datatables.min.js"></script>

  <script>
            
        
            // A $( document ).ready() block.
            $( document ).ready(function() {
                $('#data-table').DataTable();
            });

        </script>

</body>

</html>