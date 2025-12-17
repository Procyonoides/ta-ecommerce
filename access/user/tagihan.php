<?php 
include './access.php'; 
include '../../config/koneksi.php';
include './aksi_tambahCart.php';
include '../../config/paging.php';
include '../../config/fungsi.php';
error_reporting(0);
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Bills | Gaafisto</title>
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
                            <li class="active">Bills</li>
                        </ol>
                    </div>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-sm-3">
                            <?php require './left-sidebar.php'; ?>
                        </div>
                    
                        <div class="col-sm-9 padding-right">
                            <!-- Features Items -->
                            <?php
                            $BatasAwal = 10;
                            $userid = $_SESSION['ids'];
                            $sql_check = mysql_query("SELECT id_order FROM torder WHERE id_user=".$userid."") or die(mysql_error()); // Memanggil Tabel Order Sesuai ID Member
                            $check = mysql_num_rows($sql_check);
                                if($check<=0){ // Jika Data Kosong Maka Muncul Peringatan
                                    echo "<script>alert('Anda Belum Melakukan Pembelian!');window.location=('index.php');</script>";
                                }
                            ?>
                            <div class="features-items">
                                <table class="table-bill" align="center" cellpadding="0" cellspacing="1">
                                    <tbody>
                                        <tr class="tabel">
                                            <th scope="col">No.Tagihan</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Tgl.Tagihan</th>
                                            <th scope="col">Total</th>
                                            <th scope="col">Pilihan</th>
                                        </tr>
                                        <?php
                                        $sql = mysql_query("SELECT * FROM tagihan WHERE id_user=".$userid." ORDER BY tgl_tagihan ASC limit $MulaiAwal,$BatasAwal");
                                        while($row = mysql_fetch_assoc($sql)){
                                            $id_tagihan     = $row['id_tagihan'];
                                            $total_tag      = formatRupiah($row['total_tagihan']);
                                            $tgl_tagihan    = TanggalIndo($row['tgl_tagihan']);

                                            if($row['status_tagihan']=='Lunas'){
                                                $status = "<font color='green'><strong>Lunas</strong></font>";
                                                $link = "<a href='tagihan-detail.php?id=".$id_tagihan."'>Lihat Tagihan</a><br>";
                                            }
                                            elseif($row['foto_faktur']!=''){
                                                $status = "<font color='#E67817'><strong>Proses...</strong></font>";
                                                $link = "<a href='tagihan-detail.php?id=".$id_tagihan."'>Lihat Tagihan</a><br>";

                                            }else{
                                                $status = "<font color='red'><strong>Belum Lunas</strong></font>";
                                                $link = "<a href='tagihan-detail.php?id=".$id_tagihan."'>Lihat Tagihan</a><br>
                                                        <a href='konfirmasi.php?id=".$id_tagihan."'>Konfirmasi</a>";
                                            }
                                        ?>

                                        <tr align="center">
                                            <td><?php echo $id_tagihan ?></td>
                                            <td><font><?php echo $status ?></font></td>
                                            <td><?php echo $tgl_tagihan ?></td>
                                            <td><?php echo $total_tag ?></td>
                                            <td>
                                                <?php echo $link ?>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                                <hr>
                                <?php
                                $cekQuery = mysql_query("SELECT id_tagihan FROM tagihan WHERE id_user=".$userid."");	
                                $jumlahData = mysql_num_rows($cekQuery);
                                if ($jumlahData > $BatasAwal) {
                                    echo '<br/><center><div style="font-size:10pt;">Halaman : ';
                                    $a = explode(".", $jumlahData / $BatasAwal);
                                    $b = $a[0];
                                    $c = $b + 1;
                                    for ($i = 1; $i <= $c; $i++) {
                                        echo '<a style="text-decoration:none;';
                                        if ($_GET['p'] == $i) {
                                            echo 'color:red';
                                        }
                                        echo '" href="index.php?module=konfirmasi&p='.$i.'">'.$i.'</a>, ';
                                    }
                                    echo '</div></center>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /Page Content -->
        </div>
    </form>
        
        <?php require './footer.php'; ?>
    </body>
    <script type="text/javascript">
        /* Kosong */
    </script>
</html>
