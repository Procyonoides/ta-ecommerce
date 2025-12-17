<?php
include '../../config/koneksi.php';
$wilayah    = $_POST['wilayah'];
$biaya      = $_POST['biaya'];
$kurir      = $_POST['kurir'];

$query  = "INSERT INTO shipping(wilayah, biaya, kurir) VALUES('$wilayah', '$biaya', '$kurir')";
$input  = mysqli_query($konek, $query);

if($input){
    echo '<script language="javascript">alert("Success"); document.location="index.php?page=shipping";</script>';
    exit();
}
else{
    echo '<script language="javascript">alert("Failed!"); document.location="index.php?page=shipping";</script>';
}
?>
