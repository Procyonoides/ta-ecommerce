<?php
error_reporting(0);
session_start();
ob_start();

//koneksi mysql pake i
$konek = mysqli_connect("localhost", "root", "", "ta_ecommerce");
if (!$konek) {
    die("Connection failed: " . mysqli_connect_error());
}

//koneksi mysql biasa
/*mysql_connect("localhost", "root", "");
mysql_select_db("ta_ecommerce");
if ($konek->connect_error) {
    die("Connection failed: " . $konek->connect_error);
}*/

//koneksi 3
/*$dbhost ='localhost';
$dbuser ='root';
$dbpass ='';
$dbname ='ta_ecommerce';
$db_dsn = "mysql:dbname=$dbname;host=$dbhost";
try {
  $db = new PDO($db_dsn, $dbuser, $dbpass);
} catch (PDOException $e) {
  echo 'Connection failed: '.$e->getMessage();
}**/

?>