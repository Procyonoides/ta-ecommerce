<?php
$userid = $_SESSION['ids'];
$id = $_POST['id_order'];
if(isset($_POST['kirim']) && isset($userid)){
    if(!empty($_FILES['foto']['name'])){
        //membuat nama file yang unik
        $acak = rand(1, 99);
        $list_ekstensi  = array("bmp", "jpg", "gif", "png", "jpeg"); // Extension Yang Diperbolehkan //
        $list_tipe      = array("image/gif","image/jpeg","image/png","image/bmp"); // Tipe Yang Diperbolehkan //
        $namaFile       = $_FILES['foto']['name'];
        //$namaFile       = $namaFile_a.$acak;
        $tipe           = $_FILES['foto']['type'];
        $pecah          = explode(".", $namaFile);
        $pecah_ekstensi = $pecah[1];
        $jenis          = ".$pecah_ekstensi";
        $namaFileNew    = $_GET['id'].$acak.$jenis;
        $namaDir        = '../../images/konfirmasi/';
        $pathFile       = $namaDir . $namaFile;
        
        
        
        if (in_array($pecah_ekstensi, $list_ekstensi)){
            if(in_array($tipe, $list_tipe)){   
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $pathFile))	{
                    $foto = '../../images/konfirmasi/'.$namaFileNew;
                    rename($namaDir.$namaFile,$namaDir.$namaFileNew);
                    $status = 'success';
                }else{
                    echo "<script>alert('Tipe File tidak diperbolehkan!');</script>";
                    $status = 'failed!';
                }
            }else{
                echo "<script>alert('Tipe File tidak diperbolehkan!');</script>";
                $status = 'failed';
            }
        }
        
        if($status=='success'){
            $sql_kirim = mysql_query("UPDATE tagihan SET foto_faktur='$foto' WHERE id_tagihan='$id'") or die(mysql_error());
            echo "<script>alert('Terima Kasih! Pesanan Anda Segera Kami Proses');window.location=('tagihan.php');</script>";
        }
    }else{
        echo "<script>alert('Konfirmasi Gagal! Check Kembali Foto Faktur');window.location=('tagihan.php');</script>";	
    }
}
?>