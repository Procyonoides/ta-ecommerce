<?php
include '../../config/koneksi.php';
?>

<form action="aksi_ubahPassword.php" method="POST" enctype="multipart/form-data">
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group has-success">
                    <label>Password Lama</label>
                    <input class="form-control" type="password" value="" name="password_lama" required="" style="font-size: 22px;">
                </div>
                <div class="form-group has-success">
                    <label>Password Baru</label>
                    <input class="form-control" type="password" value="" name="password_baru" required="" style="font-size: 22px;">
                </div>
                <div class="form-group has-success">
                    <label>Ulangi Password</label>
                    <input class="form-control" type="password" value="" name="konf_password" required="" style="font-size: 22px;">
                </div>
                <div class="form-group">
                    <button type="submit" name="change" class="btn btn-primary">Update Password</button>
                </div>
            </div>
        </div>
    </div>
</form>