<?php 
include './access.php'; 
include '../../config/koneksi.php';
include '../../config/tanggal.php';
include './aksi_tambahCart.php';
error_reporting(0);
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Checkout | Gaafisto</title>
        <?php require './head.php'; ?>
        <style>
            #kab_box{display:none;}
        </style>
        <script type="text/javascript" src="ajax_daerah.js"></script>
    </head>
    <body>
        <?php require './header.php'; ?>
        
        <!-- Content -->
        <div id="content">
            <!-- Page Content -->        
            <div class="container">
                <div class="breadcrumb-2">
                    <ol class="breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="cart.php">Cart</a></li>
                        <li class="active">Checkout</li>
                    </ol>
                </div>
                <div class="row">
                    <section id="cart-items">
                        <!-- Content -->
                        <div id="page-wrapper">
                            <div class="col-lg-12">
                                <form name="form01" method="POST" action="aksi_checkout.php">
                                    <div class="panel panel-primary">
                                        <div class="panel-heading">
                                            Data Pembeli
                                        </div>
                                        <?php
                                            $userid = $_SESSION['ids'];
                                            $query = "SELECT * FROM users WHERE id_user='$userid'";
                                            $hasil  = mysqli_query($konek, $query);
                                            while($r = mysqli_fetch_array($hasil)){
                                                $nm_depan       = $r['first_name'];
                                                $nm_belakang    = $r['last_name'];
                                            }
                                        ?>
                                        <div class="panel-body">
                                            <table class="table-checkout">
                                                <tr>
                                                    <td>Nama Pembeli</td>
                                                    <td>:</td>
                                                    <td colspan="4"><label name="name"><?php echo $nm_depan; ?> <?php echo $nm_belakang; ?></label></td>
                                                </tr>

                                                <tr>
                                                    <td>Telepon</td>
                                                    <td>:</td>
                                                    <td colspan="4"><input type="text" name="telepon" required=""></td>
                                                </tr>

                                                <tr>
                                                    <td>Provinsi</td>
                                                    <td>:</td>
                                                    <td colspan="4">
                                                        <select class="form-control" name="prop" id="prop" onchange="ajaxkota(this.value), document.getElementById('ongkir').value = ship[this.value], hitung();">
                                                            <option></option>
                                                            <?php 
                                                                $result = mysql_query("SELECT * FROM shipping ORDER BY wilayah");
                                                                $jsArray = "var ship = new Array();\n";
                                                                while ($row = mysql_fetch_array($result)) {
                                                                    echo '<option value="'.$row['id_shipping'].'">'.$row['wilayah'].'</option>';
                                                                    $jsArray .= "ship['".$row['id_shipping']."'] = '".addslashes($row['biaya'])."';\n";
                                                                }
                                                            /*$qp = mysql_query("SELECT * FROM shipping ORDER BY wilayah");
                                                            while($r = mysql_fetch_assoc($qp)){
                                                                echo"<option value=".$r['id_shipping'].">".$r['wilayah']."</option>";
                                                            }*/
                                                            ?>
                                                        </select>
                                                    </td>                                                    
                                                    <!-- <td colspan="4"><input type="text" name="provinsi" required=""></td> -->
                                                </tr>
                                                
                                                <tr id="kab_box">
                                                    <td>Kabupaten/Kota</td>
                                                    <td>:</td>
                                                    <td colspan="4">
                                                        <select class="form-control" name="kota" id="kota" >
                                                            <option value="">Pilih Kota</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                
                                                <tr>
                                                    <td>Alamat</td>
                                                    <td>:</td>
                                                    <td colspan="4"><textarea rows="5" cols="40" name="address" required=""></textarea></td>
                                                </tr>
                                                
                                                <tr>
                                                    <td>Kode Pos</td>
                                                    <td>:</td>
                                                    <td colspan="4"><input type="text" name="kodepos" required=""></td>
                                                </tr>

                                                <tr>
                                                    <td style="background-color: #FFF; height: 20px;" colspan="6"></td>
                                                </tr>

                                                <th style="text-align: center; width: 100px;">No.</th>
                                                <th style="text-align: center;">Item</th>
                                                <th></th>
                                                <th>Price</th>
                                                <th width="120px">Quantity</th>
                                                <th>Total</th>
                                                <tr>
                                                    <?php
                                                    //MENAMPILKAN DETAIL KERANJANG BELANJA//
                                                    $no = 1;
                                                    $pajak  = 0;                                                
                                                    $total = 0;
                                                    $subtotal = 0;
                                                    $jml = 0;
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
                                                                $jml += $value;
                                                    ?>
                                                    <td align="center"><h4><?php echo $no ?></h4></td>
                                                    <td class="cart-product">
                                                        <a href="#"><img class="img-cart" src="../../images/items/thumb_<?php echo $get_row['cover'] ?>" alt=""></a>
                                                    </td>
                                                    <td class="cart-description" style="padding-left: 40px;">
                                                        <h4><strong><?php echo $get_row['nm_item'] ?></strong></h4>
                                                        <p>ID : <?php echo $get_row['item_id'] ?></p>
                                                        <input name="id_item" value="<?php echo $get_row['id'] ?>" hidden=""/>
                                                        <input name="id_user" value="<?php echo $userid ?>" hidden=""/>
                                                    </td>
                                                    <td class="cart-price">
                                                        <p>Rp.<?php echo $get_row['harga'] ?>,-</p>
                                                    </td>
                                                    <td class="cart-quantity">
                                                        <span><input class="input-tb-item" name="jumlah" type="text" readonly="" value="<?php echo $value ?>"></span>
                                                    </td>
                                                    <td class="cart-total">
                                                        <p class="cart-total-price">Rp.<?php echo $sub ?>,-</p>
                                                    </td>
                                                </tr>
                                                <?php
                                                            $no++;
                                                        }
                                                        $subtotal += $sub;
                                                        $pajak += $subtotal*(1/100);
                                                        $total = $subtotal+$pajak;
                                                    }
                                                }
                                                ?>
                                                <tr style="background-color: #DDD;">
                                                    <td colspan="3"></td>
                                                    <td align="left"><b>Total :</b></td>
                                                    <td align="left"><strong><input class="input-tb-item" name="jumlah" type="text" readonly="" value="<?php echo $jml ?>"></strong></td>
                                                    <td align="left"><b>Rp. <?php echo $subtotal ?></b></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    
                                    <div id="do-action" class="row">
                                        <div class="col-sm-6"></div>
                                        <div class="col-sm-6">
                                            <div class="total-area">
                                                <ul>
                                                    <li>Cart Sub Total <span><input id="sub" class="input-ongkir" type="text" name="sub" readonly="" value="<?php echo $subtotal ?>"/></span></li>
                                                    <li>Pajak <span><input id="pajak" class="input-ongkir" type="text" name="pajak" readonly="" value="10%"/></span></li>
                                                    <li>Biaya Pengiriman <span><input class="input-ongkir" type="text" name="ongkir" id="ongkir" readonly="" value="0"/></span></li>
                                                    <input id="tot-hide" hidden="" type="text" name="tot-hide" readonly="" value="<?php echo $total ?>"/>
                                                    <li>Total <span><input id="tot" class="input-ongkir" type="text" name="total" readonly="" value="?"/></span></li>
                                                </ul>
                                                <div class="text-right">
                                                    <a href="cart.php" class="btn btn-default update">&laquo; Ubah Pesanan</a>
                                                    <input type="submit" class="btn btn-default check-out" name="submit" value="Checkout &raquo;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </section>
                        </div>

                    </div><!-- /Page Wrapper -->
                </div><!-- /Row -->
            </div><!-- /Page Content -->
        </div>
        
        <?php require './footer.php'; ?>
    </body>
    <script type="text/javascript">
        <?php echo $jsArray; ?>
            
        function hitung() {
            var a = $("#sub").val();
            var b = $("#pajak").val();
            var c = $("#ongkir").val();
            var d = $("#tot-hide").val();
            e = parseInt(c)+parseInt(d);
            $("#tot").val(e);
        }
    </script>
</html>
