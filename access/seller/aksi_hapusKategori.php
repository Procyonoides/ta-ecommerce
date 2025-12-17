<?php
include '../../config/koneksi.php';

$hapus = "DELETE FROM category WHERE id_kategori='$_GET[id]'";
mysqli_query($konek, $hapus);

header('location: index.php?page=category');
?>