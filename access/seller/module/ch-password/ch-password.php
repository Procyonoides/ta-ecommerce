<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Setting</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-6">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        Info Account
                    </div>
                    <?php
                        $userid = $_SESSION['ids'];
                        $sql_prof = mysql_query("SELECT * FROM users WHERE id_user='$userid'");
                        $row_prof = mysql_fetch_assoc($sql_prof);
                    ?>
                    <div class="panel-body">
                        <div class="">
                            <table class="table-profile">
                                <tr>
                                    <td>Username</td>
                                    <td>:</td>
                                    <td><?php echo $row_prof['username']; ?></td>
                                </tr>

                                <tr>
                                    <td>Nama Depan</td>
                                    <td>:</td>
                                    <td><?php echo $row_prof['first_name']; ?></td>
                                </tr>

                                <tr>
                                    <td>Nama Belakang</td>
                                    <td>:</td>
                                    <td><?php echo $row_prof['last_name']; ?></td>
                                </tr>

                                <tr>
                                    <td>Jenis Kelamin</td>
                                    <td>:</td>
                                    <td><?php echo $row_prof['gender']; ?></td>
                                </tr>

                                <tr>
                                    <td>E-Mail</td>
                                    <td>:</td>
                                    <td><?php echo $row_prof['email']; ?></td>
                                </tr>
                                
                                <tr>
                                    <td>Hak Akses</td>
                                    <td>:</td>
                                    <td style="text-transform: capitalize"><?php echo $row_prof['privileges']; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="panel panel-green">
                    <div class="panel-heading">
                        Change Password
                    </div>
                    <?php
                    /*$query1  = "SELECT password FROM users WHERE id_user='$userid'";
                    $sql1    = mysql_query($query1);
                    $hasil1  = mysql_num_rows($sql1);*/
                    
                    ?>
                    <div class="panel-body">
                        <form method="POST" id="frm-add-category" action="aksi_updatePassword.php">
                            <div class="form-group has-warning">
                                <label>Password Lama</label>
                                <input class="form-control" type="password" placeholder="Password Lama" required="" name="password_lama">
                            </div>
                            <div class="form-group has-warning">
                                <label>Password Baru</label>
                                <input class="form-control" type="password" placeholder="Password Baru" required="" name="password_baru">
                            </div>
                            <div class="form-group has-warning">
                                <label>Konfirmasi Password</label>
                                <input class="form-control" type="password" placeholder="Konfirmasi Password" required="" name="konf_password">
                            </div>
                            <div class="form-group">
                                <button type="submit" name="change" class="btn btn-primary">Ubah Password</button>
                                <button type="reset" class="btn btn-default">Reset</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>