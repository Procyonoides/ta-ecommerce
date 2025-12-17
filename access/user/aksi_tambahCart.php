<?php
include '../../koneksi.php';

/*if(isset($_POST["item_code"])){
    foreach($_POST as $key => $value){
        $new_product[$key] = filter_var($value, FILTER_SANITIZE_STRING); 
    }
    $statement = $mysqli_conn->prepare("SELECT id, stok FROM items WHERE id=? LIMIT 1");
    $statement->bind_param('s', $new_product['item_code']);
    $statement->execute();
    $statement->bind_result($product_id, $product_stock);

    while($statement->fetch()){
        $new_product["product_id"]      = $product_id; 
        $new_product["product_stock"]   = $product_stock;

        if(isset($_SESSION["products"])){
            if(isset($_SESSION["products"][$new_product['item_code']])) 
            {
                unset($_SESSION["products"][$new_product['item_code']]); 
            }			
        }
        $_SESSION["products"][$new_product['item_code']] = $new_product;
    }
    $total_items = count($_SESSION["products"]); //
    die(json_encode(array('items'=>$total_items)));
}*/

if(isset($_GET['add'])) {
    $id_item = mysql_real_escape_string((int)$_GET['add']);
    $cart_sql = mysql_query("SELECT id, stok FROM items WHERE id='$id_item'");
    $cart_row = mysql_fetch_array($cart_sql);
    if (isset($_SESSION['cart'][$id_item]) && $cart_row['stok'] != $_SESSION['cart'][$id_item] 
    && $cart_row['stok'] > 0 ) {
        $_SESSION['cart'][$id_item] += '1';
        header("Location: index.php");
    } elseif(isset($_SESSION['cart'][$id_item]) && $cart_row['stok'] = $_SESSION['cart'][$id_item]){
        echo '<script language="javascript">alert("Stok barang tidak mencukupi!"); 
        document.location="index.php";</script>';
    } elseif(!isset($_SESSION['cart'][$id_item])) {
        $_SESSION['cart'][$id_item] = '1';
        header("Location: index.php");
    }
}

if(isset($_GET['add-item'])) {
    $id_item = mysql_real_escape_string((int)$_GET['add-item']);
    $cart_sql = mysql_query("SELECT item_id, id, stok FROM items WHERE id='$id_item'");
    $cart_row = mysql_fetch_array($cart_sql);
    if (isset($_SESSION['cart'][$id_item]) && $cart_row['stok'] != $_SESSION['cart'][$id_item] 
    && $cart_row['stok'] > 0 ) {
        $_SESSION['cart'][$id_item] += '1';
        header("Location: item-detail.php?id=$cart_row[item_id]");
    } elseif(isset($_SESSION['cart'][$id_item]) && $cart_row['stok'] = $_SESSION['cart'][$id_item]){
        echo '<script language="javascript">alert("Stok barang tidak mencukupi!"); 
        document.location="item-detail.php?id=$cart_row[item_id]";</script>';
    } elseif(!isset($_SESSION['cart'][$id_item])) {
        $_SESSION['cart'][$id_item] = '1';
        header("Location: item-detail.php?id=$cart_row[item_id]");
    }
}


/*if(isset($_GET['add'])){
    $id = mysql_real_escape_string((int)$_GET['add']);
    $qt = mysql_query("SELECT id, stok FROM items WHERE id='$id'");
    while($qt_row = mysql_fetch_assoc($qt)){
        if($qt_row['stok'] != $_SESSION['cart'.$_GET['add']] && $qt_row['stok'] > 0){
            $_SESSION['cart'.$_GET['add']]+='1';
            header("Location: index.php");
        } else {
            echo '<script language="javascript">alert("Stok produk tidak mencukupi!"); document.location="index.php";</script>';
        }
    }
}*/

/*function cart2(){
    $total = 0;
    $jum_barang = 0;
    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $name => $value){
            if($value > 0){
                $get = mysql_query("SELECT * FROM items WHERE id='$name'");
                while($get_row = mysql_fetch_array($get)){
                    $sub = $get_row['harga'] * $value;			
                    $total += $sub;
                    $jum_barang += $value;
                }
            }
        }
    }

    if($total == 0){
        echo 'Keranjang Belanja Kosong!';
    }
    else {
        echo "Total jumlah barang = $jum_barang";
        echo '<div style="font-size:11px; margin-bottom:-10px;">'
        . ''.$get_row['nm_item'].' @ Rp. '.$get_row['harga'].' X '.$value.' = Rp. '.$sub.' &laquo;</div><br>';
        echo '<div class="cart-isi"><a href="cart.php">&raquo; Detail &laquo;</a></div>';
    }
}*/
	
