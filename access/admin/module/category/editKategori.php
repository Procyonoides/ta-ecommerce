<?php
    include '../../../../config/koneksi.php';

    if($_POST['rowid']) {
        $id = $_POST['rowid'];
        // mengambil data berdasarkan id
        // dan menampilkan data ke dalam form modal bootstrap
        $sql = "SELECT * FROM category WHERE id_kategori = $id";
        $result = $konek->query($sql);
        foreach ($result as $baris) { 
?>
        <form action="aksi_editKategori.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_kategori" value="<?php echo $baris['id_kategori']; ?>">
            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" class="form-control" name="nm_kategori" value="<?php echo $baris['kategori']; ?>">
            </div>
            <div class="text-right">
                <button type="submit" name="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
        
<?php } }
    $konek->close();
?>