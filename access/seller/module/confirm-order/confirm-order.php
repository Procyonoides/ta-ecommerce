<?php
//fungsi pagination
$BatasAwal = 10;
if (!empty($_GET['p'])) {
    $hal = $_GET['p'] - 1;
    $MulaiAwal = $BatasAwal * $hal;
} else if (!empty($_GET['p']) and $_GET['p'] == 1) {
    $MulaiAwal = 0;
} else if (empty($_GET['p'])) {
    $MulaiAwal = 0;
}
?>
<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Confirm Order</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        View Order
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <table class="table-d-order-3 th-c" border="0" cellpadding="0" cellspacing="1">
                                    <tr class="tabel">
                                        <th height="43" bgcolor="#575757" scope="col">No. Order</th>
                                        <th bgcolor="#575757" scope="col">Nama</th>
                                        <th bgcolor="#575757" scope="col">Foto Faktur</th>
                                        <th bgcolor="#575757" scope="col">Total Tagihan</th>
                                        <th bgcolor="#575757" scope="col">Status</th>
                                        <th bgcolor="#575757" scope="col">Pilihan</th>
                                    </tr>
                                    
                                    <?php
                                    $sql_tampil = mysql_query("SELECT * FROM tagihan INNER JOIN users ON tagihan.id_user=users.id_user ORDER BY id_tagihan DESC LIMIT $MulaiAwal,$BatasAwal") or die(mysql_error());

                                    while($row_tampil = mysql_fetch_assoc($sql_tampil)){
                                        $id_tagihan     = $row_tampil['id_tagihan'];
                                        $nama_depan     = $row_tampil['first_name'];
                                        $nama_belakang  = $row_tampil['last_name'];
                                        $total_tagihan  = $row_tampil['total_tagihan'];
                                        $status_tagihan = $row_tampil['status_tagihan'];
                                        $foto_faktur    = $row_tampil['foto_faktur'];

                                        if($status_tagihan=='Lunas'){
                                            $status_tagihan = "<font color='green'><b>Lunas</b></font>";
                                            $nama_link = "Batal";
                                        }else{
                                            $status_tagihan = "<font color='red'><b>Belum Lunas</b></font>";
                                            $nama_link = "Konfirmasi";
                                        }

                                        if($row_tampil['foto_faktur']!=''){
                                        ?>
                                    
                                    <tr bgcolor=#F6F4F5>
                                        <td align=center><?php echo $id_tagihan ?></td>
                                        <td align=center><?php echo $nama_depan ?> <?php echo $nama_belakang ?></td>
                                        <td><center>
                                            <a id='single_1' href='<?php echo $row_tampil['foto_faktur']?>'>
                                                <img src="../../images/konfirmasi/<?php echo $foto_faktur ?>" width='100' height='100' title='Klik Untuk Memperbesar!'>
                                            </a>
                                        </center></td>
                                        <td><center><?php echo formatRupiah($total_tagihan) ?></center></td>
                                        <td><center><?php echo $status_tagihan ?></center></td>
                                        <td><center>
                                            <a href="index.php?page=d-order&id=<?php echo $id_tagihan ?>">Detail Order</a><br>
                                            <a href="index.php?page=fc-order&id=<?php echo $id_tagihan ?>"><?php echo $nama_link ?></a>
                                        </center></td>
                                    </tr>
                                    
                                    <?php
                                        }
                                    }
                                    ?>
                                </table>
                                
                                <?php
                                $cekQuery = mysql_query("SELECT * FROM tagihan");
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
                                        echo '"href="index.php?page=confirm-order&p='.$i.'">'.$i.'</a>, ';
                                    }
                                    echo '</div></center>';
                                }
                                ?>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>