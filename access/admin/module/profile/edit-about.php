<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">About</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-green">
                    <div class="panel-heading">
                        About Us - Edit
                    </div>
                    <?php
                    $sql = mysql_query("SELECT * FROM profile WHERE id_profil=1");
                    $row = mysql_fetch_assoc($sql);
                    
                    if(isset($_POST['simpan'])){
                        $sql_simpan = mysql_query("UPDATE profile SET"
                                . " tentang_toko='".$_POST['about']."' WHERE id_profil=1") or die(mysql_error());
                        if($sql_simpan){
                            echo "<script>alert('Tentang Kami Berhasil diperbarui!');window.location=('index.php?page=about');</script>";
                        }
                        else{
                            echo "<script>alert('Tentang Kami Gagal diperbarui!');window.location=('index.php?page=about');</script>";
                        }
                    }
                    ?>
                    <form action="" method="POST" name="form1">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>Deskripsi</label>
                                        <textarea id="text" cols="40" rows="5" name="about" required="">
                                            <?php echo $row['tentang_toko'] ?>
                                        </textarea>
                                    </div>
                                    <div class="text-right">
                                        <input type="submit" class="btn btn-success" name="simpan" id="simpan" value="Save">
                                        <a href="index.php?page=about"><button type="button" class="btn btn-warning">Cancel</button></a>
                                    </div>                                
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>
<script>
    tinymce.init({
        selector: "textarea"
    });
</script>