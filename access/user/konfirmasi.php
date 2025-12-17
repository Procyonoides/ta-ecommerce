<?php 
include './access.php'; 
include '../../config/koneksi.php';
include './aksi_tambahCart.php';
include '../../config/paging.php';
include '../../config/fungsi.php';
include './aksi_konfirmasi.php';
error_reporting(0);
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Confirm Order | Gaafisto</title>
        <?php require './head.php'; ?>
    </head>
    <body>
        <?php require './header.php'; ?>
        <form class="form-item" id="form1" name="form1" enctype="multipart/form-data" method="POST" action="">
            <!-- Content -->
            <div id="content">
                <!-- Page Content -->        
                <div class="container">
                    <div class="breadcrumb-2">
                        <ol class="breadcrumb">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="tagihan.php">Bills</a></li>
                            <li class="active">Confirm</li>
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
                            <div class="features-items">
                                <div class="breadcrumb"><span style="font-size: 16px"><strong>Konfirmasi Pembayaran</strong></span></div>
                                <table class="table-bill-3" align="center" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td scope="col">ID Tagihan</td>
                                        <td scope="col">:</td>
                                        <td scope="col">
                                            <input class="id" name="id_order" type="text" id="id_order" value="<?php echo $_GET[id] ?>" size="20" readonly="readonly"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Foto Faktur</td>
                                        <td>:</td>
                                        <td>
                                            <input type="file" name="foto" id="foto"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td align="right">
                                            <input type="submit" name="kirim" id="kirim" value="Kirim" class="btn btn-primary"/>
                                        </td>
                                    </tr>
                                </table>
                                <div class="breadcrumb">
                                    <span style="font-size: 12px; color: red;"><strong>*Pastikan Informasi Pada Akun Anda Sudah Benar</strong></span>
                                </div>
                                <hr>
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
