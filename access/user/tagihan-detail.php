<?php 
include './access.php'; 
include '../../config/koneksi.php';
include './aksi_tambahCart.php';
include '../../config/fungsi.php';
error_reporting(0);
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Bills Detail | Gaafisto</title>
        <?php require './head.php'; ?>
    </head>
    <body>
        <?php require './header.php'; ?>
        <form class="form-item">
            <!-- Content -->
            <div id="content">
                <!-- Page Content -->        
                <div class="container">
                    <div class="breadcrumb-2">
                        <ol class="breadcrumb">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="tagihan.php">Bills</a></li>
                            <li class="active">Bills Detail</li>
                        </ol>
                    </div>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-sm-3">
                            <?php require './left-sidebar.php'; ?>
                        </div>
                        
                        <?php
                            $userid = $_SESSION['ids'];
                            $id = $_GET[id];
                            $sql_ctag = mysql_query("SELECT * FROM tagihan WHERE id_tagihan='$id' AND id_user='$userid'") or die(mysql_error()); // Memanggil Data Sesuai ID Member dan ID Tagihan
                            $r_ctag = mysql_num_rows($sql_ctag);
                            if($r_ctag<1){ // Jika Kosong Maka Harus Gagal
                                echo "<script>alert('Gagal!');window.location=('tagihan.php');</script>";
                            }

                            $row_tag = mysql_fetch_assoc($sql_ctag);
                            if($row_tag['status_tagihan']=='Lunas'){ // Jika Status Tagihan Lunas Maka Eksekusi Perintah
                                $status = "<font color='green' size='5'>Lunas</font>";
                            }elseif($row_tag['foto_faktur']!=''){
                                $status = "<font color='#FE980F;'>Proses...</font>";
                            }else{
                                $status = "<font size='5' color='red'>Belum Lunas</font>";
                                $button = "<input type=\"button\" class=\"btn btn-default check-out\" name=\"button\" value=\"Konfirmasi &raquo;\" onclick=\"window.location='konfirmasi.php'\">";
                            }
                            $tgl_tagihan = TanggalIndo($row_tag['tgl_tagihan']);
                        ?>
                        <div class="features-items">
                            <table class="table-bill" align="center" cellpadding="0" cellspacing="1">
                                <tr>
                                    <td valign="top" scope="col">
                                        <h3 class="status-bill">&nbsp;Status : <?php echo $status ?></h3>
                                        <hr>
                                        <table class="table-bill-2" cellpadding="0" cellspacing="1">
                                            <tr align="left">
                                                <td class="detail-bill" height="30" colspan="5" scope="col">
                                                    &nbsp;Tagihan No : <?php echo $id ?><br>
                                                    &nbsp;user : <?php echo $userid ?><br>
                                                    &nbsp;Tgl. Tagihan : <?php echo $tgl_tagihan ?>
                                                <br><br></td>
                                            </tr>
                                            <tr bgcolor="#575757" style="color:#FFFFFF">
                                                <th>Item ID</th>
                                                <th>Brand</th>
                                                <th>Harga</th>
                                                <th>Jumlah</th>
                                                <th>Total</th>
                                            </tr>
                                            <?php
                                            $sql_dorder = mysql_query("SELECT * FROM torder INNER JOIN items ON torder.id_item=items.id WHERE id_tagihan='$id'");
                                            $sql_dtag = mysql_query("SELECT * FROM tagihan WHERE id_tagihan='$id'");
                                            $r = mysql_fetch_assoc($sql_dtag);
                                            
                                            $total_tagihan = $r['total_tagihan'];
                                                
                                            while($row_dtag = mysql_fetch_assoc($sql_dorder)){
                                                $item_id        = $row_dtag['item_id'];
                                                $nama_item      = $row_dtag['nm_item'];
                                                $merk           = $row_dtag['brand'];
                                                $harga_produk   = $row_dtag['harga'];
                                                $jumlah         = $row_dtag['jumlah'];
                                                $total          = $harga_produk*$jumlah;
                                                $grand_total    = $grand_total+$total;
                                            ?>

                                            <tr bgcolor='#F6F4F5' align='center'>
                                                <td height=30><?php echo $item_id ?></td>
                                                <td><?php echo $merk ?></td>
                                                <td><?php echo formatRupiah($harga_produk) ?></td>
                                                <td><?php echo $jumlah ?></td>
                                                <td><?php echo formatRupiah($grand_total) ?></td>

                                            <?php    }
                                            $ongkir = $total_tagihan-$grand_total;
                                            ?>

                                            </tr>
                                            <tr class="total-bill">
                                                <th height="30" colspan="4" class="th1">Biaya Pengiriman :&nbsp; </th>
                                                <th style="background-color: #FDB45E;"><?php echo formatRupiah($ongkir) ?></th>

                                            </tr>
                                            <tr class="total-bill">
                                                <th height="30" colspan="4" class="th2">Total :&nbsp;  </th>
                                                <th style="background-color: #FE980F;"><?php echo formatRupiah($total_tagihan) ?></th>
                                            </tr>
                                            </table>
                                            <div class="text-right">
                                                <input type="button" class="btn btn-default check-out" name="button" value="&laquo; Daftar Tagihan" onclick="window.location='tagihan.php'">
                                                <?php echo $button ?>
                                            </div>
                                        </table><br>
                                    </td>
                                </tr>                                
                            </table>
                            <hr>
                        </div>                        
                    </div>
                </div>
            </div><!-- /Page Content -->
        </form>
        
        <?php require './footer.php'; ?>
    </body>
    <script type="text/javascript">
        /* Kosong */
    </script>
</html>
