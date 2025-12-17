<?php
session_start();

if(!isset($_SESSION['user'])){
    echo '<script language="javascript">alert("Anda harus Login!"); document.location="../../login.php";</script>';
}

if (isset($_SESSION['user'])){
    if($_SESSION['akses']!="user"){
    echo "<script>alert('Retricted Area! Member Only');window.location=('../../index.php');</script>";
    }
}