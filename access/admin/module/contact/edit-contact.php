<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Contact</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-green">
                    <div class="panel-heading">
                        Contact Edit
                    </div>
                    <?php
                        $sql_k = mysql_query("SELECT * FROM kontak");
                        $r = mysql_fetch_assoc($sql_k);
                        
                        if(isset($_POST['simpan'])){
                            $sql_simpan=mysql_query("UPDATE kontak SET "
                                    . "sms='".htmlentities($_POST['sms'])."', "
                                    . "telpon='".htmlentities($_POST['telepon'])."', "
                                    . "wa='".htmlentities($_POST['wa'])."', "
                                    . "bbm='".htmlentities($_POST['bbm'])."', "
                                    . "line='".htmlentities($_POST['line'])."', "
                                    . "email='".htmlentities($_POST['email'])."', "
                                    . "ym='".htmlentities($_POST['ym'])."' WHERE id_kontak=1");
                            if($sql_simpan){
                                echo "<script>alert('Kontak Berhasil diperbarui!');window.location=('index.php?page=e-contact');</script>";
                            }
                            else{
                                echo "<script>alert('Kontak Gagal diperbarui!');window.location=('index.php?page=e-contact');</script>";
                            }
                        }
                    ?>
                    <div class="panel-body">
                        <form method="POST" id="frm-add-category" action="">
                            <table class="table-contact">
                                <tr>
                                    <td>SMS</td>
                                    <td>:</td>
                                    <td><input type="text" name="sms" value="<?php echo $r['sms']; ?>"></td>
                                </tr>

                                <tr>
                                    <td>Telepon</td>
                                    <td>:</td>
                                    <td><input type="text" name="telepon" value="<?php echo $r['telpon']; ?>"></td>
                                </tr>
                                
                                <tr>
                                    <td>WA</td>
                                    <td>:</td>
                                    <td><input type="text" name="wa" value="<?php echo $r['wa']; ?>"></td>
                                </tr>

                                <tr>
                                    <td>BBM</td>
                                    <td>:</td>
                                    <td><input type="text" name="bbm" value="<?php echo $r['bbm']; ?>"></td>
                                </tr>

                                <tr>
                                    <td>LINE</td>
                                    <td>:</td>
                                    <td><input type="text" name="line" value="<?php echo $r['line']; ?>"></td>
                                </tr>

                                <tr>
                                    <td>Email</td>
                                    <td>:</td>
                                    <td><input type="email" name="email" value="<?php echo $r['email']; ?>"></td>
                                </tr>
                                
                                <tr>
                                    <td>Yahoo! Messenger</td>
                                    <td>:</td>
                                    <td><input type="text" name="ym" value="<?php echo $r['ym']; ?>"></td>
                                </tr>
                            </table>

                            <div class="form-group btn-ch-profile">
                                <a href="index.php?page=contact" class="btn btn-warning"> Cancel</a>
                                <input type="submit" name="simpan" class="btn btn-success" id="simpan" value="Save">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>