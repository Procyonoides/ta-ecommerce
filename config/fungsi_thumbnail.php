<?php
function UploadImage($fupload_name){
    //tentukan folder dan file gambar yang diupload
    $folder = "../images/items/";
    $file_upload = $folder . $fupload_name;
    
    //simpan gambar dalam ukuran aslinya
    move_uploaded_file($_FILES["gbritem"]["tmp_name"], $file_upload);
    
    //identitas file asli
    $gbr_asli   = imagecreatefromjpeg($file_upload);
    $lebar      = imageSX($gbr_asli);
    $tinggi     = imageSY($gbr_asli);
    
    //simpan dalam versi thumbnail (110 pixel)
    $thumb_lebar    = 110;
    $thumb_tinggi   = ($thumb_lebar/$lebar)*$tinggi;
    
    //proses perubahan dimensi ukuran
    $gbr_thumb = imagecreatetruecolor($thumb_lebar, $thumb_tinggi);
    imagecopyresampled($gbr_thumb, $gbr_asli, 0, 0, 0, 0, $thumb_lebar, $thumb_tinggi, $lebar, $tinggi);
    
    //simpan gambar thumbnail
    imagejpeg($gbr_thumb, $folder . "thumb_" . $fupload_name);
    
    //hapus gambar di memori komputer
    imagedestroy($gbr_asli);
    imagedestroy($gbr_thumb);
}
?>