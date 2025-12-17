<?php
    include '../../config/koneksi.php';

    //menangkap parameter yang dikirimkan dari detail.php
    $id_kategori = $_POST['id_kategori'];
    $kategori = $_POST['nm_kategori'];

    //perintah untuk melakukan update
    //melakukan update data berdasarkan ID
    $sql = "UPDATE category SET kategori = '$kategori' WHERE id_kategori=$id_kategori";

    if ($konek->query($sql) === TRUE) {
        //jika  berhasil tampil ini
        echo '<script language="javascript">alert("Data Berhasil Diupdate"); document.location="index.php?page=category";</script>';
        exit();
    } else {
        // jika gagal tampil ini
        echo "Gagal Melakukan Perubahan: " . $konek->error;
    }

    $konek->close();
?>