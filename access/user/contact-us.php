<?php 
include './access.php'; 
include '../../config/koneksi.php';
include './aksi_tambahCart.php';
error_reporting(0);
session_start();
$BatasAwal = 5; // Jumlah Pesan Yang Ditampilkan //
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Messages | Gaafisto</title>
        <?php require './head.php'; ?>
        <script type="text/javascript">
            tinymce.init({
                selector: "textarea"
            });
        </script>
    </head>
    <body>
        <?php require './header.php'; ?>
        
        <div id="contact-page" class="container">
            <div class="breadcrumb-2">
                <ol class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li class="active">Messages</li>
                </ol>
            </div>
            <div class="bg">
                <div class="row">
                    <div class="col-sm-8">
                        <div class="contact-form">
                            <h2 class="title text-center">Messages Form</h2>
                            <div class="alert alert-success" style="display: none;"></div>
                            <form id="main-contact-form" class="contact-form row" name="form01" method="POST" action="aksi_kirimPesan.php">
                                <div class="form-group col-md-12">
                                    <input type="text" name="subject" class="form-control" required="required" placeholder="Subject">
                                </div>
                                <div class="form-group col-md-12">
                                    <textarea name="message" id="message" class="form-control" cols="40" rows="8"></textarea>
                                </div>
                                <div class="form-group col-md-12">
                                    <input type="submit" name="send" id="send" class="btn btn-primary pull-right" value="Send">
                                </div>
                            </form>
                        </div>
                        
                        <div class="breadcrumb"><strong>Inbox</strong></div>
                        <?php
                        $username = $_SESSION['user'];
                        $tampil = mysql_query("SELECT * FROM pesan WHERE untuk='$username' ORDER BY tgl_pesan LIMIT ".$BatasAwal."");
                        $row     = mysql_num_rows($tampil);
                        if ($row > 0){
                            while($rt = mysql_fetch_assoc($tampil)){
                                $dari   = $rt['dari'];
                                $judul  = $rt['judul_pesan'];
                                $isi    = $rt['isi_pesan'];
                        ?>
                        <table class="tabel tabel-inbox-user" cellpadding='0' align='center' cellspacing='0'>
                            <tr align=left bgcolor=#F4E6C9 >
                                <td width="200px" scope='col'><b>&nbsp;Dari</b></td>
                                <td width="70px" scope='col'><b>:</b></td>
                                <td scope='col'><?php echo $dari ?></td>
                            </tr>
                            
                            <tr align=left bgcolor=#FFF6CF>
                                <td ><b>&nbsp;Judul Pesan<b/></td>
                                <td><b>:</b></td>
                                <td><?php echo $judul ?></td>
                            </tr>
                                
                            <tr align=left bgcolor=#F4E6C9 >
                                <td><b>&nbsp;Isi Pesan<b/></td>
                                <td><b>:</b></td>
                                <td><?php echo $isi ?></td>
                            </tr>
                        </table><br>
                        <?php 
                        }} 
                        else{
                            echo "<h4>Tidak Ada Kotak Masuk</h4><hr>";
                        }
                        ?>
                        <?php
                        $cekQuery   = mysql_query("SELECT * FROM pesan ");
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
                                echo '" href="index.php?module=pesan&p=' . $i . '">' . $i . '</a>, ';
                            }
                            echo '</div></center>';
                        }
                        ?>
                    </div>
                    
                    <?php
                        $sql = mysql_query("SELECT * FROM profile WHERE id_profil=1");
                        $row = mysql_fetch_assoc($sql);

                        $sql_ct = mysql_query("SELECT * FROM kontak");
                        $row_ct = mysql_fetch_assoc($sql_ct);
                    ?>
                    <div class="col-sm-4">
                        <div>
                            <h2 class="title text-center">Contact Info</h2>
                            <div class="contact-info">                                
                                <address>
                                    <p><h4><strong><?php echo $row['nama_toko'] ?></strong></h4></p>
                                    <p><?php echo $row['alamat_toko'] ?>, <?php echo $row['kode_pos'] ?></p>
                                    <p><?php echo $row['kota_toko'] ?>, <?php echo $row['provinsi_toko'] ?>, Indonesia</p>
                                    <p><strong>SMS / Telepon : </strong><?php echo $row_ct['sms'] ?> / <?php echo $row_ct['telpon'] ?></p>
                                    <p><strong>WhatsApp : </strong><?php echo $row_ct['wa'] ?></p>
                                    <p><strong>BBM : </strong><?php echo $row_ct['bbm'] ?></p>
                                    <p><strong>LINE : </strong><?php echo $row_ct['line'] ?></p>
                                    <p><strong>Yahoo! Messenger : </strong><?php echo $row_ct['ym'] ?></p>
                                    <p><strong>Email : </strong><?php echo $row_ct['email'] ?></p>
                                </address>
                            </div>
                        </div>
                        
                        <div class="social-networks">
                            <h2 class="title text-center">Social Networking</h2>
                            <ul>
                                <li><a href="<?php echo $row_ct['facebook'] ?>"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="<?php echo $row_ct['twitter'] ?>"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="<?php echo $row_ct['instagram'] ?>"><i class="fa fa-google-plus"></i></a></li>
                                <li><a href="<?php echo $row_ct['googleplus'] ?>"><i class="fa fa-youtube"></i></a></li>
                                <li><a href="<?php echo $row_ct['youtube'] ?>"><i class="fa fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php require './footer.php'; ?>
    </body>
</html>
