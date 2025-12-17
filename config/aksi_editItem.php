<?php
    include './fungsi_thumbnail.php';
    include './koneksi.php';

    //menangkap parameter yang dikirimkan dari detail.php
    $id          = $_POST['id_item'];
    
    $nm_item     = $_POST['nmitem'];
    $kategori    = $_POST['kategori'];
    $brand       = $_POST['brand'];
    $stok        = $_POST['stok'];
    $harga       = $_POST['price'];
    $deskripsi   = $_POST['description'];

    $lokasi_file    = $_FILES['gbritem']['tmp_name'];
    $tipe_file      = $_FILES['gbritem']['type'];
    $nama_file      = $_FILES['gbritem']['name'];
    
    //membuat nama file yang unik
    $acak = rand(1, 99);
    $nama_file_unik = $acak.$nama_file;

    //perintah untuk melakukan update
    //melakukan update data berdasarkan ID
    
    if(empty($lokasi_file)){
        $edit = "UPDATE items SET nm_item='$nm_item', kategori='$kategori', brand='$brand', stok='$stok', harga='$harga', deskripsi='$deskripsi' "
                . "WHERE id='$id'";
        mysqli_query($konek, $edit);
        
        if($edit){
            echo '<script language="javascript">alert("Success"); document.location="../access/admin/index.php?page=items";</script>';
            exit();
        }
        
        else{
            echo '<script language="javascript">alert("Failed!"); document.location="../access/admin/index.php?page=items";</script>';
        }
    }
    //Apabila gambar diganti
    else{
        UploadImage($nama_file_unik);
        $edit = "UPDATE items SET nm_item='$nm_item', kategori='$kategori', brand='$brand', cover='$nama_file_unik', stok='$stok', harga='$harga', deskripsi='$deskripsi' "
                . "WHERE id='$id'";
        mysqli_query($konek, $edit);
        
        if($edit){
            echo '<script language="javascript">alert("Success"); document.location="../access/admin/index.php?page=items";</script>';
            exit();
        }
        
        else{
            echo '<script language="javascript">alert("Failed!"); document.location="../access/admin/index.php?page=items";</script>';
        }
    }
?>