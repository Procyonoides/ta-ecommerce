<?php
include '../../config/koneksi.php';

$hapus  = "DELETE FROM shipping WHERE id_shipping='$_GET[id]'";
mysqli_query($konek, $hapus);

header('location: index.php?page=shipping');
?>