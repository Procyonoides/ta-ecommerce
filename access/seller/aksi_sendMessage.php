<?php
include '../../config/koneksi.php';

$dari   = 'Admin';
$untuk  = $_GET[user];
$judul  = addslashes($_POST['subject']);
$isi    = addslashes($_POST['message']);
$tgl    = date("Ymd");

$sql = mysql_query("INSERT INTO pesan(tgl_pesan, dari, untuk, judul_pesan, isi_pesan) "
        . "VALUES('$tgl', '$dari', '$untuk', '$judul', '$isi')");
$input  = mysqli_query($konek, $sql);
if($input){
    echo '<script language="javascript">alert("Pesan Berhasil Dikirim"); document.location="index.php?page=inbox";</script>';
    exit();
}
else{
    echo '<script language="javascript">alert("Pengiriman Pesan Gagal!"); document.location="index.php?page=inbox";</script>';
}

?>