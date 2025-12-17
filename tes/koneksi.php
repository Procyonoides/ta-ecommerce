<?php
error_reporting(0);
session_start();
ob_start();

//koneksi mysql pake i
$konek = mysqli_connect("localhost", "root", "", "rec");
if (!$konek) {
    die("Connection failed: " . mysqli_connect_error());
}

//koneksi mysql biasa
mysql_connect("localhost", "root", "");
mysql_select_db("rec");
if ($konek->connect_error) {
    die("Connection failed: " . $konek->connect_error);
}

?>