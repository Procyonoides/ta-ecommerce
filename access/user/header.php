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
                            <li><a href="account.php"><i class="fa fa-info"></i><?php echo $_SESSION['nama1']; ?></a></li>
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
                            <li><a href="account.php"><i class="glyphicon glyphicon-user"></i> Account</a></li>
                            <li><a href="#"><i class="glyphicon glyphicon-heart"></i> Wishlist</a></li>
                            <li><a href="tagihan.php"><i class="glyphicon glyphicon-credit-card"></i> Bills</a></li>
                            <?php
                            $jum_barang = 0;
                            if(isset($_SESSION['cart'])){
                                foreach($_SESSION['cart'] as $name => $value){
                                    if($value > 0){
                                        $get = mysql_query("SELECT * FROM items WHERE id='$name'");
                                        $count = mysql_num_rows($get);
                                        while($get_row = mysql_fetch_array($get)){
                                            $jum_barang += $count;
                                        }
                                    }
                                }
                            }
                            ?>
                            <li class="dropdown">
                                <a href="cart.php" class="cart-box dropdown-toggle" data-toggle="dropdown" id="cart-info" title="View Cart">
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
                            <li class="active"><a href="index.php">Home</a></li>
                            <li><a href="about.php">About</a></li>
                            <li><a href="contact-us.php">Messages</a></li>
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