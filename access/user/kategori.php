<?php 
include './access.php'; 
include '../../config/fungsi.php';
include '../../config/koneksi.php';
include './aksi_tambahCart.php';
error_reporting(0);
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Category | Gaafisto</title>
        <?php require './head.php'; ?>
    </head>
    <body>
        <?php require './header.php'; ?>
        <form class="form-item">
            <!-- Content -->
            <div id="content">

                <!-- Page Content -->        
                <div class="container">
                    <div class="breadcrumb-2">
                        <ol class="breadcrumb">
                            <li><a href="index.php">Home</a></li>
                            <li class="active">Category</li>
                        </ol>
                    </div>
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
                                
                                $detail = "SELECT * FROM items WHERE kategori='$_GET[category]' ORDER BY id DESC LIMIT $posisi, $batas";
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
                                                <img class="img-items" src="../../images/items/<?php echo $cover;?>" alt=""/>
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
                                $queryn = mysqli_query($konek, "SELECT * FROM items WHERE kategori='$_GET[category]'");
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
                                        <div class="item <?php if($no<4){echo"active";}else{echo"";} ?>">
                                            <div class="col-sm-4">
                                                <div class="product-image-wrapper">
                                                    <div class="single-products">
                                                        <div class="product-info text-center">
                                                            <span><?php echo $no ?></span>
                                                            <img class="img-items" src="../../images/items/<?php echo $cover5 ?>" alt=""/>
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
    <script type="text/javascript">
        //kosong
    </script>
</html>
