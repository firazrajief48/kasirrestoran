<?php
 include('../../inc/config.php');
    session_start();
if(isset($_SESSION['pesanan'])){  
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Kasir | Transaksi Menu</title>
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
          <li><a class="nav-link scrollto active" href="transaksi_makanan.php">Transaksi</a></li>
          <li><a class="nav-link scrollto active" href="template.php?aksi=awal&username=<?php echo $data['username']; ?>">Catatan Transaksi</a></li>                                                 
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

<!--TRANSASKSI-->     
    <div class="container">
      <div class="judul-pesanan mt-5">
       
        <h3 class="text-center font-weight-bold">FORM TRANSAKSI</h3>
        <form method="post" action="../../controller/proses_transaksi.php">
        <thead>
          <tr>
            <th scope="col">ID Transaksi :</th>

             <?php 
            include('../../inc/config.php');
            session_name();

            $id_penjualan=$_SESSION['username'];

            $ambil=mysqli_query($conn,"SELECT id_penjualan FROM detail_penjualan ORDER BY id_penjualan DESC LIMIT 1");
            $tran=mysqli_fetch_assoc($ambil);   
            $id_penjualan = $tran['id_penjualan'] + 1;          
            ?>
            <td><input readonly type="text" size="3" name="id_penjualan" value="<?php echo $id_penjualan ?>"></td> 
          </tr>
        </thead>
      </form>
      </div>

      <!--FORM ACTION menuju ke folder controller -> file proses_transaksi.php -->

    <form method="post" action="../../controller/proses_transaksi.php">
      <table class="table" >
        <thead>
          <tr>
            <th scope="col">No</th>
            <th scope="col">ID Pengguna</th>
            <th scope="col">Nama Menu</th>
            <th scope="col">Harga Menu</th>
            <th scope="col">Stok Menu</th>
            <th scope="col">Jumlah Pesanan</th>
            <th scope="col">Sub Harga</th>
            <th scope="col">Batalkan Menu</th>
            
          </tr>
        </thead>
        <tbody>
            <?php $nomor=1; ?>
            <?php $totalbelanja = 0; ?>
            <?php $jumlah_pembelian = 0; ?>

              <!--$_SESSION["pesanan"] diambil dari session yang terdapat di file order.php-->

            <?php foreach ($_SESSION["pesanan"] as $id_makanan => $jumlah) : ?>

                              <!--Menampilkan Nama Makanan-->
            <?php 
              include('../../inc/config.php');
              $ambil = mysqli_query($conn, "SELECT * FROM makanan WHERE id_makanan='$id_makanan'");
              $pecah = $ambil -> fetch_assoc();
              $subharga = $pecah["harga"]*$jumlah;
            ?>
                              <!--Menampilkan Nama Kasir-->
            <?php 
            include('../../inc/config.php');
            session_name();
            $username=$_SESSION['username'];

            $ambil=mysqli_query($conn,"SELECT * FROM user WHERE username='$username'");
            $user=mysqli_fetch_assoc($ambil);             
            ?>


          <tr>
            <td><?php echo $nomor; ?></td>
            <td><input readonly type="text" size="2" name="id_user" value="<?php echo $user['id_user']; ?>"></td>
            
            <td><input readonly type="text" name="id_makanan" value="<?php echo $pecah['nama_makanan']; ?>"></td>
            <td>Rp. <?php echo number_format($pecah["harga"]); ?></td>
            <td><input readonly  type="text" name="jumlah_stock" value="<?php echo $pecah['jumlah_stock']; ?>"></td>
            <td><input readonly type="text" size="2" name="jumlah_beli" value="<?php echo $jumlah; ?>"></td>
            <td><?php echo $subharga; ?> </td>
            <td>

    <!--Menuju folder controller -> file hapus_pesanan.php untuk menghapus data pesanan makanan yang di tambahkan-->

            <a href="../../controller/hapus_pesanan.php?id_makanan=<?php echo $id_makanan ?>" class=" badge-danger">Hapus</a>
            </td>
          </tr>

          <!--MENGHITUNG TOTAL BELANJA-->
            <?php $nomor++; ?>
            <?php $totalbelanja+=$subharga; ?>

          <!--MENGHITUNG JUMLAH PEMBELIAN MAKANAN-->
            <?php $nomor++; ?>
            <?php $jumlah_pembelian+=$jumlah; ?>

            <?php endforeach ?>
        </tbody>

        <tfoot>
        <tr>
            <th colspan="4">Jumlah Pembelian</th>
            <th colspan="6"><?php echo $jumlah_pembelian; ?></th>
        </tr>
        </tr>  
            <th colspan="4">No Meja</th>
            <th colspan="6"><input type="text" name="meja" required></th>
        </tr>  
        <tr>
            <th colspan="4">Total Belanja</th>
            <th colspan="6"><input readonly type="text" name="total_penjualan" value="<?php echo $totalbelanja; ?>"></th>
        </tr>  
            <th colspan="4">Jumlah Uang </th>
            <th colspan="6"><input type="text" name="jumlah_uang" required></th>
          </tr>              
      </tfoot>
      </table>
      <br>      


        <CENTER><a href="menu_makanan.php" class="btn btn-primary btn-sm">Tambah Pesanan</a>
        <button class="btn btn-success btn-sm" name="simpan" type="submit">Simpan Transaksi</button>
      </form></CENTER>  
<!--END-->
<br>
<br>
<br>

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



  </section>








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
