<?php
include '../../config/koneksi.php';
include '../../config/tanggal.php';

$id_item    = $_POST['id_item'];
$id_user    = $_POST['id_user'];
$status     = $_POST['status'];
$jumlah     = $_POST['jumlah'];
$total      = $_POST['total'];

$telepon    = $_POST['telepon'];
$alamat     = $_POST['address'];
$kota       = $_POST['kota'];
$provinsi   = $_POST['prop'];
$kodepos    = $_POST['kodepos'];
$tgl_sekarang = date("Ymd");

// ID Tagihan //
$sql_tag    = mysql_query("SELECT id_tagihan FROM tagihan ORDER BY id_tagihan DESC");
$id_t       = mysql_fetch_assoc($sql_tag);

$id_tagihan     = $id_t['id_tagihan']+1;
$total_bayar    = $_SESSION['total_bayar'];
	
if(isset($_POST['submit'])){
    if(isset($_POST['submit']) && isset($id_user)){
        $sql_tagihan = mysql_query("INSERT INTO tagihan (id_tagihan, id_user, tgl_tagihan, total_tagihan) "
                . "VALUES ('".$id_tagihan."',".$id_user.",'".$tgl_sekarang."','".$total."')") or die(mysql_error());

        //for($i=0; $i<$jumlah; $i++){
        $sql_checkout = mysql_query("INSERT INTO torder (id_item, id_user, id_tagihan, telepon, alamat, provinsi, kota, kodepos, jumlah) "
                . "VALUES ('".$id_item."','".$id_user."','".$id_tagihan."','".$telepon."','".$alamat."','".$provinsi."','".$kota."','".$kodepos."','".$jumlah."')") or die (mysql_error());

        //}
        //clear cart
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $key => $val) {
                unset($_SESSION['cart'][$key]);
            }
            unset($_SESSION['cart']);
        }
        echo "<script>alert('Terima Kasih Pesanan Anda Sedang Kami Proses --> Segera Lakukan Pembayaran!');window.location=('index.php');</script>";
        unset($_SESSION['total_bayar']);
    }else{
        echo "<script>alert('Pembelian Gagal!');window.location=('index.php');</script>";
    }
}
?>