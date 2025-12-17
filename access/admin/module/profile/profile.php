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
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        View Profile
                    </div>
                    <?php
                        $sql_prof = mysql_query("SELECT * FROM profile WHERE id_profil=1");
                        $row_prof = mysql_fetch_assoc($sql_prof);
                    ?>
                    <div class="panel-body">
                        <form method="POST" id="frm-add-category" action="#">
                            <table class="table-profile">
                                <tr>
                                    <td>Name</td>
                                    <td>:</td>
                                    <td><?php echo $row_prof['nama_toko']; ?></td>
                                </tr>

                                <tr>
                                    <td>City</td>
                                    <td>:</td>
                                    <td><?php echo $row_prof['kota_toko']; ?></td>
                                </tr>

                                <tr>
                                    <td>Province</td>
                                    <td>:</td>
                                    <td><?php echo $row_prof['provinsi_toko']; ?></td>
                                </tr>

                                <tr>
                                    <td>Address</td>
                                    <td>:</td>
                                    <td><?php echo $row_prof['alamat_toko']; ?></td>
                                </tr>

                                <tr>
                                    <td>Zip Code</td>
                                    <td>:</td>
                                    <td><?php echo $row_prof['kode_pos']; ?></td>
                                </tr>
                            </table>

                            <div class="form-group btn-ch-profile">
                                <a href="index.php?page=e-profile" class="btn btn-primary"> Edit</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>