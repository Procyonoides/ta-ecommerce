<?php
    include '../../config/koneksi.php';

    $id_ship = $_POST['id_ship'];
    $wilayah = $_POST['wilayah'];
    $biaya   = $_POST['biaya'];
    $kurir   = $_POST['kurir'];

    //perintah untuk melakukan update
    //melakukan update data berdasarkan ID
    $sql = "UPDATE shipping SET wilayah = '$wilayah', biaya = '$biaya', kurir = '$kurir' WHERE id_shipping='$id_ship'";

    if ($konek->query($sql) === TRUE) {
        //jika  berhasil tampil ini
        echo '<script language="javascript">alert("Data Berhasil Diupdate"); document.location="index.php?page=shipping";</script>';
        exit();
    } else {
        // jika gagal tampil ini
        echo "Gagal Melakukan Perubahan Data: " . $konek->error;
    }

    $konek->close();
?>