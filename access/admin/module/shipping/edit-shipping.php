<?php
    include '../../../../config/koneksi.php';

    if($_POST['rowid']) {
        $id = $_POST['rowid'];
        // mengambil data berdasarkan id
        // dan menampilkan data ke dalam form modal bootstrap
        $sql = "SELECT * FROM shipping WHERE id_shipping = $id";
        $result = $konek->query($sql);
        foreach ($result as $baris) {
?>
<form action="aksi_editShipping.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_ship" value="<?php echo $baris['id_shipping']; ?>">
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    <label>Wilayah</label>
                    <input class="form-control" type="text" required="" name="wilayah" value="<?php echo $baris['wilayah'] ?>">
                </div>
                <div class="form-group">
                    <label>Biaya</label>
                    <input class="form-control" type="text" required="" name="biaya" value="<?php echo $baris['biaya'];?>">
                </div>
                <div class="form-group">
                    <label>Kurir</label>
                    <input class="form-control" type="text" required="" name="kurir" value="<?php echo $baris['kurir'];?>">
                </div>
                
                <div class="text-right">
                    <button type="submit" name="submit" class="btn btn-primary btn-lg">Update</button>
                </div>
            </div>
        </div>
    </div>
</form>

<?php } }
    $konek->close();
?>