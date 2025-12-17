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
                <h1 class="page-header">List Order</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        View List
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <table class="table-order" height="48" border="0" align="center" cellpadding="0" cellspacing="1">
                                    <tr class="">
                                        <th scope="col">No. Order</th>
                                        <th height="45" align="center" scope="col">Nama</th>
                                        <th scope="col">Tanggal Order</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Konfirmasi</th>
                                        <th scope="col">Pilihan</th>
                                    </tr>
                                    
                                    <?php
                                    $sql_get = mysql_query("SELECT * FROM tagihan INNER JOIN users ON tagihan.id_user=users.id_user ORDER BY id_tagihan DESC LIMIT $MulaiAwal,$BatasAwal") or die(mysql_error());
                                    while($row_get = mysql_fetch_assoc($sql_get)){
                                        $nama_depan     = $row_get['first_name'];
                                        $nama_belakang  = $row_get['last_name'];
                                        $tgl_tagihan    = $row_get['tgl_tagihan'];
                                        $id_tagihan     = $row_get['id_tagihan'];
                                        
                                        if($row_get['foto_faktur']!=''){
                                            $kirim = "<font color='green'><b>Sudah Kirim</b></font> <a href='index.php?page=confirm-order'>( Lihat ) </a>";
                                        }else{
                                            $kirim = "<font color='red'><b>Belum Kirim</b></font>";
                                        }

                                        if($row_get['status_tagihan']=='Lunas'){
                                            $status_tagihan = "<font color='green'>Lunas</font>";
                                            $nama_link = "Batal";
                                        }else{
                                            $status_tagihan="<font color='red'>Belum Lunas</font>";
                                            $nama_link = "Konfirmasi";
                                        }
                                    ?>
                                    <tr bgcolor=#F6F4F5>
                                        <td align='center'><?php echo $id_tagihan ?></td>
                                        <td align='center'><?php echo $nama_depan ?> <?php echo $nama_belakang ?></td>
                                        <td align='center'><?php echo TanggalIndo($tgl_tagihan) ?></td>
                                        <td align='center'><?php echo $status_tagihan; ?></td>
                                        <td align='center'><?php echo $kirim ?></td>
                                        <td>
                                            <center>
                                                <a href="index.php?page=d-order&id=<?php echo $id_tagihan ?>">Detail Order</a><br>
                                                <a href="index.php?page=c-order&id=<?php echo $id_tagihan ?>"><?php echo $nama_link ?></a>
                                            </center>
                                        </td>
                                    </tr>
                                    <?php } ?>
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
                                        echo '" href="index.php?page=list-order&p=' . $i . '">' . $i . '</a>, ';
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