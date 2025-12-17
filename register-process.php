<title>Reirecting...</title>
<?php
include './config/koneksi.php';
$username   = $_POST['userid'];
$password   = md5($_POST['passwd']);
$first_name = $_POST['fname'];
$last_name  = $_POST['lname'];
$gender     = $_POST['jk'];
$email      = $_POST['email'];

// Cek username dan Email di database
$cek_username = mysql_num_rows(mysql_query("SELECT username FROM users WHERE username='$_POST[userid]'"));

// Kalau username sudah ada yang pakai
if ($cek_username > 0){
    echo '<script language="javascript">alert("Username Sudah Dipakai!"); document.location="register.php";</script>';
}

// Kalau username valid, inputkan data ke tabel users
else{
    $query  = "INSERT INTO users(username, password, first_name, last_name, gender, email)"
        . "VALUES('$username', '$password', '$first_name', '$last_name', '$gender', '$email')";
    $input  = mysqli_query($konek, $query);

    if($input){
        echo '<script language="javascript">alert("Success"); document.location="index.php";</script>';
        exit();
    }
    else{
        echo '<script language="javascript">alert("Failed!"); document.location="register.php";</script>';
    }
}

?>
