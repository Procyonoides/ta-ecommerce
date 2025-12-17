<?php
session_start();
include '../../config/koneksi.php';

$query  = "SELECT * FROM items WHERE id='$_GET[id]'";
$hasil  = mysqli_query($konek, $query);
$r      = mysqli_fetch_array($hasil);

//Apabila berita tidak ada gambarnya
if($hasil){
    $hapus = "DELETE FROM items WHERE id='$_GET[id]'";
    mysqli_query($konek, $hapus);
    
    //hapus file gambarnya
    unlink("../../images/items/$r[cover]");
    unlink("../../images/items/thumb_$r[cover]");    

    header("location: index.php?page=items");
}

//Apabila berita ada gambarnya
/*else{
    //hapus data beritanya
    $hapus2 = "DELETE FROM items WHERE id='$_GET[delete]'";
    mysqli_query($konek, $hapus2);
    
    //hapus file gambarnya
    unlink("../../images/items/$r[cover]");
    unlink("../../images/items/thumb_$r[cover]");    
    
    header("location: index.php");
}*/

/*if (isset($_GET['id'])){
    $kill  =  $_GET['id'];
    $cover  = "SELECT cover FROM items WHERE id='$_GET[id]'";
    $hasil  = mysqli_query($konek, $query);
    $r      = mysqli_fetch_array($hasil);
    
    $kick = "DELETE FROM items WHERE id='$_GET[id]'";
    mysqli_query($konek, $kick);
    
    if($kick){
        unlink("../../images/items/$r[cover]");
        unlink("../../images/items/thumb_$r[cover]");    

        header("location: index.php");
    }
}*/