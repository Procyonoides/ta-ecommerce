<?php 
include 'config/koneksi.php';
include './aksi_tambahCart.php';
error_reporting(0);
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Item Detail | Gaafisto</title>
        <?php require './head.php'; ?>
    </head>
    <body>
        <?php require './header.php'; ?>
        
        <?php
        $detail = "SELECT * FROM items WHERE item_id='$_GET[id]'";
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

            // get average
            $query = "SELECT ROUND(AVG(rating),1) as averageRating FROM rating WHERE item_id=".$id_item;
            $avgresult = mysqli_query($konek, $query) or die(mysqli_error());
            $fetchAverage = mysqli_fetch_array($avgresult);
            $averageRating = $fetchAverage['averageRating'];

            if($averageRating <= 0){
                $averageRating = "0.0";
            }
        ?>
        <form id="frm-cart" method="POST">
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
                            <img src="./images/items/<?php echo $cover ?>" alt="" class="img-detail-items">
                        </div>
                        <!-- /.col-lg-8 -->
                        <div class="col-md-6">
                            <div class="product-detail">
                                <h2><?php echo $nm_item;?></h2><hr>
                                <table>
                                    <tbody>
                                        <tr>
                                            <td width="125px">Kategori</td>
                                            <td class="titikDua">:</td>
                                            <td colspan="3"><?php echo $kategori; ?></td>
                                            <input name="kategori" type="text" hidden="" value="<?php echo $kategori; ?>">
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
                                            <td colspan="2" class="num-rate"><span id="avgrating_<?php echo $id_item; ?>"><?php echo $averageRating; ?></span></td>
                                            
                                        </tr>
                                        <tr>
                                            <td>Deskripsi</td>
                                            <td class="titikDua">:</td>
                                            <td colspan="3"><p><?php echo $deskripsi; ?></p></td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <a href="item-detail.php?add-item=<?php echo $id_item ?>" class="btn btn-default add-to-cart">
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
        </form>
        <?php } ?>
        
        <?php require './footer.php'; ?>
    </body>
    <script type="text/javascript">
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
            $inp.on('rating.change', function () {
                alert('Nilai rating : '+$('#rating-input').val());
            });
        });
    </script>
</html>
