<?php
if (isset($_SESSION['user'])){
    if($_SESSION['akses']=="user"){
        echo'<a href="input.php?input=add&id='.$data1['id'].'" class="item_add single-item hvr-outline-out button2">Checkout</a>';
    }
    if ($_SESSION['level']=="admin"){
        echo'<a href="input.php?input=add&id='.$data1['id'].'" class="item_add single-item hvr-outline-out button2">Checkout</a>';
    }
}
else {
    echo"<a href='#' class='item_add single-item hvr-outline-out button2' data-target='#modalRating' data-toggle='modal'>Checkout &raquo;</a>";
}
?>   