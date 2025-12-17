<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Shop's Profile</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-green">
                    <div class="panel-heading">
                        Edit Profile
                    </div>
                    <?php
                        $sql_prof = mysql_query("SELECT * FROM profile WHERE id_profil=1");
                        $row_prof = mysql_fetch_assoc($sql_prof);
                        
                        if(isset($_POST['simpan'])){
                            $sql_simpan=mysql_query("UPDATE profile SET "
                                    . "nama_toko='".htmlentities($_POST['name'])."', "
                                    . "kota_toko='".htmlentities($_POST['city'])."', "
                                    . "provinsi_toko='".htmlentities($_POST['province'])."', "
                                    . "alamat_toko='".htmlentities($_POST['address'])."', "
                                    . "kode_pos='".htmlentities($_POST['zipc'])."' WHERE id_profil=1");
                            if($sql_simpan){
                                echo "<script>alert('Profil Berhasil diperbarui!');window.location=('index.php?page=e-profile');</script>";
                            }
                            else{
                                echo "<script>alert('Profil Gagal diperbarui!');window.location=('index.php?page=e-profile');</script>";
                            }
                        }
                    ?>
                    <div class="panel-body">
                        <form method="POST" id="frm-add-category" name="form1" action="#">
                            <table class="table-profile">
                                <tr>
                                    <td>Name</td>
                                    <td>:</td>
                                    <td><input type="text" name="name" value="<?php echo $row_prof['nama_toko']; ?>"></td>
                                </tr>

                                <tr>
                                    <td>City</td>
                                    <td>:</td>
                                    <td><input type="text" name="city" value="<?php echo $row_prof['kota_toko']; ?>"></td>
                                </tr>

                                <tr>
                                    <td>Province</td>
                                    <td>:</td>
                                    <td><input type="text" name="province" value="<?php echo $row_prof['provinsi_toko']; ?>"></td>
                                </tr>

                                <tr>
                                    <td>Address</td>
                                    <td>:</td>
                                    <td><textarea rows="5" cols="40" name="address"><?php echo $row_prof['alamat_toko']; ?></textarea></td>
                                </tr>

                                <tr>
                                    <td>Zip Code</td>
                                    <td>:</td>
                                    <td><input type="text" name="zipc" value="<?php echo $row_prof['kode_pos']; ?>"></td>
                                </tr>
                            </table>

                            <div class="form-group btn-ch-profile">
                                <a href="index.php?page=profile" class="btn btn-warning">Cancel</a>
                                <input type="submit" name="simpan" class="btn btn-success" id="simpan" value="Save">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>