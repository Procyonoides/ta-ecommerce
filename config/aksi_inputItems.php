<?php   
include "./fungsi_thumbnail.php";
include './koneksi.php';

$item_id     = $_POST['itemid'];
$nm_item     = $_POST['nmitem'];
$kategori    = $_POST['kategori'];
$brand       = $_POST['brand'];
$stok        = $_POST['stok'];
$harga       = $_POST['price'];
$deskripsi   = $_POST['description'];

$lokasi_file    = $_FILES['gbritem']['tmp_name'];
$tipe_file      = $_FILES['gbritem']['type'];
$nama_file      = $_FILES['gbritem']['name'];

//membuat nama file yang unik
$acak = rand(1, 99);
$nama_file_unik = $acak.$nama_file;

if ($tipe_file != "image/jpeg" AND $tipe_file != "image/pjpeg"){
    echo "Upload Gagal!. File yang diupload harus bertipe JPG";
}
/*elseif(empty ($kategori)){
    echo '<script language="javascript">alert("Kategori Belum Dipilih"); document.location="../access/admin/index.php";</script>';
}*/
else{
    //gunakan fungsi thumbnail gambar untuk upload gambar
    UploadImage($nama_file_unik);
    
    //masukkan informasi file ke database
    $query = "INSERT INTO items (item_id, nm_item, kategori, brand, cover, stok, harga, deskripsi)"
            . "VALUES ('$item_id', '$nm_item', '$kategori', '$brand', '$nama_file_unik', '$stok', '$harga', '$deskripsi')";
    
    mysqli_query($konek, $query);
    
    if($query){
        echo '<script language="javascript">alert("Success"); document.location="../access/admin/index.php?page=items";</script>';
        exit();
    }
    else{
        echo '<script language="javascript">alert("Failed!"); document.location="../access/admin/index.php?page=items";</script>';
    }
    
    //tampilkan gambar asli di browser
    //echo "<img src=\"http://localhost/TA-ecommerce/images/items/$nama_file_unik\">";
    
    //tampilkan gambar thumbnail di browser
    //echo "<br><br>"
    //. "<img src=\"http://localhost/TA-ecommerce/images/items/thumb_$nama_file_unik\">";
}
?>