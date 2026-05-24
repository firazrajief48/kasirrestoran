<?php
include '../../inc/config.php';
// Memanggil koneksi ke database
include 'fpdf181/fpdf.php';
// Memanggil Tool konversi ke PDF

$text = 'LAPORAN TRANSAKSI PENJUALAN BULANAN';

if( isset($_GET['cari'])){
 	$text = 'LAPORAN TRANSAKSI PENJUALAN HARIAN';
}
// Menyiapkan Format PDF dan di masukkan ke dalam variabel $pdf 
$pdf = new FPDF();
// P = Potrait L = Landscape AddPage = Meyiapkan halaman baru A4 = ukuran kertas
$pdf->AddPage('P', 'A4');
// Setting tanggal sekarang
$tgl = date('d F Y');

// Untuk set FontFace ke Arial B = Bold 12 = Size
$pdf->setFont('Arial', 'B', 12);
$pdf->Cell(200, 6, $text , 0, 1, 'C');

$pdf->setFont('Arial', 'B', 10);
$pdf->Cell(200, 6, ' D BATU RESTAURANT ', 0, 1, 'C');
//  Menampilkan lebar batas antara garis layar kiri dan kanan

$pdf->setFont('Arial', 'B', 10);
$pdf->Cell(200, 6, 'Jl. Raya Margomulyo No.87 Balen Bojonegoro 16282', 0, 1, 'C');
//  Ketebalan Garis

$pdf->setFont('Arial', 'B', 8);




$pdf->Cell(10, 8, '', 0, 1);

$pdf->SetFont('Arial', 'B', 8);
$pdf->SetFillColor(192, 192, 192);

$pdf->Cell(50, 8, 'Nama Kasir', 1, 0, 'C');
$pdf->Cell(50, 8, 'Tanggal Transaksi', 1, 0, 'C');
$pdf->Cell(50, 8, 'Total Pembayaran', 1, 0, 'C');
$pdf->Cell(50, 8, '', 0, 1);

if (isset($_GET['cari']) && isset($_GET['berdasarkan'])) {
	$berdasarkan = $_GET['berdasarkan'];
	$keyword = $_GET['cari'];
	// $q1 = mysqli_query($conn, "SELECT * FROM penjualan INNER JOIN user ON penjualan.id_user=user.id_user");
	$q1=mysqli_query($conn, "SELECT * FROM penjualan INNER JOIN user ON penjualan.id_user=user.id_user WHERE $berdasarkan LIKE '%$keyword%'");

}else{
$q1 = mysqli_query($conn, "SELECT * FROM penjualan INNER JOIN user ON penjualan.id_user=user.id_user");
}

$total = 0;
while ($r = mysqli_fetch_array($q1)) {
  
	$total += $r['total_penjualan'];
  
  $pdf->setFont('Arial', '', 7);
  $pdf->Cell(50, 8, $r['nama_lengkap'], 1, 0);
  $pdf->Cell(50, 8, $r['tgl_penjualan'], 1, 0);
  $pdf->Cell(50, 8, $r['total_penjualan'], 1, 0);


  $pdf->Cell(10, 8, '', 0, 1);
}
$pdf->Cell(10, 8, '', 0, 1);

$pdf->setFont('Arial', 'B', 10);
$pdf->Cell(200, 6, 'TOTAL PENJUALAN :  ' . $total, 0, 1, 'C');



$pdf->Output('cetak_transaksi_penjualan.pdf', 'I');