function cart(){
    $total = 0;
    $jum_barang = 0;
    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $name => $value){
            if($value > 0){
                $get = mysql_query("SELECT * FROM items WHERE id='$name'");
                while($get_row = mysql_fetch_array($get)){
                    $sub = $get_row['harga'] * $value;			
                    $total += $sub;
                    $jum_barang += $value;
                    echo '<div style="font-size:11px; margin-bottom:-10px;">'
                    . ''.$get_row['nm_item'].' @ Rp. '.$get_row['harga'].' X '.$value.' = Rp. '.$sub.' &laquo;</div><br>';
                }
            }
        }
    }
    if($total == 0){
        echo 'Keranjang Belanja Kosong!';
    } else {
        echo '<div class="cart-isi"><a href="cart.php">&raquo; Detail &laquo;</a></div>';        
    }
}



/*if(isset($_GET['add'])){
    $id = mysql_real_escape_string((int)$_GET['add']);
    $qt = mysql_query("SELECT id, stok FROM items WHERE id='$id'");
    while($qt_row = mysql_fetch_assoc($qt)){
        if($qt_row['stok'] != $_SESSION['cart_'.$_GET['add']] && $qt_row['stok'] > 0){
            $_SESSION['cart_'.$_GET['add']]+='1';
            header("Location: index.php");
        } else {
            echo '<script language="javascript">alert("Stok produk tidak mencukupi!"); document.location="index.php";</script>';
        }
    }
}*/

/*function cart(){
    foreach($_SESSION as $name => $value){
        if($value > 0){
            if(substr($name, 0, 5) == 'cart_'){
                $id = substr($name, 5, (strlen($name)-5));
                $get = mysql_query("SELECT * FROM items WHERE id='$id'");
                while($get_row = mysql_fetch_assoc($get)){
                    $sub = $get_row['harga'] * $value;
                    echo '<div style="font-size:11px; margin-bottom:-10px;">'
                    . ' '.$get_row['nm_item'].' @ Rp. '.$get_row['harga'].' X '.$value.' = Rp. '.$sub.' &laquo;</div><br>';
                }
            }
            $total += $sub;
        }
    }

    if($total == 0){
        echo 'Keranjang Belanja Kosong!';
    } else {
        echo '<div class="cart-isi">'
        . '<a href="cart.php">&raquo; Detail &laquo;</a></div>';
    }
}*/

/*function produk2(){
    $sql = mysql_query("SELECT * FROM items ORDER BY id DESC");
    if(mysql_num_rows($sql) == 0){
        echo "Tidak ada produk!";
    }else{
        while($row = mysql_fetch_assoc($sql)){
            echo '
            <div class="item">
                <b>'.$row['nm_item'].'</b>
                <p>'.$row['deskripsi'].'</p>
                <b>Harga: '.$row['harga'].' &bull; Jumlah: '.$row['stok'].' &bull; <a href="index.php?add='.$row['id'].'">Beli</a></b>
            </div>
            ';
        }
    }
}

function produk(){
    $sql = mysql_query("SELECT * FROM items ORDER BY id DESC");
    if(mysql_num_rows($sql) == 0){
        echo "Tidak ada produk!";
    }else{
        while($row = mysql_fetch_assoc($sql)){
            echo '
                <div class="single-products">
                    <div class="product-info text-center">
                        <img class="img-items" src="../../images/items/'.$row['cover'].'" alt=""/>
                        <h2>
                            <a href="itemDetail.php?id='.$row['item_id'].'" id="item-detail">
                            '.$row['nm_item'].'</a></h2>
                        <p>Rp.'.$row['harga'].',-</p>
                        <a href="index.php?add='.$row['id'].'" class="btn btn-default add-to-cart">
                            <i class="fa fa-shopping-cart"></i> Add to Cart
                        </a>
                    </div>

                    <div class="choose">
                        <ul class="nav nav-pills nav-justified">
                            <li><a href="#"><i class="fa fa-heart"></i>Add to Wishlist</a></li>
                            <li><i class="fa fa-exclamation-circle"></i> Stok: '.$row['stok'].'</li>
                        </ul>
                    </div>                                        
                </div>
            ';
        }
    }
}*/

?>