<title>Connecting...</title>
<?php
    include './config/koneksi.php';
    
    if(!isset($_POST['userid'])){
        header('location: index.php');
        exit();
    }
    
    $username   = $_POST['userid'];
    $password   = md5($_POST['passwd']);
    
    $error  = '';
    
    $query  = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $login  = mysqli_query($konek, $query);
    $ketemu = mysqli_num_rows($login);
    $data   = mysqli_fetch_array($login);
    
    if($ketemu > 0){
        session_start();
        $_SESSION['ids']    = $data['id_user'];
        $_SESSION['user']   = $data['username'];
        $_SESSION['pass']   = $data['password'];
        $_SESSION['nama1']  = $data['first_name'];
        $_SESSION['nama2']  = $data['last_name'];
        $_SESSION['sex']    = $data['gender'];
        $_SESSION['email']  = $data['email'];
        $_SESSION['akses']  = $data['privileges'];
        
        if ($data['privileges'] == 'admin'){
            $_SESSION['admin'] = $username;
            echo '<script language="javascript">alert("Anda berhasil Login Admin!"); document.location="access/admin/index.php";</script>';
            exit();
        }
        elseif ($data['privileges'] == 'seller'){
            $_SESSION['seller'] = $username;
            echo '<script language="javascript">alert("Anda Berhasil Login Seller"); document.location="access/seller/index.php";</script>';
        }
        else {
            $_SESSION['user'] = $username;
            echo '<script language="javascript">alert("Anda berhasil Login Member!"); document.location="access/user/index.php";</script>';
        }
    }
    else{
        echo '<script language="javascript">alert("Username dan Password tidak ditemukan!"); '
        . 'document.location="./login.php";</script>';
    }
    
    if(!empty($error)){
        $_SESSION['error'] = $error;
        header('location: login.php');
        exit();
    }
?>