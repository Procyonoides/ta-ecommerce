<script type="text/javascript">
    tinymce.init({
        selector: "textarea"
    });
</script>
<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Messages</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        Reply Messages
                    </div>
                    
                    <div class="panel-body">
                        <?php
                        include '../../config/koneksi.php';
                        $dari   = 'Admin';
                        $untuk  = $_GET[user];
                        $judul  = addslashes($_POST['subject']);
                        $isi    = addslashes($_POST['message']);
                        $tgl    = date("Ymd");
                        if(isset($_POST['kirim'])){
                            if($isi == ""){
                                echo '<script language="javascript">alert("Pesan Belum diisi!"); document.location="index.php?page=inbox";</script>';
                            }
                            else{
                                $sql = "INSERT INTO pesan (tgl_pesan, dari, untuk, judul_pesan, isi_pesan) "
                                        . "VALUES ('$tgl', '$dari', '$untuk', '$judul', '$isi')";
                                $input  = mysqli_query($konek, $sql);
                                if($input){
                                    echo '<script language="javascript">alert("Pesan Berhasil Dikirim"); document.location="index.php?page=inbox";</script>';
                                    exit();
                                }
                                else{
                                    echo '<script language="javascript">alert("Pengiriman Pesan Gagal!"); document.location="index.php?page=inbox";</script>';
                                }
                            }                            
                        }
                            
                        ?>
                        
                        <table class="tabel table-messages" cellpadding='5' align='center' cellspacing='0'>
                            <tr align="left">
                                <td height="278" valign="top" scope="col"><br>
                                    <form name="form1" method="POST" action="">
                                        <table class="tabel" align="center" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td scope="col"><b>Kepada</b></td>
                                                <td scope="col"><b>:</b></td>
                                                <td scope="col">
                                                    <select name="untuk" id="untuk">
                                                    <?php
                                                        $u = mysql_query("SELECT * FROM users WHERE username='$_GET[user]'");
                                                        while($r = mysql_fetch_assoc($u)){
                                                            echo "<option value=".$r['id_users'].">".ubah_huruf_awal(" ",$r['username'])."</option>";
                                                        }
                                                    ?>
                                                    </select>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td scope="col"><b>Judul Pesan</b></td>
                                                <td scope="col"><b>:</b></td>
                                                <td scope="col">
                                                    <?php
                                                        $p = mysql_query("SELECT judul_pesan FROM pesan WHERE judul_pesan='$_GET[title]'");
                                                        while ($rp = mysql_fetch_assoc($p)) {
                                                            $judul = $rp['judul_pesan'];
                                                    ?>
                                                    <input name="subject" type="text" id="judul" required="" size="50" maxlength="50" value="Reply[<?php echo $judul ?>]"><br>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td><b>Isi Pesan</b></td>
                                                <td><b>:</b></td>
                                                <td>
                                                    <textarea name="message" id="isi" cols="50" rows="8"></textarea><br>
                                                    <a href="index.php?page=inbox" class="btn btn-warning">Cancel</a>
                                                    <input type="submit" class="btn btn-primary pull-right" name="kirim" id="kirim" value="Kirim">
                                                </td>
                                            </tr>
                                        </table>
                                    </form><br>
                                </td>
                            </tr>
                        </table><br>
                    </div>
                </div>
            </div>            
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>
