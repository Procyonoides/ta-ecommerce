<title>Reirecting...</title>
<?php
include '../../config/koneksi.php';
$dari   = $_SESSION['user'];
$untuk  = 'Admin';
$judul  = $_POST['subject'];
$isi    = addslashes($_POST['message']);
$tgl    = date("Ymd");

if($isi == ""){
    echo '<script language="javascript">alert("Pesan Belum diisi"); document.location="contact-us.php";</script>';
}
else{
    $query  = "INSERT INTO pesan(tgl_pesan, dari, untuk, judul_pesan, isi_pesan)"
        . "VALUES('$tgl', '$dari', '$untuk', '$judul', '$isi')";
    $input  = mysqli_query($konek, $query);
    if($input){
        echo '<script language="javascript">alert("Pesan Berhasil Dikirim"); document.location="contact-us.php";</script>';
        exit();
    }
    else{
        echo '<script language="javascript">alert("Pengiriman Pesan Gagal!"); document.location="contact-us.php";</script>';
    }
}

?>
