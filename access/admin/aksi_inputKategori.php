<?php
include '../../config/koneksi.php';
$kategori   = $_POST['nmKategori'];

$query  = "INSERT INTO category(kategori) VALUES('$kategori')";
$input  = mysqli_query($konek, $query);

if($input){
    echo '<script language="javascript">alert("Success"); document.location="index.php?page=category";</script>';
    exit();
}
else{
    echo '<script language="javascript">alert("Failed!"); document.location="index.php?page=category";</script>';
}
?>
