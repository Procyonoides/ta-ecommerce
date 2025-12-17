<?php 
include './config/fungsi.php';
include './config/koneksi.php';
include './aksi_tambahCart.php';
error_reporting(0);
session_start();

?>
<!DOCTYPE html>
<html>
    <head>
        <title>Home | Gaafisto</title>
        <?php require './head.php'; ?>
    </head>
    <body>
        <?php require './header.php'; ?>
        <form class="form-item">
            <!-- Content -->
            <div id="content">
                <!-- Slider -->
                <section id="slider">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-12">
                                <div id="slider-carousel" class="carousel slide" data-ride="carousel">
                                    <ol class="carousel-indicators">
                                        <li data-target="#slider-carousel" data-slide-to="0" class="active"></li>
                                        <li data-target="#slider-carousel" data-slide-to="1"></li>
                                        <li data-target="#slider-carousel" data-slide-to="2"></li>
                                    </ol>

                                    <?php
                                    /* Slider 1*/
                                    $query1 = "SELECT * FROM slider WHERE id_slider=0";
                                    $hasil1  = mysqli_query($konek, $query1);
                                    while($r1 = mysqli_fetch_array($hasil1)){
                                        $title1      = $r1['nama_slider'];
                                        $deskripsi1  = $r1['deskripsi_slider'];
                                        $foto1       = $r1['foto_slider'];
                                    }
                                    
                                    /* Slider 2*/
                                    $query2 = "SELECT * FROM slider WHERE id_slider=1";
                                    $hasil2  = mysqli_query($konek, $query2);
                                    while($r2 = mysqli_fetch_array($hasil2)){
                                        $title2      = $r2['nama_slider'];
                                        $deskripsi2  = $r2['deskripsi_slider'];
                                        $foto2       = $r2['foto_slider'];
                                    }
                                    
                                    /* Slider 3*/
                                    $query3 = "SELECT * FROM slider WHERE id_slider=2";
                                    $hasil3  = mysqli_query($konek, $query3);
                                    while($r3 = mysqli_fetch_array($hasil3)){
                                        $title3      = $r3['nama_slider'];
                                        $deskripsi3  = $r3['deskripsi_slider'];
                                        $foto3       = $r3['foto_slider'];
                                    }
                                    ?>
                                    <!-- deklarasi carousel -->
                                    <div class="carousel-inner">
                                        <div class="item active">
                                            <div class="col-sm-6">
                                                <h1><?php echo $title1 ?></h1>
                                                <h4><b>Gaafisto Toy Store</b></h4>
                                                <p><?php echo $deskripsi1 ?></p>
                                                <!--<button type="button" class="btn btn-warning">Get it now</button>-->
                                            </div>

                                            <div class="col-sm-6">
                                                <img src="./images/<?php echo $foto1 ?>" class="gbr-slide img-responsive" alt="">
                                            </div>
                                        </div>

                                        <div class="item">
                                            <div class="col-sm-6">
                                                <h1><?php echo $title2 ?></h1>
                                                <h4><b>Gaafisto Toy Store</b></h4>
                                                <p><?php echo $deskripsi2 ?></p>                                      
                                            </div>

                                            <div class="col-sm-6">
                                                <img src="./images/<?php echo $foto2 ?>" class="gbr-slide img-responsive" alt="">
                                            </div>
                                        </div>

                                        <div class="item">
                                            <div class="col-sm-6">
                                                <h1><?php echo $title3 ?></h1>
                                                <h4><b>Gaafisto Toy Store</b></h4>
                                                <p><?php echo $deskripsi3 ?></p>                                       
                                            </div>

                                            <div class="col-sm-6">
                                                <img src="./images/<?php echo $foto3 ?>" class="gbr-slide img-responsive" alt="">
                                            </div>
                                        </div>                                
                                    </div>

                                    <a href="#slider-carousel" class="left control-carousel" role="button" data-slide="prev">
                                        <span class="fa fa-angle-left" aria-hidden="true"></span>
                                        <span class="sr-only">Previous</span>
                                    </a>
                                    <a href="#slider-carousel" class="right control-carousel" role="button" data-slide="next">
                                        <span class="fa fa-angle-right" aria-hidden="true"></span>
                                        <span class="sr-only">Next</span>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </section><!-- /Slider -->        

                <!-- Page Content -->        
                <div class="container">
                    <div class="row">
                        <div class="col-sm-3">
                            <?php require_once './left-sidebar.php'; ?>
                        </div>

                        <div class="col-sm-9 padding-right">
                            <!-- Features Items -->
                            <div class="features-items">
                                <h2 class="title text-center">Item Lists</h2>
                                <?php
                                $batas = 6;
                                $halaman = @$_GET['halaman'];
                                if(empty($halaman)){
                                    $posisi = 0;
                                    $halaman = 1;
                                }
                                else {
                                    $posisi = ($halaman-1)*$batas;
                                }
                                
                                $detail = "SELECT * FROM items ORDER BY id DESC LIMIT $posisi, $batas";
                                $hasil  = mysqli_query($konek, $detail);
                                $no = $posisi+1;
                                while($r = mysqli_fetch_array($hasil)){
                                    $id_item    = $r['id'];
                                    $item_id    = $r['item_id'];
                                    $cover      = $r['cover'];
                                    $nm_item    = $r['nm_item'];
                                    $kategori   = $r['kategori'];
                                    $brand      = $r['brand'];
                                    $harga      = $r['harga'];
                                    $stok       = $r['stok'];

                                    // get average
                                    $query = "SELECT ROUND(AVG(rating),1) as averageRating FROM rating WHERE item_id=".$id_item;
                                    $avgresult = mysqli_query($konek, $query) or die(mysqli_error());
                                    $fetchAverage = mysqli_fetch_array($avgresult);
                                    $averageRating = $fetchAverage['averageRating'];

                                    if($averageRating <= 0){
                                        $averageRating = "0.0";
                                    }
                                    /*$sql = mysql_query("SELECT * FROM items ORDER BY id DESC");
                                    if(mysql_num_rows($sql) == 0){
                                        echo "Tidak ada produk!";
                                    }else{
                                        while($row = mysql_fetch_assoc($sql)){*/
                                ?>
                                <div class="col-sm-4">
                                    <div class="product-image-wrapper">
                                        <div class="single-products">
                                            <div class="product-info text-center">
                                                <img class="img-items" src="images/items/<?php echo $cover;?>" alt=""/>
                                                <h2 style="height: 60px; border: 1px solid transparent;">
                                                    <a href="item-detail.php?id=<?php echo $item_id;?>" id="item-detail">
                                                    <?php echo $nm_item;?></a></h2>
                                                <p><?php echo formatRupiah($harga);?></p>
                                                <a href="index.php?add=<?php echo $id_item ?>" class="add btn btn-default add-to-cart">
                                                    <i class="fa fa-shopping-cart"></i> Add to Cart
                                                </a>                                                
                                                <p class="rating-item-readonly">
                                                    <input class="rating2" id="rating-input" name="rateItem" type="text" title="" value="<?php echo $averageRating; ?>" readonly=""/>
                                                </p>
                                            </div>

                                            <div class="choose">
                                                <ul class="nav nav-pills nav-justified">
                                                    <input name="item-code" type="hidden" value="<?php echo $id_item ?>">
                                                    <li><a href="#"><i class="fa fa-heart"></i>Add to Wishlist</a></li>
                                                    <li><i class="fa fa-exclamation-circle"></i> Stok: <?php echo $stok ?></li>
                                                </ul>
                                            </div>                                        
                                        </div>
                                    </div>
                                </div>
                                <?php $no++; }//}} ?>                                
                            </div>
                            
                            <div class="paging-navigation">
                                <?php
                                $queryn = mysqli_query($konek, "SELECT * FROM items");
                                $jmldata = mysqli_num_rows($queryn);
                                $jmlhalaman = ceil($jmldata/$batas);
                                $file = $_SERVER['PHP_SELF'];

                                echo "<div class=\"paging\">";
                                if($halaman>1){
                                    $prev = $halaman-1;
                                    echo "<span class=\"prevnext\">"
                                    . "<a href=\"$file?halaman=$prev\">&LeftTriangle;Prev</a></span>";
                                }
                                else{
                                    echo "<span class=disabled>&LeftTriangle;Prev</span>";
                                }

                                //tampil link halaman 1, 2, 3...
                                for($i=1; $i<=$jmlhalaman; $i++)
                                if($i != $halaman){
                                    echo "<a href=\"$file?halaman=$i\">$i</a>";
                                }
                                else{
                                    echo "<span class=\"current\">$i</span>";
                                }

                                //link ke halaman berikutnya (Next)
                                if($halaman < $jmlhalaman){
                                    $next = $halaman+1;
                                    echo "<span class=\"prevnect\">"
                                    . "<a href=\"$file?halaman=$next\">Next&RightTriangle;</a></span>";
                                }
                                else{
                                    echo "<span class=\"disabled\">Next&RightTriangle;</span>";
                                }
                                echo "</div>";
                                ?>
                            </div>

                            <!-- Category Tab -->
                            <div class="category-tab">
                                <div class="col-sm-12">
                                    <ul class="nav nav-tabs">
                                        <li class="active"><a href="#1cat" data-toggle="tab">Action Figures</a></li>
                                        <li><a href="#2cat" data-toggle="tab">Building Sets & Blocks</a></li>
                                        <li><a href="#3cat" data-toggle="tab">Model Kit</a></li>
                                        <li><a href="#4cat" data-toggle="tab">Video Games</a></li>
                                    </ul>
                                </div>

                                <div class="tab-content">
                                    <?php 
                                    $detaila = "SELECT * FROM items WHERE kategori='Action Figures'";
                                    $hasila  = mysqli_query($konek, $detaila);
                                    while($rowa = mysqli_fetch_array($hasila)){
                                        $id_itema    = $rowa['id'];
                                        $item_ida    = $rowa['item_id'];
                                        $covera      = $rowa['cover'];
                                        $nm_itema    = $rowa['nm_item'];
                                        $kategoria   = $rowa['kategori'];
                                        $branda      = $rowa['brand'];
                                        $hargaa      = $rowa['harga'];
                                        $stoka       = $rowa['stok'];
                                        $deskripsia  = $rowa['deskripsi'];
                                     ?>
                                    <div class="tab-pane fade active in" id="1cat">
                                        <div class="col-sm-3">
                                            <div class="product-image-wrapper">
                                                <div class="single-products">
                                                    <div class="product-info text-center">
                                                        <img class="img-tabc" src="images/items/<?php echo $covera ?>"/>
                                                        <h4 class="h4-title"><a href="item-detail.php?id=<?php echo $item_ida;?>">
                                                            <?php echo $nm_itema ?></a></h4>
                                                        <p><?php echo formatRupiah($hargaa) ?></p>
                                                        <a href="index.php?add=<?php echo $id_itema ?>" class="add btn btn-default add-to-cart">
                                                            <i class="fa fa-shopping-cart"></i> Add to Cart
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>

                                    <?php 
                                    $detailb = "SELECT * FROM items WHERE kategori='Building Sets & Blocks'";
                                    $hasilb2  = mysqli_query($konek, $detailb);
                                    while($rowb = mysqli_fetch_array($hasilb2)){
                                        $id_itemb    = $rowb['id'];
                                        $item_idb    = $rowb['item_id'];
                                        $coverb      = $rowb['cover'];
                                        $nm_itemb    = $rowb['nm_item'];
                                        $kategorib   = $rowb['kategori'];
                                        $brandb      = $rowb['brand'];
                                        $hargab      = $rowb['harga'];
                                        $stokb       = $rowb['stok'];
                                        $deskripsib  = $rowb['deskripsi'];
                                     ?>
                                    <div class="tab-pane fade" id="2cat">
                                        <div class="col-sm-3">
                                            <div class="product-image-wrapper">
                                                <div class="single-products">
                                                    <div class="product-info text-center">
                                                        <img class="img-tabc" src="images/items/<?php echo $coverb ?>"/>
                                                        <h4 class="h4-title"><a href="item-detail.php?id=<?php echo $item_idb;?>">
                                                            <?php echo $nm_itemb ?></a></h4>
                                                        <p><?php echo formatRupiah($hargab) ?></p>
                                                        <a href="index.php?add=<?php echo $id_itemb ?>" class="add btn btn-default add-to-cart">
                                                            <i class="fa fa-shopping-cart"></i> Add to Cart
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>

                                    <?php 
                                    $detailc = "SELECT * FROM items WHERE kategori='Model Kit'";
                                    $hasilc  = mysqli_query($konek, $detailc);
                                    while($rowc = mysqli_fetch_array($hasilc)){
                                        $id_itemc    = $rowc['id'];
                                        $item_idc    = $rowc['item_id'];
                                        $coverc      = $rowc['cover'];
                                        $nm_itemc    = $rowc['nm_item'];
                                        $kategoric   = $rowc['kategori'];
                                        $brandc      = $rowc['brand'];
                                        $hargac      = $rowc['harga'];
                                        $stokc       = $rowc['stok'];
                                        $deskripsic  = $rowc['deskripsi'];
                                     ?>
                                    <div class="tab-pane fade" id="3cat">
                                        <div class="col-sm-3">
                                            <div class="product-image-wrapper">
                                                <div class="single-products">
                                                    <div class="product-info text-center">
                                                        <img class="img-tabc" src="images/items/<?php echo $coverc ?>"/>
                                                        <h4 class="h4-title"><a href="item-detail.php?id=<?php echo $item_idc;?>">
                                                            <?php echo $nm_itemc ?></a></h4>
                                                        <p><?php echo formatRupiah($hargac) ?></p>
                                                        <a href="index.php?add=<?php echo $id_itemc ?>" class="add btn btn-default add-to-cart">
                                                            <i class="fa fa-shopping-cart"></i> Add to Cart
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>

                                    <?php 
                                    $detaild = "SELECT * FROM items WHERE kategori='Video Games'";
                                    $hasild  = mysqli_query($konek, $detaild);
                                    while($rowd = mysqli_fetch_array($hasild)){
                                        $id_itemd    = $rowd['id'];
                                        $item_idd    = $rowd['item_id'];
                                        $coverd      = $rowd['cover'];
                                        $nm_itemd    = $rowd['nm_item'];
                                        $kategorid   = $rowd['kategori'];
                                        $brandd      = $rowd['brand'];
                                        $hargad      = $rowd['harga'];
                                        $stokd       = $rowd['stok'];
                                        $deskripsid  = $rowd['deskripsi'];
                                     ?>
                                    <div class="tab-pane fade" id="4cat">
                                        <div class="col-sm-3">
                                            <div class="product-image-wrapper">
                                                <div class="single-products">
                                                    <div class="product-info text-center">
                                                        <img class="img-tabc" src="images/items/<?php echo $coverd ?>"/>
                                                        <h4 class="h4-title"><a href="item-detail.php?id=<?php echo $item_idd;?>">
                                                            <?php echo $nm_itemd ?></a></h4>
                                                        <p><?php echo formatRupiah($hargad) ?></p>
                                                        <a href="index.php?add=<?php echo $id_itemd ?>" class="add btn btn-default add-to-cart">
                                                            <i class="fa fa-shopping-cart"></i> Add to Cart
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>

                                </div>
                            </div><!-- /Category Tab -->

                            <!-- Recommended Item -->
                            <div class="recommended-items">
                                <h2 class="title text-center">Recommended Items</h2>
                                <div id="recommended-item-carousel" class="carousel slide" data-ride="carousel">
                                    <div class="carousel-inner">
                                        <?php
                                        $no=1;
                                        $query5 = "SELECT * FROM dataitems, items WHERE avg_rate>='3' AND dataitems.item_id=items.id";
                                        $hasil5  = mysqli_query($konek, $query5);
                                        while($row5 = mysqli_fetch_array($hasil5)){
                                            $id_item5       = $row5['id'];
                                            $item_id5       = $row5['item_id'];
                                            $nm_item5       = $row5['nm_item'];
                                            $cover5         = $row5['cover'];
                                            $harga5         = $row5['harga'];
                                        ?>
                                        <div class="<?php if($no<4){echo"item active";}else{echo"item";} ?>">
                                            <div class="col-sm-4">
                                                <div class="product-image-wrapper">
                                                    <div class="single-products">
                                                        <div class="product-info text-center">
                                                            <img class="img-items" src="images/items/<?php echo $cover5 ?>" alt=""/>
                                                            <h2 class="h2-title"><a href="item-detail.php?id=<?php echo $item_id5;?>">
                                                                <?php echo $nm_item5 ?></a></h2>
                                                            <p><?php echo formatRupiah($harga5) ?></p>
                                                            <a href="index.php?add=<?php echo $id_item5 ?>" class="btn btn-default add-to-cart">
                                                                <i class="fa fa-shopping-cart"></i> Add to Cart
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        $no++;
                                        }
                                        ?>

                                    </div>
                                    <a href="#recommended-item-carousel" class="left recommended-item-control" data-slide="prev">
                                        <i class="fa fa-angle-left"></i>
                                    </a>
                                    <a href="#recommended-item-carousel" class="right recommended-item-control" data-slide="next">
                                        <i class="fa fa-angle-right"></i>
                                    </a>
                                </div>
                            </div><!-- /Recommended Item -->

                        </div>
                    </div>
                </div><!-- /Page Content -->
            </div>
        </form>
        
        <?php require './footer.php'; ?>
    </body>
</html>
