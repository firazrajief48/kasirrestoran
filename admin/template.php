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

  <title>Administrator | Edit Menu</title>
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


 <!-- ======= Breadcrumbs ======= -->
  <section class="breadcrumbs">
         
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">

  <!-- ======= Form Section ======= -->
    <section id="contact" class="contact">
      <div class="container">
        <div class="row">
          <div class="col-lg-5" data-aos="fade-right">
            <div class="section-title">
              <h2>Edit Menu</h2>
            </div>
          </div>
<?php
include '../inc/config.php';
$id=$_GET['id'];

$sql = mysqli_query($conn,"SELECT * FROM makanan WHERE id_makanan='$id'");
while ($d = mysqli_fetch_array($sql)) {
  # code...

?>
                      <!-- Form Action -->
  <div class="container">
    <div class="card p-5 mb-5">
      <form method="POST" action="../controller/proses_menu.php" enctype="multipart/form-data">
         <div class="form-group">
          <label>ID Makanan</label>
          <input type="text" class="form-control" id="menu1" name="id_makanan" value="<?php echo $id;?>">
        </div><br>
        <div class="form-group">
          <label>Nama Menu</label>
          <input type="text" class="form-control" id="menu1" name="nama_makanan" value="<?php echo $d['nama_makanan'];?>">
        </div><br>
        <div class="form-group">
          <label for="#">Jenis Menu</label>
          <div class="form-check">
            <label class="form-check-label">
              <input type="radio" class="form-check-input" value="Makanan" name="jenis_makanan" checked> Makanan 
            </label>
          </div>
          <div class="form-check">
            <label class="form-check-label">
              <input type="radio" class="form-check-input" value="Minuman" name="jenis_makanan" checked> Minuman 
            </label>
          </div>
         </div>  <br>     
        <div class="form-group">
          <label for="harga">Harga Menu</label>
          <input type="text" class="form-control" id="harga" name="harga" value="<?php echo $d['harga'];?>">
        </div><br>
         <div class="form-group">
          <label for="stok">Stok Menu</label>
          <input type="text" class="form-control" id="stock" name="jumlah_stock" value="<?php echo $d['jumlah_stock'];?>">
        </div><br>
         <div class="form-group">
          <label for="keterangan">Keterangan Menu</label>
          <input type="text" class="form-control" id="keterangan" name="keterangan" value="<?php echo $d['keterangan'];?>">
        </div><br>
        <div class="form-group">
          <label for="gambar">Pilih Gambar Menu Yang Akan Di Tambahkan</label>
          <input type="file" class="form-control-file border" id="gambar" name="gambar">
        </div>
            <?php } ?> 
        <br>
        <button type="submit" class="btn btn-primary" name="update">Edit Menu</button>
        <button type="reset" class="btn btn-danger" name="reset">Hapus Menu</button>
      </form>

     

  </div>
  </div>
  <!-- Akhir Form Registrasi -->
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