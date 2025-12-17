<?php
    include '../../config/koneksi.php';

    $id_user    = $_POST['id_user'];
    $privilege  = $_POST['privileges'];
    
    $sql = "UPDATE users SET privileges = '$privilege' WHERE id_user=$id_user";
    if ($konek->query($sql) === TRUE) {
        //jika  berhasil tampil ini
        echo '<script language="javascript">alert("Data Berhasil Diupdate"); document.location="index.php?page=members";</script>';
        exit();
    } else {
        // jika gagal tampil ini
        echo "Gagal Melakukan Perubahan: " . $konek->error;
    }

    $konek->close();
?>