<?php
include '../../config/koneksi.php';
include '../../config/tanggal.php';
include '../../config/fungsi.php';

if (isset($_SESSION['admin'])){
    if($_SESSION['akses']!="admin"){
    echo "<script>alert('Retricted Area! Admin Only');window.location=('../../index.php');</script>";
    }
}
if(isset($_GET['page'])){
    $page = $_GET['page'];
    $aksi = $_GET['aksi'];

    switch ($page) {
        case 'category':
            include "module/category/input-kategori.php";
            break;
        case 'ch-password':
            include "module/ch-password/ch-password.php";
            break;
                
        //contact
        case 'contact':
            include "module/contact/contact.php";
            break;
        case 'e-contact':
            include "module/contact/edit-contact.php";
            break;
        case 'socmed':
            include "module/contact/socmed.php";
            break;
        case 'e-socmed':
            include "module/contact/edit-socmed.php";
            break;
        
        case 'dashboard':
            include "module/dashboard/dashboard.php";
            break;
        
        //items
        case 'items':
            include "module/items/vItems.php";
            break;
        case 'add-items':
            include "module/items/inItems.php";
            break;
        
        //order
        case 'list-order':
            include "module/list-order/list-order.php";
            break;
        case 'd-order':
            include "module/list-order/detail-order.php";
            break;
        case 'c-order':
            include "module/list-order/c-order.php";
            break;
        /*****************************************************/
        case 'confirm-order':
            include "module/confirm-order/confirm-order.php";
            break;
        case 'fc-order':
            include "module/confirm-order/fc-order.php";
            break;
        
        //profile
        case 'profile':
            include "module/profile/profile.php";
            break;
        case 'e-profile':
            include "module/profile/edit-profile.php";
            break;
        case 'about':
            include "module/profile/about.php";
            break;
        case 'e-about':
            include "module/profile/edit-about.php";
            break;
        
        //shipping
        case 'shipping':
            include "module/shipping/shipping.php";
            break;
        case 'add-places':
            include "module/shipping/add-shipping.php";
            break;
        
        //messages
        case 'inbox':
            include "module/messages/inbox.php";
            break;
        case 'send-messages':
            include "module/messages/send-messages.php";
            break;
        
        case 'slider':
            include "module/slider/slider.php";
            break;
        
        //members and users
        case 'members':
            include "module/v-members/vmembers.php";
            break;
        case 'users':
            include "module/v-users/vusers.php";
            break;
        default:
            echo "<div class='text-center'><h3>Maaf. Halaman tidak di temukan !</h3></div>";
            break;
    }
}else{
    include "module/dashboard/dashboard.php";
}

?>