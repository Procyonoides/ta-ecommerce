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
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        Contact View
                    </div>
                    <?php
                        $sql_k = mysql_query("SELECT * FROM kontak");
                        $r = mysql_fetch_assoc($sql_k);
                    ?>
                    <div class="panel-body">
                        <form method="POST" id="frm-add-category" action="#">
                            <table class="table-contact">
                                <tr>
                                    <td>SMS</td>
                                    <td>:</td>
                                    <td><?php echo $r['sms']; ?></td>
                                </tr>

                                <tr>
                                    <td>Telepon</td>
                                    <td>:</td>
                                    <td><?php echo $r['telpon']; ?></td>
                                </tr>
                                
                                <tr>
                                    <td>WhatsApp</td>
                                    <td>:</td>
                                    <td><?php echo $r['wa']; ?></td>
                                </tr>

                                <tr>
                                    <td>BBM</td>
                                    <td>:</td>
                                    <td><?php echo $r['bbm']; ?></td>
                                </tr>

                                <tr>
                                    <td>LINE</td>
                                    <td>:</td>
                                    <td><?php echo $r['line']; ?></td>
                                </tr>

                                <tr>
                                    <td>Email</td>
                                    <td>:</td>
                                    <td><?php echo $r['email']; ?></td>
                                </tr>
                                
                                <tr>
                                    <td>Yahoo! Messenger</td>
                                    <td>:</td>
                                    <td><?php echo $r['ym']; ?></td>
                                </tr>
                            </table>

                            <div class="form-group btn-ch-profile">
                                <a href="index.php?page=e-contact" class="btn btn-primary"> Edit</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>