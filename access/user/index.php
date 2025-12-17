<?php 
include './access.php'; 
include '../../config/fungsi.php';
include '../../config/koneksi.php';
include './aksi_tambahCart.php';
include './recommendation.php';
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
                                                <img src="../../images/<?php echo $foto1 ?>" class="gbr-slide img-responsive" alt="">
                                            </div>
                                        </div>

                                        <div class="item">
                                            <div class="col-sm-6">
                                                <h1><?php echo $title2 ?></h1>
                                                <h4><b>Gaafisto Toy Store</b></h4>
                                                <p><?php echo $deskripsi2 ?></p>                                      
                                            </div>

                                            <div class="col-sm-6">
                                                <img src="../../images/<?php echo $foto2 ?>" class="gbr-slide img-responsive" alt="">
                                            </div>
                                        </div>

                                        <div class="item">
                                            <div class="col-sm-6">
                                                <h1><?php echo $title3 ?></h1>
                                                <h4><b>Gaafisto Toy Store</b></h4>
                                                <p><?php echo $deskripsi3 ?></p>                                       
                                            </div>

                                            <div class="col-sm-6">
                                                <img src="../../images/<?php echo $foto3 ?>" class="gbr-slide img-responsive" alt="">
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
                            <?php require './left-sidebar.php'; ?>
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
                                while($row = mysqli_fetch_array($hasil)){
                                    $id_item    = $row['id'];
                                    $item_id    = $row['item_id'];
                                    $cover      = $row['cover'];
                                    $nm_item    = $row['nm_item'];
                                    $kategori   = $row['kategori'];
                                    $brand      = $row['brand'];
                                    $harga      = $row['harga'];
                                    $stok       = $row['stok'];
                                    $deskripsi  = $row['deskripsi'];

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
                                    while($row = mysql_fetch_array($sql)){*/
                                ?>
                                <div class="col-sm-4">
                                    <div class="product-image-wrapper">
                                        <div class="single-products">
                                            <div class="product-info text-center">
                                                <img class="img-items" src="../../images/items/<?php echo $cover;?>" alt=""/>
                                                <h2 style="height: 60px; border: 1px solid transparent;">
                                                    <a href="item-detail.php?id=<?php echo $item_id;?>" id="item-detail">
                                                    <?php echo $nm_item;?></a></h2>
                                                <p>Rp.<?php echo $harga;?>,-</p>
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
                                                    <li><i class="fa fa-exclamation-circle"></i> Stok: <?php echo $stok;?></li>
                                                </ul>
                                            </div>                                        
                                        </div>
                                    </div>
                                </div>
                                <?php }//}} ?>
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
                                                        <img class="img-tabc" src="../../images/items/<?php echo $covera ?>"/>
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
                                    $hasilb  = mysqli_query($konek, $detailb);
                                    while($rowb = mysqli_fetch_array($hasilb)){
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
                                                        <img class="img-tabc" src="../../images/items/<?php echo $coverb ?>"/>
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
                                                        <img class="img-tabc" src="../../images/items/<?php echo $coverc ?>"/>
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
                                                        <img class="img-tabc" src="../../images/items/<?php echo $coverd ?>"/>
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
                                        <?php recommender(); ?>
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
    <script type="text/javascript">
        /*$(document).ready(function (){
            var $inp = $('.rating');
            //$inp.attr('value','4');
            $inp.rating({
                min: 0,
                max: 5,
                step: 0.1,
                size: 'xs',
                showClear: false,
                showCaption: false,
                readonly: true
            });
            /*$inp.on('rating.change', function () {
                alert('Nilai rating : '+$('#rating-input').val());
            });
        });*/
        /*$(document).ready(function (){
            $('#cart').click(function (event){
                event.preventDefault();
                $.ajax({
                    url: 'cart.php',
                    type: 'GET',
                    dataType: 'html',
                    data: '',
                    success: function (data) {
                        $('#content').html(data);
                        console.log('Success');
                    },
                    error: function (){
                        console.log('Error!');
                    }
                });//End Ajax
            });//end input films (event click)
        });//end document ready*/
    
        /*$(document).ready(function(){
            $(".form-item").submit(function(e){
                var form_data = $(this).serialize();
                var button_content = $(this).find('button[type=submit]');
                button_content.html('Adding...'); //Loading button text 
                $.ajax({ //request ajax ke cart_process.php
                    url: "aksi_tambahCart.php",
                    type: "POST",
                    dataType:"json", 
                    data: form_data
                }).done(function(data){ //Jika Ajax berhasil
                    $("#cart-info").html(data.items); //total items di cart-info element
                    button_content.html('Add to Cart'); //
                    alert("Item telah dimasukan ke keranjang belanja anda"); 
                    if($(".shopping-cart-box").css("display") == "block"){
                        $(".cart-box").trigger( "click" ); 
                    }
                });
                e.preventDefault();
            });
        });*/
    </script>
</html>
