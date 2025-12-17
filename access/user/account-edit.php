<?php
include '../../config/koneksi.php';

if($_POST['rowid']) {
    $id = $_POST['rowid'];
    // mengambil data berdasarkan id
    // dan menampilkan data ke dalam form modal bootstrap
    $sql = "SELECT * FROM users WHERE id_user = $id";
    $result = $konek->query($sql);
    foreach ($result as $baris) {
?>
<form action="aksi_editAccount.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_user" value="<?php echo $baris['id_user']; ?>">
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group has-success">
                    <label>Username</label>
                    <input class="form-control" type="text" readonly="" name="userid" required="" value="<?php echo $baris['username']; ?>">
                </div>
                <div class="form-group has-success">
                    <label>Nama Depan</label>
                    <input class="form-control" type="text" name="fname" required="" value="<?php echo $baris['first_name']; ?>">
                </div>
                <div class="form-group has-success">
                    <label>Nama Belakang</label>
                    <input class="form-control" type="text" name="lname" required="" value="<?php echo $baris['last_name']; ?>">
                </div>
                <div class="form-group has-success">
                    <label>Jenis Kelamin</label>
                    <input class="form-control" type="text" readonly="" name="jk" required="" value="<?php echo $baris['gender']; ?>">
                </div>
                <div class="form-group has-success">
                    <label>E-Mail</label>
                    <input class="form-control" type="email" readonly="" name="email" required="" value="<?php echo $baris['email']; ?>">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update Data</button>
                </div>
            </div>
        </div>
    </div>
</form>
<?php } }
    $konek->close();
?>