<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Social Media</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-green">
                    <div class="panel-heading">
                        Social Media Edit
                    </div>
                    
                    <?php
                        $sql_sm = mysql_query("SELECT * FROM kontak");
                        $row_sm = mysql_fetch_assoc($sql_sm);
                        
                        if(isset($_POST['simpan'])){
                            $sql_simpan=mysql_query("UPDATE kontak SET "
                                    . "facebook='".htmlentities($_POST['facebook'])."', "
                                    . "twitter='".htmlentities($_POST['twitter'])."', "
                                    . "instagram='".htmlentities($_POST['instagram'])."', "
                                    . "googleplus='".htmlentities($_POST['googleplus'])."', "
                                    . "youtube='".htmlentities($_POST['youtube'])."' WHERE id_kontak=1");
                            if($sql_simpan){
                                echo "<script>alert('Link Social Media Berhasil diperbarui!');window.location=('index.php?page=e-socmed');</script>";
                            }
                            else{
                                echo "<script>alert('Link Social Media Gagal diperbarui!');window.location=('index.php?page=e-socmed');</script>";
                            }
                        }
                    ?>
                    <div class="panel-body">
                        <form method="POST" id="frm-add-category" action="">
                            <table class="table-contact">
                                <tr>
                                    <td>Facebook</td>
                                    <td>:</td>
                                    <td><input type="text" name="facebook" value="<?php echo $row_sm['facebook']; ?>"></td>
                                </tr>

                                <tr>
                                    <td>Twitter</td>
                                    <td>:</td>
                                    <td><input type="text" name="twitter" value="<?php echo $row_sm['twitter']; ?>"></td>
                                </tr>
                                
                                <tr>
                                    <td>Instagram</td>
                                    <td>:</td>
                                    <td><input type="text" name="instagram" value="<?php echo $row_sm['instagram']; ?>"></td>
                                </tr>

                                <tr>
                                    <td>Google+</td>
                                    <td>:</td>
                                    <td><input type="text" name="googleplus" value="<?php echo $row_sm['googleplus']; ?>"></td>
                                </tr>

                                <tr>
                                    <td>YouTube</td>
                                    <td>:</td>
                                    <td><input type="text" name="youtube" value="<?php echo $row_sm['youtube']; ?>"></td>
                                </tr>
                            </table>

                            <div class="form-group btn-ch-profile">
                                <a href="index.php?page=socmed" class="btn btn-warning"> Cancel</a>
                                <input type="submit" name="simpan" class="btn btn-success" id="simpan" value="Save">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>