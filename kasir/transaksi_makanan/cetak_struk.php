<?php
$judul = "Struk Pembayaran";
include "../../inc/config.php"; ?>
<html>

<head>
    <title><?= $judul; ?></title>
    <style>
        #tabel {
            font-size: 15px;
            border-collapse: collapse;
        }

        #tabel td {
            padding-left: 5px;
            border: 1px solid black;
        }
    </style>
</head>


    <body style='font-family:tahoma; font-size:8pt;'>

        <center>
            <?php
$no = 1;
$id = $_GET['id'];

$sql="SELECT * FROM detail_penjualan JOIN makanan ON detail_penjualan.id_makanan=makanan.id_makanan inner join user on detail_penjualan.id_user=user.id_user inner join penjualan on detail_penjualan.id_penjualan=penjualan.id_penjualan WHERE detail_penjualan.id_penjualan='$_GET[id]'";
$query = mysqli_query($conn, $sql);
$data=mysqli_fetch_array($query);
    $id_penjualan = $data['id_penjualan'];
    $tgl_penjualan = date_create($data['tgl_penjualan']);
    $nama_lengkap = $data['nama_lengkap'];
    $meja = $data['meja'];
?>
            <table style='width:350px; font-size:16pt; font-family:calibri; border-collapse: collapse;' border='0'>
                <td width='70%' align='CENTER' vertical-align='top'><span style='color:black;'>
                    <b>D' BATU RESTAURANT</b></br>Jl. Raya Margomulyo No.87 Balen Bojonegoro 16282</span></br><br>
                </td>
                <tr>
                    <td colspan='4'>
                        <span style='text-align:left; font-size:12pt'>No Transaksi : <?= $id_penjualan; ?></span>
                    </td>
                </tr>
                <tr>
                    <td colspan='4'>
                        <span style='text-align:left; font-size:12pt'>Tanggal Transaksi : <?= date_format($tgl_penjualan, "d-m-Y"); ?></span>
                    </td>
                </tr>
                <tr>
                    <td colspan='4'>
                        <span style='text-align:left; font-size:12pt'>Nama Kasir : <?= $nama_lengkap; ?></span>
                    </td>
                </tr>
                  <tr>
                    <td colspan='4'>
                        <span style='text-align:left; font-size:12pt'>Nomor Meja : <?= $meja; ?></span>
                    </td>
                </tr>
            </table>
            <style>
                hr {
                    display: block;
                    margin-top: 0.5em;
                    margin-bottom: 0.5em;
                    margin-left: auto;
                    margin-right: auto;
                    border-style: inset;
                    border-width: 1px;
                }
            </style>
            <table cellspacing='0' cellpadding='0' style='width:350px; font-size:12pt; font-family:calibri;  border-collapse: collapse;' border='0'>
                <tr>
                    <td colspan='5'>
                        <hr>
                    </td>
                </tr>
                <tr align='center'>

                    <th class="text-right">No.</th>
                    <th class="text-right">Nama Makanan</th>
                    <th class="text-right">Jumlah</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Total</th>

                <tr>
                    <td colspan='5'>
                        <hr>
                    </td>
                </tr>
                </tr>
                <?php
                $nomer = 1;
                $id = $_GET['id'];
                $sql1="SELECT * FROM detail_penjualan JOIN makanan ON detail_penjualan.id_makanan=makanan.id_makanan inner join user on detail_penjualan.id_user=user.id_user inner join penjualan on detail_penjualan.id_penjualan=penjualan.id_penjualan WHERE detail_penjualan.id_penjualan='$_GET[id]'";
                $query1 = mysqli_query($conn, $sql1);

                while ($data1 = mysqli_fetch_array($query1)) { ?>
                    <tbody>
                        <tr>
                            <td><?php echo $no++ ?></td>
                            <td><?php echo $data1['nama_makanan']; ?></td>
                            <td><?php echo $data1['jumlah_beli']; ?></td>
                            <td><?php echo $data1['harga']; ?></td>
                            <td><?php echo number_format($data1['harga']*$data1['jumlah_beli']); ?></td>
                            
                        </tr>
                        <tr>
                            <td colspan='5'>
                                <hr>
                            </td>
                        </tr>
                    </tbody>
                <?php } ?>
                <tr>
                    <td colspan='4'>
                        <div style='text-align:right; color:black'>Total Bayar : </div>
                    </td>
                    <td style='text-align:right; font-size:12pt; color:black'><?= number_format($data['total_penjualan']); ?></td>
                </tr>
                <tr>
                    <td colspan='4'>
                        <div style='text-align:right; color:black'>Jumlah Uang : </div>
                    </td>
                    <td style='text-align:right; font-size:12pt; color:black'><?= number_format($data['jumlah_uang']); ?></td>
                </tr>
                <tr>
                    <td colspan='4'>
                        <div style='text-align:right; color:black'>Kembali : </div>
                    </td>
                    <td style='text-align:right; font-size:12pt; color:black'><?= number_format($data['kembalian']); ?></td>
                </tr>

                 <table style='width:350; font-size:12pt;' cellspacing='50'>
                <tr></br>
                    <td align='center'>****** TERIMAKASIH ******</br></td>
                </tr>
            </table>

            </table>


             <input type="button" value="DAFTAR MENU" onclick='top.location="menu_makanan.php"' />
             <input type="button" value="BERANDA" onclick='top.location="../index.php"' />
           
           
        </center>
    </body>


</html>

<script>
    window.print();
</script>


