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
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        Social Media View
                    </div>
                    
                    <?php
                        $sql_sm = mysql_query("SELECT * FROM kontak");
                        $row_sm = mysql_fetch_assoc($sql_sm);
                    ?>
                    <div class="panel-body">
                        <form method="POST" id="frm-add-category" action="#">
                            <table class="table-contact">
                                <tr>
                                    <td>Facebook</td>
                                    <td>:</td>
                                    <td><?php echo $row_sm['facebook']; ?></td>
                                </tr>

                                <tr>
                                    <td>Twitter</td>
                                    <td>:</td>
                                    <td><?php echo $row_sm['twitter']; ?></td>
                                </tr>
                                
                                <tr>
                                    <td>Instagram</td>
                                    <td>:</td>
                                    <td><?php echo $row_sm['instagram']; ?></td>
                                </tr>

                                <tr>
                                    <td>Google+</td>
                                    <td>:</td>
                                    <td><?php echo $row_sm['googleplus']; ?></td>
                                </tr>

                                <tr>
                                    <td>YouTube</td>
                                    <td>:</td>
                                    <td><?php echo $row_sm['youtube']; ?></td>
                                </tr>
                            </table>

                            <div class="form-group btn-ch-profile">
                                <a href="index.php?page=e-socmed" class="btn btn-primary"> Edit</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>