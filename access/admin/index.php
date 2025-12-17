<?php 
include './access.php';
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Administrator | Gaafisto</title>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Home | Gaafisto</title>
        <link rel="stylesheet" href="../../css/bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="../../css/administrator.css" type="text/css">
        <link rel="stylesheet" href="../../css/font-awesome.min.css" type="text/css">
        <!--<link href="../../plugin/chart/css/visualize.css" rel="stylesheet">-->
        <link rel="shortcut icon" href="../../images/favicon.ico">
        
        <script src="../../js/jquery-3.1.1.min.js" type="text/javascript"></script>
        <script src="../../js/bootstrap.min.js" type="text/javascript"></script>
        <script src="../../plugin/ckeditor/ckeditor.js" type="text/javascript"></script>
        <script src="../../plugin/tinymce/tinymce.min.js" type="text/javascript"></script>
        <script src="../../plugin/chart/js/visualize.jQuery.js"></script>
        
        <!-- Data Tables -->
        <style type="text/css">
            @import "../../plugin/dataTables2/media/css/demo_table_jui.css";
            @import "../../plugin/dataTables2/media/themes/smoothness/jquery-ui-1.8.4.custom.css";
        </style>
        <script src="../../plugin/dataTables2/media/js/jquery.dataTables.js"></script>
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-static-top" role="navigation" style="margin-bottom: 0;">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle Navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a href="http://localhost/TA-ecommerce/index.php" target="_blank" class="navbar-brand">Gaafisto</a>
            </div><!-- /Navbar Header> -->

            <ul class="nav navbar-top-links navbar-right">
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle mod-1" data-toggle="dropdown">
                        <i class="fa fa-envelope fa-fw"></i> Messages
                        <i class="fa fa-caret-down"></i>
                    </a>

                    <ul class="dropdown-messages dropdown-menu">
                        <?php
                        include '../../config/koneksi.php';
                        $tampil = mysql_query("SELECT * FROM pesan WHERE untuk='Admin' ORDER BY tgl_pesan LIMIT 7");
                        $tb     = mysql_num_rows($tampil);
                        if($tb > 0){
                            while($rt = mysql_fetch_assoc($tampil)){
                                $dari   = $rt['dari'];
                                $judul  = $rt['judul_pesan'];
                                $isi    = $rt['isi_pesan'];
                                $tgl    = $rt['tgl_pesan'];
                        ?>
                        <li>
                            <a href="index.php?page=send-messages&user=<?php echo $dari ?>&title=<?php echo $judul ?>">
                                <div>
                                    <strong><?php echo $dari ?></strong>
                                    <span class="pull-right text-muted">
                                        <em><?php echo $tgl ?></em>
                                    </span>
                                </div>
                                <div><?php echo $isi ?></div>
                            </a>
                        </li>
                        <?php 
                        } }
                        else{
                            echo "<h4><center>No Messages!<center></h4>";
                        }
                        ?>
                        <li class="divider"></li>
                        <li>
                            <a href="index.php?page=inbox" class="text-center">
                                <strong>Read All Messages</strong>
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                    </ul><!-- /Dropdown Messages -->
                </li><!-- /Dropdown -->

                <li class="dropdown">
                    <a href="#" class="dropdown-toggle mod-1" data-toggle="dropdown">
                        <i class="fa fa-user fa-fw"></i> <span><?php echo $_SESSION['nama1']; ?></span>
                        <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-user dropdown-menu">
                        <li><a href="index.php?page=ch-password"><i class="fa fa-user fa-fw"></i> User Profile</a></li>
                        <li><a href="index.php?page=ch-password"><i class="fa fa-gear fa-fw"></i> Settings</a></li>
                        <li class="divider"></li>
                        <li><a href="../../logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a></li>
                    </ul><!-- Dropdown User -->
                </li><!-- Dropdown -->
            </ul><!-- Navbar Top -->
            
            <!-- Sidebar -->
            <div class="sidebar navbar-default" role="navigation">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li class="sidebar-search">
                            <div class="input-group custom-search-form">
                                <input type="text" class="form-control" placeholder="Search...">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div> <!-- /Input Group Search -->
                        </li>
                        <li><a href="index.php?page=dashboard"><i class="fa fa-dashboard fa-fw active" id="dashboard"></i> Dashboard</a></li>                            
                        <li>
                            <a href="#uipesan" data-toggle="collapse" data-parent="#accordian">
                                <i class="fa fa-list-alt fa-fw"></i> Order<span class="fa fa-plus"></span>
                            </a>
                            <ul class="nav panel-collapse collapse nav-second-level" id="uipesan">
                                <li><a href="index.php?page=list-order" id="lists-order"><i class="fa fa-angle-right"></i> Lists Order</a></li>
                                <li><a href="index.php?page=confirm-order" id="confirm-order"><i class="fa fa-angle-right"></i> Confirm Order</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="#uimanage" data-toggle="collapse" data-parent="#accordian">
                                <i class="fa fa-tasks fa-fw"></i> Manage<span class="fa fa-plus"></span>
                            </a>
                            <ul class="nav panel-collapse collapse nav-second-level" id="uimanage">
                                <li><a href="index.php?page=category" id="category"><i class="fa fa-angle-right"></i> Category</a></li>
                                <li><a href="index.php?page=items" id="input-items"><i class="fa fa-angle-right"></i> Items</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="#uiview" data-toggle="collapse" data-parent="#accordian">
                                <i class="fa fa-file-o fa-fw"></i> View<span class="fa fa-plus"></span>
                            </a>
                            <ul class="nav panel-collapse collapse nav-second-level" id="uiview">
                                <li><a href="index.php?page=users" id="view-users"><i class="fa fa-angle-right"></i> View Users</a></li>
                                <li><a href="index.php?page=members" id="view-members"><i class="fa fa-angle-right"></i> View Members</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="#uiel" data-toggle="collapse" data-parent="#accordian">
                                <i class="fa fa-wrench fa-fw"></i> Settings<span class="fa fa-plus"></span>
                            </a>
                            <ul class="nav panel-collapse collapse nav-second-level" id="uiel">
                                <li><a href="index.php?page=shipping" id="pengiriman"><i class="fa fa-angle-right"></i> Shipping</a></li>
                                <li><a href="index.php?page=slider" id="slider"><i class="fa fa-angle-right"></i> Slider</a></li>
                                <li><a href="index.php?page=ch-password" id="change-password"><i class="fa fa-angle-right"></i> Change Password</a></li>
                                <li>
                                    <a href="#shop" data-toggle="collapse" data-parent="#accordian">
                                        Shop's<span class="fa fa-plus"></span>
                                    </a>
                                    <ul class="nav panel-collapse collapse nav-third-level" id="shop">
                                        <li><a href="index.php?page=profile" id="shop-profile"><i class="fa fa-angle-double-right"></i> Profile</a></li>
                                        <li><a href="index.php?page=about" id="about"><i class="fa fa-angle-double-right"></i> About Us</a></li>
                                        <li><a href="index.php?page=contact" id="contact"><i class="fa fa-angle-double-right"></i> Contact</a></li>
                                        <li><a href="index.php?page=socmed" id="socmed"><i class="fa fa-angle-double-right"></i> Social Media</a></li>
                                    </ul>
                                </li>                                
                            </ul>
                        </li>
                        <li><a href="../../logout.php"><i class="fa fa-power-off fa-fw"></i> Logout</a></li>
                    </ul>
                </div><!-- /Sidebar Collapse -->
            </div><!-- /Sidebar -->
        </nav><!-- Navigation -->
        
        
        <!-- Content -->
        <div id="content">
            <?php include "content.php"; ?>
        </div><!-- /Content -->
    </body>
        
    <script type="text/javascript">
        /* kosong */
    </script>   
    
</html>