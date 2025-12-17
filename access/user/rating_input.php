<?php
include '../../config/koneksi.php';

function getRatingByProductId($con, $productId) {
    $query = "SELECT SUM(vote) as vote, COUNT(vote) as count from rating WHERE product_id = $productId";

    $result = mysqli_query($con, $query);
    $resultSet = mysqli_fetch_assoc($result);
    if($resultSet['count']>0) {
      return ($resultSet['vote']/$resultSet['count']);
    } else {
      return 0;
    }
}

if(isset($_REQUEST['type'])) {
    if($_REQUEST['type'] == 'save') {
        $rate       = $_REQUEST['vote'];
        $user       = $_REQUEST[''];
        $itemid     = $_REQUEST['productId'];
        $kategori   = $_REQUEST[''];
        
        $query = "INSERT INTO rating (username, item_id, kategori, rating) VALUES ('$productId', '$vote')";
        $con = connect();
        $result = mysqli_query($con, $query);
        echo 1; exit;
    }
}

?>