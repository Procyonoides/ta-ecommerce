<?php
session_start();
if(!isset($_SESSION['seller'])){
    echo '<script language="javascript">alert("Anda harus Login!"); document.location="../../login.php";</script>';
}
if (isset($_SESSION['seller'])){
    if($_SESSION['akses']!="seller"){
    echo "<script>alert('Retricted Area! Owner/Seller Only');window.location=('../../index.php');</script>";
    }
}