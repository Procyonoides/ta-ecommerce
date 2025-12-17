<?php
    include '../../../../config/koneksi.php';

    if($_POST['rowid']) {
        $id = $_POST['rowid'];
        // mengambil data berdasarkan id
        // dan menampilkan data ke dalam form modal bootstrap
        $sql = "SELECT * FROM items WHERE id = $id";
        $result = $konek->query($sql);
        foreach ($result as $baris) {
?>
<form action="../../../../config/aksi_editItem.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_item" value="<?php echo $baris['id']; ?>">
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label>Item ID</label>
                        <input class="form-control" readonly="" name="itemid" value="<?php echo $baris['item_id'] ?>">
                    </div>
                    <div class="form-group">
                        <label>Nama Item</label>
                        <input class="form-control" type="text" placeholder="Nama / Judul" name="nmitem" value="<?php echo $baris['nm_item'];?>">
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select class="form-control" name="kategori">
                            <?php
                                $query2 = "SELECT * FROM category";
                                $hasil2 = mysqli_query($konek, $query2);
                                while($r2 = mysqli_fetch_array($hasil2)){
                                    if($baris['kategori'] == $r2['kategori']){
                                        echo "<option value=\"$r2[kategori]\" selected>"
                                                . "$r2[kategori]</option>";
                                    }
                                    else{
                                        echo "<option value=\"$r2[kategori]\">"
                                                . "$r2[kategori]</option>";
                                    }
                                }
                            ?>
                        </select>

                    </div>
                    <div class="form-group">
                        <label>Brand/Merk</label>
                        <input class="form-control" type="text" placeholder="Brand" name="brand" value="<?php echo $baris['brand'];?>">
                    </div>
                    <div class="form-group">
                        <label>Cover</label>
                        <input type="file" name="gbritem" id="itmGbr">
                        <img class="kotak-img" id="form-img" src="../../images/items/<?php echo $baris['cover'];?>" alt="item cover"/>
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input class="form-control" type="text" placeholder="Stok Barang/Item" name="stok" value="<?php echo $baris['stok'];?>">
                    </div>
                    <label>Harga</label>
                    <div class="form-group input-group">                                                
                        <span class="input-group-addon">Rp</span>
                        <input type="text" class="form-control" name="price" value="<?php echo $baris['harga'];?>">
                        <span class="input-group-addon">,00</span>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea id="text" cols="30" rows="7" name="description"><?php echo $baris['deskripsi'];?></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" name="submit" class="btn btn-primary btn-lg">Update</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    $("#itmGbr").change(function(){
        readURL(this);
    });

    //CKEditor
    $(function (){
        CKEDITOR.replace('text');
    });
</script>
        
<?php } }
    $konek->close();
?>