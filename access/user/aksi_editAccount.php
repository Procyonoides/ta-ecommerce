<?php
    include '../../config/koneksi.php';

    $userid         = $_SESSION['ids'];
    $nm_depan       = $_POST['fname'];
    $nm_belakang    = $_POST['lname'];

    //perintah untuk melakukan update
    //melakukan update data berdasarkan ID
    $sql = "UPDATE users SET first_name = '$nm_depan', last_name = '$nm_belakang' WHERE id_user=$userid";

    if ($konek->query($sql) === TRUE) {
        //jika  berhasil tampil ini
        echo '<script language="javascript">alert("Data Berhasil Diperbarui"); document.location="account.php";</script>';
        exit();
    } else {
        // jika gagal tampil ini
        echo "Gagal Melakukan Perubahan Data: " . $konek->error;
    }

    $konek->close();
?>