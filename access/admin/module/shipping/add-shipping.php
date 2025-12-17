<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Shipping</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-green">
                    <div class="panel-heading">
                        Input Shipping
                    </div>
                    <div class="panel-body">
                        <form method="POST" id="frm-add-category" action="aksi_inputShipping.php">
                            <a href="index.php?page=shipping">
                                <button style="margin-bottom: 10px;" class="btn btn-warning btn-sm">
                                    <i class="fa fa-backward"></i> Back
                                </button>
                            </a>
                            <table class="tabel tabel-shipping">
                                <tr>
                                    <td>Wilayah</td>
                                    <td>:</td>
                                    <td><input type="text" name="wilayah" required="" value=""></td>
                                </tr>

                                <tr>
                                    <td>Biaya</td>
                                    <td>:</td>
                                    <td><input type="text" name="biaya" required="" value=""></td>
                                </tr>

                                <tr>
                                    <td>Kurir</td>
                                    <td>:</td>
                                    <td><input type="text" name="kurir" required="" value=""></td>
                                </tr>
                            </table>
                            <div class="text-right">
                                <button type="submit" name="submit" class="btn btn-success">Simpan Data</button>
                                <button type="reset" class="btn btn-default">Reset</button>
                            </div>
                        </form>                        
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>