<?php require_once 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width">
        <title>Cart | Gaafisto</title>
        <link rel="stylesheet" href="css/star-rating.css" type="text/css">
        <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="css/style.css" type="text/css">
        <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
        <link rel="shortcut icon" href="images/favicon.ico">
        
        <script src="js/jquery-3.1.1.min.js" type="text/javascript"></script>
        <script src="js/star-rating.js" type="text/javascript"></script>
        <script src="js/bootstrap.js" type="text/javascript"></script>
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
                                    <li><a href="login.php"><i class="fa fa-sign-in"></i>Login</a></li>
                                    <li><a href="register.php"><i class="fa fa-user"></i>Sign Up</a></li>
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
                                <a class="img-responsive" href=""><img src="images/home/logo.png" alt=""></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /Header Middle -->
        </header><!-- /Header -->
        
        <form id="frm-cart" method="POST">
            <!-- Chart Item -->
            <section id="cart-items">
                <div class="container">
                    <div class="breadcrumb-2">
                        <ol class="breadcrumb">
                            <li><a href="index.php">Home</a></li>
                            <li class="active">Item Cart</li>
                        </ol>                    
                    </div>

                    <div class="table-responsive cart-info">
                        <table class="table table-condensed">
                            <thead>
                                <tr class="cart-menu">
                                    <td class="nomor">No.</td>
                                    <td class="image">Item</td>
                                    <td class="description"></td>
                                    <td class="price">Price</td>
                                    <td class="quantity">Quantity</td>
                                    <td class="total">Total</td>
                                    <td></td>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
				//MENAMPILKAN DETAIL KERANJANG BELANJA//
				$no = 1;
                                $pajak  = 2000;
                                $ongkir = 0;
                                $total = 0;
                                $subtotal = 0;
                                foreach($_SESSION['cart'] as $name => $value){
                                    if($value > 0){
                                        $get = mysql_query('SELECT * FROM items WHERE id='.mysql_real_escape_string((int)$name));
                                        while($get_row = mysql_fetch_array($get)){
                                            if($no % 2 == 0){
                                                $warna = "#EAEAEA";
                                            } else {
                                                $warna = "#F4F4F4";
                                            }
                                            $sub = $get_row['harga'] * $value;
				?>
                                <tr bgcolor="<?php echo $warna ?>">
                                    <td align="center"><h4><?php echo $no ?></h4></td>
                                    <td class="cart-product">
                                        <a href="#"><img class="img-cart" src="images/items/thumb_<?php echo $get_row['cover'] ?>" alt=""></a>
                                    </td>
                                    <td class="cart-description">
                                        <h4><a href="#"><?php echo $get_row['nm_item'] ?></a></h4>
                                        <p>ID : <?php echo $get_row['item_id'] ?></p>
                                    </td>
                                    <td class="cart-price">
                                        <p>Rp.<?php echo $get_row['harga'] ?>,-</p>
                                    </td>
                                    <td class="cart-quantity">
                                        <div class="cart-quantity-button">
                                            <a href="cart.php?remove=<?php echo $name ?>" class="cart-quantity-down"> - </a>
                                            <input class="cart-quantity-input" type="text" name="quantity" readonly value="<?php echo $value ?>" autocomplete="off" size="2">
                                            <a href="cart.php?add=<?php echo $name ?>" class="cart-quantity-up"> + </a>
                                        </div>
                                    </td>
                                    <td class="cart-total">
                                        <p class="cart-total-price">Rp.<?php echo $sub ?>,-</p>
                                    </td>
                                    <td class="cart-delete">
                                        <a href="cart.php?delete=<?php echo $name ?>" class="cart-quantity-delete" onclick="return confirm('Anda Yakin?')">
                                            <i class="fa fa-times"></i></a>
                                    </td>
                                </tr>
                                <?php
                                            $no++;
                                        }
                                        $subtotal += $sub;
                                        $total = $subtotal+$ongkir+$pajak;
                                    }
                                }
                                if($subtotal == 0){
                                ?>
                                <tr>
                                    <td colspan="7" align="center"><h4>Keranjang belanja masih kosong!</h4></td>
                                </tr></table>
                        
                                <div align="right" class="button-shop">
                                    <a href="index.php" class="btn btn-default update">&laquo; Lanjutkan Belanja</a>
                                </div>
                        
                                
                                <?php
                                } else {
                                ?>
                                    <tr style="background-color: #DDD;">
                                        <td colspan="4"></td>
                                        <td align="left"><b>Total :</b></td>
                                        <td align="left"><b>Rp. <?php echo $subtotal ?></b></td>
                                        <td></td></table>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="do-action" class="row">
                        <div class="col-sm-6"></div>
                        <div class="col-sm-6">
                            <div class="total-area">
                                <ul>
                                    <li>Cart Sub Total <span>Rp.<?php echo $subtotal ?></span></li>
                                    <li>Pajak <span>Rp.2000</span></li>
                                    <li>Biaya Pengiriman <span>Free</span></li>
                                    <li>Total <span>Rp.<?php echo $total ?></span></li>
                                </ul>
                                <a href="index.php" class="btn btn-default update">&laquo; Lanjutkan Belanja</a>
                                <a href="#" class="btn btn-default check-out" data-target="#modalLogin" data-toggle="modal">Checkout &raquo;</a>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div><!-- /Container -->
            </section><!-- /Chart Item -->
                        
            <?php
            if(isset($_GET['add'])){
                $qt = mysql_query('SELECT id, stok FROM items WHERE id='.mysql_real_escape_string((int)$_GET['add']));
                while($qt_row = mysql_fetch_array($qt)){
                    if($qt_row['stok'] != $_SESSION['cart'][$_GET['add']]){
                        $_SESSION['cart'][$_GET['add']]+='1';
                        header("Location: cart.php");
                    } else {
                        echo '<script language="javascript">alert("Stok barang tidak mencukupi"); document.location="cart.php";</script>';
                    }
                }
            }

            // Menghapus jumlah produk yang akan dibeli
            if(isset($_GET['remove'])){
                $_SESSION['cart'][$_GET['remove']]--;
                header("Location: cart.php");
            }

            // Menghapus semua produk yang akan dibeli
            if(isset($_GET['delete'])){
                $_SESSION['cart'][$_GET['delete']]='0';
                header("Location: cart.php");
            }
            
            ?>            
        </form>
        
        <!-- Modal Login -->
        <div id="modalLogin" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog center-block modal-size" role="document">
                <!-- konten modal-->
                <div class="modal-content">                
                    <!-- heading modal -->
                    <div class="modal-header text-center">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h3 class="modal-title"><strong>Please, Login First</strong></h3>
                    </div>

                    <!-- body modal -->
                    <div class="modal-body center-block ">
                        <form id="frm01" name="form1" method="POST" action="check-login.php">
                            <div class="form-group">
                                Username
                                <input class="form-control" type="text" placeholder="Username" required="" id="username" name="userid" autocomplete="off">
                            </div>

                            <div class="form-group">
                                Password
                                <input class="form-control" type="password" placeholder="Password" required="" id="password" name="passwd">
                            </div>
                            <button class="btn btn-lg btn-block btn-primary" type="submit">Login</button>
                        </form>

                        <div class="text-center">
                            <a href="register.php">Already have account?</a>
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
</html>