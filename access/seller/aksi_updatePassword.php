<?php
include '../../config/koneksi.php';
$userid = $_SESSION['ids'];

if (isset($_POST['change'])){
    $password_lama  = md5($_POST['password_lama']);
    $password_baru  = md5($_POST['password_baru']);
    $konf_password  = $_POST['konf_password'];
    
    //cek old password
    $query1  = "SELECT * FROM users WHERE id_user='$userid' AND password='$password_lama'";
    $sql1    = mysql_query($query1);
    $hasil1  = mysql_num_rows($sql1);
    
    if(!$hasil1 >= 1){
        echo '<script language="javascript">alert("Password Lama Tidak Sesuai!"); document.location="index.php?page=ch-password";</script>';
    }
    else if (($_POST['password_baru']) != ($_POST['konf_password'])) {
        echo '<script language="javascript">alert("Konfirmasi Password Tidak Sama!"); document.location="index.php?page=ch-password";</script>';
    }
    else{
        $query2  = "UPDATE users SET password='$password_baru' WHERE id_user='$userid'";
        $sql2    = mysql_query ($query2);
        
        if ($sql2) {
            echo '<script language="javascript">alert("Berhasil Memperbarui Password"); document.location="index.php?page=ch-password";</script>';
        } else {
            echo '<script language="javascript">alert("Gagal Memperbarui Password"); document.location="index.php?page=ch-password";</script>';
        }
    }
}

?>