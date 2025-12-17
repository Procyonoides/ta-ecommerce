<?php
include '../../../config/koneksi.php';
include '../../../config/tanggal.php';
include '../../../config/fungsi.php';

$id = $_GET[id];
$sql_ctag = mysql_query("SELECT * FROM tagihan WHERE id_tagihan='$id'") or die(mysql_error());
$row_ctag = mysql_fetch_assoc($sql_ctag);
$r_ctag = mysql_num_rows($sql_ctag);
if($r_ctag<1){
    echo "<script>alert('Order Tidak Tersedia!');window.location=('index.php?page=list-order');</script>";
}

$sql_member = mysql_query("SELECT * FROM tagihan INNER JOIN users ON tagihan.id_user=users.id_user WHERE id_tagihan='$id'");
$row_member = mysql_fetch_assoc($sql_member);{
    $nama_depan         = $row_member['first_name'];
    $nama_belakang      = $row_member['last_name'];
    $email              = $row_member['email'];
}
$sql_data = mysql_query("SELECT * FROM torder WHERE id_tagihan='$id'");
$row_data = mysql_fetch_assoc($sql_data);{
    $no_telp     = $row_data['telepon'];
    $alamat      = $row_data['alamat'];
    $provinsi    = $row_data['provinsi'];
    $kota        = $row_data['kota'];
    $kode_pos    = $row_data['kodepos'];
}
?>

<link rel="stylesheet" href="../../../css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="../../../css/administrator.css" type="text/css">
<link rel="stylesheet" href="../../../css/font-awesome.min.css" type="text/css">

<script src="../../../js/jquery-3.1.1.min.js" type="text/javascript"></script>
<script src="../../../js/bootstrap.min.js" type="text/javascript"></script>
<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Detail Order</h1>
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
                                <table class="table-d-order" height="433" cellpadding="10" align="center" cellspacing="0" border="0">
                                    <tr>
                                        <td height="238" scope="col">
                                            <table class="table-d-order-2" height="223" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <th height="44" colspan="3" scope="col"><font size="3">Data Pembeli</font></th>
                                                </tr>
                                                <tr align="left">
                                                    <td>Nama</td>
                                                    <td>:</td>
                                                    <td><?php echo $nama_depan ?> <?php echo $nama_belakang ?></td>
                                                </tr>
                                                <tr align="left">
                                                    <td>No.Telepon</td>
                                                    <td>:</td>
                                                    <td><?php echo $no_telp ?></td>
                                                </tr>
                                                <tr align="left">
                                                    <td>Email</td>
                                                    <td>:</td>
                                                    <td><?php echo $email ?></td>
                                                </tr>
                                                <tr align="left">
                                                    <td>Alamat</td>
                                                    <td>:</td>
                                                    <td><?php echo $alamat ?></td>
                                                </tr>
                                                <tr align="left">
                                                    <td>Kota</td>
                                                    <td>:</td>
                                                    <td><?php echo $kota ?></td>
                                                </tr>
                                                <tr align="left">
                                                    <td>Provinsi</td>
                                                    <td>:</td>
                                                    <td><?php echo $provinsi?></td>
                                                </tr>
                                                <tr align="left">
                                                    <td height="28">Kode Pos</td>
                                                    <td>:</td>
                                                    <td><?php echo $kode_pos ?></td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td height="189" valign="top">
                                            <table class="table-d-order-3" height="142" cellpadding="0" cellspacing="1">
                                                <tr>
                                                     <th bgcolor="#ddd" height="43" scope="col" colspan="5"><font size="3">Data Item</font></th>
                                                </tr>
                                                <tr class="tabel">
                                                    <th height="43" bgcolor="#ccc" scope="col">Produk</th>
                                                    <th bgcolor="#ccc" scope="col">Merk</th>
                                                    <th bgcolor="#ccc" scope="col">Harga</th>
                                                    <th bgcolor="#ccc" scope="col">Jumlah</th>
                                                    <th bgcolor="#ccc" scope="col">Total</th>
                                                </tr>
                                                <?php
                                                $total_tagihan = $row_ctag['total_tagihan'];
                                                $sql_dorder = mysql_query("SELECT * FROM torder INNER JOIN items ON torder.id_item=items.id WHERE id_tagihan='$id'");
                                                while($row_dtag = mysql_fetch_assoc($sql_dorder)){
                                                    $nama_item      = $row_dtag['nm_item'];
                                                    $brand          = $row_dtag['brand'];
                                                    $harga          = $row_dtag['harga'];
                                                    $jumlah         = $row_dtag['jumlah'];
                                                    $total          = $harga*$jumlah;
                                                    $grand_total    = $grand_total+$total;
                                                ?>
                                                
                                                <tr>
                                                    <td bgcolor=#F6F4F5 height=29><?php echo $nama_item ?></td>
                                                    <td bgcolor=#F6F4F5><?php echo $brand ?></td>
                                                    <td bgcolor=#F6F4F5><?php echo formatRupiah($harga) ?></td>
                                                    <td bgcolor=#F6F4F5><?php echo $jumlah ?></td>
                                                    <td bgcolor=#F6F4F5><?php echo formatRupiah($total) ?></td>
                                                </tr>
                                                      
                                                <?php
                                                    };
                                                   $ongkir = $total_tagihan-$grand_total;
                                                ?>
                                                
                                                <tr>
                                                    <td colspan="4" align="right" height="32" bgcolor="#E2EBEE"><strong>Biaya Pengiriman :&nbsp; </strong></td>
                                                    <td bgcolor="#E2EBEE"><?php echo formatRupiah($ongkir) ?></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4" align="right" height="32" bgcolor="#B9FFFF"><strong>Total :&nbsp; </strong></td>
                                                    <td bgcolor="#B9FFFF"><?php echo formatRupiah($total_tagihan) ?></td>
                                                </tr>
                                            </table>
                                            <p>&nbsp;</p>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>

<script>
    window.print();
</script>