<?php 
include '../../config/koneksi.php';
$query  = "select item_id from items";
$hasil  = mysqli_query($konek, $query);
$data   = mysqli_fetch_array($hasil);
$jumlah_data = mysqli_num_rows($hasil);

if ($data) {
    $nilaikode  = substr($jumlah_data[0], 1);
    $kode       = (int) $nilaikode;   
    $kode       = $jumlah_data + 1;
    $kode_otomatis = "IB".str_pad($kode, 4, "0", STR_PAD_LEFT);
} else {
    $kode_otomatis = "IB0001";
}
?>
<section>
    <!-- Content -->
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Input Items</h1>
            </div>
        </div><!-- /Row -->

        <div class="row">
            <div class="col-lg-12">
                <a href="index.php?page=items">
                    <button style="margin-bottom: 10px;" class="btn btn-warning btn-sm">
                        <i class="fa fa-backward"></i> Back
                    </button>
                </a>
                <div class="panel panel-green">
                    <div class="panel-heading">
                        Items
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <form role="form" method="POST" enctype="multipart/form-data" action="../../config/aksi_inputItems.php" onsubmit="validasi()">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>Item ID</label>
                                            <input class="form-control" readonly="" name="itemid" value="<?php echo $kode_otomatis ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>Nama Item</label>
                                            <input class="form-control" type="text" placeholder="Nama / Judul" name="nmitem" required="">
                                        </div>
                                        <div class="form-group">
                                            <label>Kategori</label>
                                            <select class="form-control" id="kategori" name="kategori">
                                                <option></option>
                                                <?php
                                                    include '../../config/koneksi.php';
                                                    $query  = "SELECT * FROM category ORDER BY id_kategori";
                                                    $tampil = mysqli_query($konek, $query);
                                                    while ($r = mysqli_fetch_array($tampil)){
                                                    echo "<option>$r[kategori]</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Brand/Merk</label>
                                            <input class="form-control" type="text" placeholder="Brand" name="brand" required="">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Cover</label>
                                            <input type="file" name="gbritem" id="itmGbr" required="">
                                            <img class="kotak-img" id="form-img" src="#" alt="item cover"/>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Stok</label>
                                            <input class="form-control" type="text" placeholder="Stok Barang/Item" name="stok" required="" onkeyup="angka(this);">
                                            <span style="color: red;">*) Harus Angka</span>
                                        </div>

                                        <label>Harga</label>
                                        <div class="form-group input-group">                                                
                                            <span class="input-group-addon">Rp</span>
                                            <input type="text" class="form-control" name="price" required="" onkeyup="angka(this);">
                                            <span class="input-group-addon">,00</span>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>Deskripsi</label>
                                            <textarea id="text" cols="30" rows="7" required="" name="description"></textarea>
                                        </div>
                                        <div class="text-right">
                                            <button type="submit" name="submit" class="btn btn-primary">Simpan Data</button>
                                            <button type="reset" class="btn btn-default">Reset</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /Row -->                        
    </div><!-- /Page Wrapper -->
</section>

<script src="../../js/jquery-3.1.1.min.js" type="text/javascript"></script>
<script src="../../js/bootstrap.js" type="text/javascript"></script>
<script type="text/javascript">
    //Ambil Gambar
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#form-img').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#itmGbr").change(function(){
        readURL(this);
    });

    //CKEditor
    $(function (){
        CKEDITOR.replace('text');
    });
    
    //Hanya Angka
    function angka(e){
        if (!/^[0-9]+$/.test(e.value)){
            e.value = e.value.substring(0, e.value.length-1);
            alert("Harus Angka");
        }
    }
    //Fungsi Validasi
    /*function validasi() {
        var category = document.getElementById("kategori").value;
        if (category != "- Pilih Kategori -" ) {
            return true;
        }else{
            alert('Kategori Belum Dipilih!');
        }
    }*/
</script>