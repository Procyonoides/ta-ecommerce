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
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        About Us
                    </div>
                    <?php
                        $sql = mysql_query("SELECT * FROM profile WHERE id_profil=1");
                        $row = mysql_fetch_assoc($sql);
                    ?>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <textarea id="text" cols="40" rows="5" name="description">
                                        <?php echo $row['tentang_toko'] ?>
                                    </textarea>
                                </div>
                                <div class="text-right">
                                    <a href="index.php?page=e-about"><button type="button" class="btn btn-primary">Edit</button></a>
                                </div>                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>
<script>
    tinymce.init({
        selector: "textarea",
        readonly: true
    });
</script>