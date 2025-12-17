<?php
$id = $_GET[id];
if(isset($id)){
    $sql_check = mysql_query("SELECT * FROM tagihan WHERE id_tagihan='$id'");
    $row_check = mysql_fetch_assoc($sql_check);
    $hitung_check = mysql_num_rows($sql_check);
    if($hitung_check>=1){
        if($row_check['status_tagihan']=='Belum Lunas'){
            $sql_konfirmasi = mysql_query("UPDATE tagihan SET status_tagihan='Lunas' WHERE id_tagihan='$id'") or die(mysql_error());
        }else{
            $sql_konfirmasi = mysql_query("UPDATE tagihan SET status_tagihan='Belum Lunas' WHERE id_tagihan='$id'");
        }

        if($sql_konfirmasi){
            echo "<script>alert('Status Tagihan Berhasil Diubah!');window.location='index.php?page=confirm-order';</script>";
        }else{
            echo "<script>alert('Status Tagihan Gagal Diubah!');window.location='index.php?page=confirm-order';</script>";
        }
    }else{
        echo "<script>alert('Order-an Tidak Tersedia!');window.location='index.php?page=confirm-order';</script";
    }
}

?>