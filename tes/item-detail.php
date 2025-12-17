<?php 
include '../access/user/access.php'; 
include '../config/koneksi.php';
include '../access/user/aksi_tambahCart.php';
error_reporting(0);
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width">
        <title>Item Detail | Gaafisto</title>
        <link rel="stylesheet" href="../css/bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="../css/style.css" type="text/css">
        <link rel="stylesheet" href="../css/font-awesome.min.css" type="text/css">
        <link rel="shortcut icon" href="../images/favicon.ico">
        <link rel="stylesheet" href="../css/star-rating.css">
        <link rel="stylesheet" href="../css/font-awesome.min.css">
        <link rel="stylesheet" href="../plugin/bar-rating/themes/fontawesome-stars.css" type="text/css">
        
        <script src="../js/jquery-3.1.1.min.js" type="text/javascript"></script>
        <script src="../js/bootstrap.js" type="text/javascript"></script>
        <script src="../js/star-rating.js" type="text/javascript"></script>
        <script src="../plugin/bar-rating/jquery.barrating.min.js" type="text/javascript"></script>
        <!--<script src="../../plugin/starRating/bootstrap-rating-input.min.js" type="text/javascript"></script>-->
        <script type="text/javascript">
        $(function() {
            $('.rating').barrating({
                theme: 'fontawesome-stars',
                onSelect: function(value, text, event) {

                    // Get element id by data-id attribute
                    var el = this;
                    var el_id = el.$elem.data('id');

                    // rating was selected by a user
                    if (typeof(event) !== 'undefined') {
                        
                        var split_id = el_id.split("_");

                        var postid = split_id[1];  // postid

                        // AJAX Request
                        $.ajax({
                            url: 'rating_ajax.php',
                            type: 'post',
                            data: {postid:postid,rating:value},
                            dataType: 'json',
                            success: function(data){
                                // Update average
                                var average = data['averageRating'];
                                $('#avgrating_'+postid).text(average);
                            }
                        });
                    }
                }
            });
        });
        
        $(document).ready(function() {
            // remove the selection on the dropdown menu
            $('.rating').val([]);
            // remove all "selectec" css to show as "unselected" by default
            $(".br-widget a").removeClass('br-selected');
            // remove default "selected text", if any
            $(".br-current-rating").empty();
        });
        </script>
    </head>
    <body>
        <!-- Header -->
        <header id="header">
            <div class="header-top"><!-- Header Top -->
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="contact-info">
                                <ul class="nav nav-pills">
                                    <li><a href="#"><i class="glyphicon glyphicon-phone"></i> +62 81915167962</a></li>
                                    <li><a href="#"><i class="glyphicon glyphicon-envelope"></i> info@gaafisto.com</a></li>
                                </ul>                                
                            </div>
                        </div>
                        
                        <div class="col-sm-6">
                            <div class="ickanan pull-right">
                                <ul class="nav navbar-nav">
                                    <li><a href="#"><i class="fa fa-info"></i><?php echo $_SESSION['nama1']; ?></a></li>
                                    <li><a href="../../logout.php"><i class="fa fa-sign-out"></i>Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /Header Top -->
            
            <div class="header-middle">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="logo pull-left">
                                <a class="img-responsive" href=""><img src="../../images/home/logo.png" alt=""></a>
                            </div>
                        </div>
                        
                        <div class="col-sm-8">
                            <div class="shop-menu pull-right">
                                <ul class="nav navbar-nav">
                                    <li><a href="#"><i class="glyphicon glyphicon-user"></i> Account</a></li>
                                    <li><a href="#"><i class="glyphicon glyphicon-heart"></i> Wishlist</a></li>
                                    <li><a href="#"><i class="glyphicon glyphicon-credit-card"></i> Checkout</a></li>
                                    <?php
                                    $jum_barang = 0;
                                    if(isset($_SESSION['cart'])){
                                        foreach($_SESSION['cart'] as $name => $value){
                                            if($value > 0){
                                                $get = mysql_query("SELECT * FROM items WHERE id='$name'");
                                                $count = mysql_num_rows($get);
                                                while($get_row = mysql_fetch_array($get)){
                                                    $jum_barang += $count;
                                                    $tes = count($jum_barang);
                                                }
                                            }
                                        }
                                    }
                                    ?>
                                    <li class="dropdown">
                                        <a href="#" class="cart-box dropdown-toggle" data-toggle="dropdown" id="cart-info" title="View Cart">
                                            <i class="glyphicon glyphicon-shopping-cart"></i> 
                                            Cart <span class="itemCount">
                                                <?php
                                                echo $jum_barang;
                                                ?>
                                            </span>
                                        </a>
                                        <ul role="menu" class="sub-menu-2">
                                            <li><?php cart() ?></li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /Header Middle -->
            
            <div class="header-bottom"><!-- Header Bottom -->
                <div class="container">
                    <div class="row">
                        <div class="col-sm-9">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                    <span class="sr-only">Toggle Navigation</span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                            </div>
                            
                            <div class="main-menu pull-left">
                                <ul class="nav navbar-nav collapse navbar-collapse">
                                    <li><a href="index.php" class="active">Home</a></li>
                                    <li class="dropdown"><a href="#">Shop<span class="caret"></span></a>
                                        <ul role="menu" class="sub-menu">
                                            <li><a href="#">Products</a></li>
                                            <li><a href="#">Checkout</a></li>
                                            <li><a href="#">Cart</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="about.php">About</a></li>
                                    <li><a href="contact-us.php">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="col-sm-3">
                            <div class="input-group search-box">
                                <input type="text" placeholder="Search" class="form-control">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button">
                                        <span class="glyphicon glyphicon-search"></span>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /Header Bottom -->
        </header><!-- /Header -->
        
        <?php
        /*$userid = $_SESSION['ids'];
        $detail = "SELECT * FROM items WHERE item_id='IB0006'";
        $hasil  = mysqli_query($konek, $detail);
        while($r = mysqli_fetch_array($hasil)){
            $id_item    = $r['id'];
            $item_id    = $r['item_id'];
            $cover      = $r['cover'];
            $nm_item    = $r['nm_item'];
            $kategori   = $r['kategori'];;
            $brand      = $r['brand'];;
            $harga      = $r['harga'];;
            $deskripsi  = $r['deskripsi'];
            
            // User rating
            $query = "SELECT * FROM rating WHERE item_id=".$id_item." and userid=".$userid;
            $userresult = mysqli_query($konek, $query) or die(mysqli_error());
            $fetchRating = mysqli_fetch_array($userresult);
            $rating = $fetchRating['rating'];

            // get average
            $query = "SELECT ROUND(AVG(rating),1) as averageRating FROM rating WHERE item_id=".$id_item;
            $avgresult = mysqli_query($konek, $query) or die(mysqli_error());
            $fetchAverage = mysqli_fetch_array($avgresult);
            $averageRating = $fetchAverage['averageRating'];

            if($averageRating <= 0){
                $averageRating = "0.0";
            }*/
        ?>
        <form id="frm-cart" method="POST">
            <?php
            $userid = $_SESSION['ids'];
            $query = "SELECT * FROM items WHERE item_id='IB0006'";
            $result = mysqli_query($konek,$query);
            while($r = mysqli_fetch_array($result)){
                $id_item    = $r['id'];
                $item_id    = $r['item_id'];
                $cover      = $r['cover'];
                $nm_item    = $r['nm_item'];
                $kategori   = $r['kategori'];;
                $brand      = $r['brand'];;
                $harga      = $r['harga'];;
                $deskripsi  = $r['deskripsi'];
                //$link = $row['link'];

                // User rating
                $query = "SELECT * FROM rating WHERE item_id=".$id_item." and userid=".$userid;
                $userresult = mysqli_query($konek, $query) or die(mysqli_error());
                $fetchRating = mysqli_fetch_array($userresult);
                $rating = $fetchRating['rating'];

                // get average
                $query = "SELECT ROUND(AVG(rating),1) as averageRating FROM rating WHERE item_id=".$id_item;
                $avgresult = mysqli_query($konek, $query) or die(mysqli_error());
                $fetchAverage = mysqli_fetch_array($avgresult);
                $averageRating = $fetchAverage['averageRating'];

                if($averageRating <= 0){
                    $averageRating = "0.0";
                }
                ?>
            <!-- Chart Item -->
            <section id="cart-items">
                <div class="container">
                    <div class="breadcrumb-2">
                        <ol class="breadcrumb">
                            <li><a href="index.php">Home</a></li>
                            <li>Item</li>
                            <li class="active">Item Detail</li>
                        </ol>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <img src="../images/items/<?php echo $cover ?>" alt="" class="img-detail-items">
                        </div>
                        <!-- /.col-lg-8 -->
                        <div class="col-md-6">
                            <div class="product-detail">
                                <h2><?php echo $nm_item;?></h2><hr>
                                <table>
                                    <tbody>
                                        <tr>
                                            <td>Kategori</td>
                                            <td class="titikDua">:</td>
                                            <td colspan="3"><?php echo $kategori; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Merk</td>
                                            <td class="titikDua">:</td>
                                            <td colspan="3"><?php echo $brand; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Harga</td>
                                            <td class="titikDua">:</td>
                                            <td colspan="3" class="price">Rp.<?php echo $harga; ?>,-</td>
                                        </tr>
                                        <tr>
                                            <td>Rating</td>
                                            <td>:</td>
                                            <td class="rate-col">
                                                <p class="rating-item-readonly">
                                                    <input id="rating-input" name="rateItem" type="text" title="" value="<?php echo $averageRating; ?>" readonly=""/>
                                                </p>
                                            </td>
                                            <td class="num-rate"><span id="avgrating_<?php echo $id_item; ?>"><?php echo $averageRating; ?></span></td>
                                            <td class="btn-rate">
                                                <button type="button" class="btn btn-default btn-combo" data-target="#modalRating" data-toggle="modal">Rate</button>
                                            </td>
                                            <td>
                                                <div class="post-action text-center">
                                                    <!-- Rating -->
                                                    <select class="rating" id='rating_<?php echo $id_item; ?>' data-id='rating_<?php echo $id_item; ?>'>
                                                        <option value="1" >1</option>
                                                        <option value="2" >2</option>
                                                        <option value="3" >3</option>
                                                        <option value="4" >4</option>
                                                        <option value="5" >5</option>
                                                    </select>                                                
                                                    <!-- Set rating -->
                                                    <script type='text/javascript'>
                                                        $(document).ready(function(){
                                                            $('#rating_<?php echo $id_item; ?>').barrating('set',<?php echo $rating; ?>);
                                                        });
                                                    </script>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Deskripsi</td>
                                            <td class="titikDua">:</td>
                                            <td colspan="3"><p><?php echo $deskripsi; ?></p></td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <a href="item-detail.php?add-item=<?php echo $item_id ?>" class="btn btn-default add-to-cart">
                                                    <i class="fa fa-shopping-cart"></i>Add to Cart</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="choose">
                                <ul class="nav nav-pills nav-justified">
                                    <li><a href="#"><i class="fa fa-heart"></i>Add to Wishlist</a></li>
                                    <li><i class="fa fa-exclamation-circle"></i> ID: <?php echo $item_id; ?></li>
                                </ul>
                            </div>
                        </div>
                        <!-- /.col-md-4 -->
                    </div>

                </div><!-- /Container -->
            </section><!-- /Chart Item -->
            <?php } ?>
        </form>
        
        <!-- Modal Rating -->
        <div id="modalRating" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-size center-block" role="document">
                <!-- konten modal-->
                <div class="modal-content">                
                    <!-- heading modal -->
                    <div class="modal-header text-center">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h3 class="modal-title"><strong>Rating</strong></h3>
                    </div>

                    <!-- body modal -->
                    <div class="modal-body center-block">
                        <div>
                            <p class="rating-item-readonly">
                                
                            </p>
                        </div>
                    </div>

                    <!-- footer modal -->
                    <div class="modal-footer">
                        <div class="text-center forget">
                            <p>&COPY; Gaafisto</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <hr>
        <!-- Footer -->
        <footer id="footer">
            <div class="footer-top">
                <div class="container">
                    <div class="row">
                        <div class="socmed">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                            <a href="#"><i class="fa fa-google-plus"></i></a>
                        </div>                        
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="container text-center">
                    <div class="row">
                        <p class="pull-left">Copyright &copy; 2017 Gaafisto Inc. All rights reserved.</p>
                        <p class="pull-right">
                            Designed with <i class="glyphicon glyphicon-heart"></i> by 
                            <a href="#" target="_blank">Bobby H</a>
                        </p>
                    </div>
                </div>
            </div>            
        </footer>
    </body>
    <script type="text/javascript">
        $(document).ready(function (){
            var $inp = $('#rating-input');		
            //$inp.attr('value','4');			
            $inp.rating({
                min: 0,
                max: 5,
                step: 1,
                size: 'xxs',
                showClear: false,
                showCaption: false
            });
            /*$inp.on('rating.change', function () {
                alert('Nilai rating : '+$('#rating-input').val());
            });*/
        });
    </script>
</html>
