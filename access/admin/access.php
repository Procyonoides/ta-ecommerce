<?php
session_start();
if(!isset($_SESSION['admin'])){
    echo '<script language="javascript">alert("Anda harus Login!"); document.location="../../login.php";</script>';
}
if (isset($_SESSION['admin'])){
    if($_SESSION['akses']!="admin"){
    echo "<script>alert('Retricted Area! Admin Only');window.location=('../../index.php');</script>";
    }
}