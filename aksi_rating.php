<?php
include './config/koneksi.php';

$userid     = $_SESSION['ids'];
$id_item    = $_POST['id'];
$rating     = $_POST['rating'];
$kategori   = $_POST['kategori'];

// Check entry within table
$query = "SELECT COUNT(*) AS cntitem FROM rating WHERE item_id=".$id_item." AND userid=".$userid;

$result = mysqli_query($konek,$query);
$fetchdata = mysqli_fetch_array($result);
$count = $fetchdata['cntitem'];

if($count == 0){
    $insertquery = "INSERT INTO rating(userid, item_id, kategori, rating) VALUES(".$userid.",".$id_item.",".$kategori."".$rating.")";
    mysqli_query($konek,$insertquery);
    
}else {
    $updatequery = "UPDATE rating SET rating=".$rating." WHERE userid=".$userid." AND item_id=".$id_item;
    mysqli_query($konek,$updatequery);
}

// get average
$query = "SELECT ROUND(AVG(rating),1) as averageRating FROM rating WHERE item_id=".$id_item;
$result = mysqli_query($konek, $query) or die(mysqli_error());
$fetchAverage = mysqli_fetch_array($result);
$averageRating = $fetchAverage['averageRating'];

$return_arr = array("averageRating"=>$averageRating);
echo json_encode($return_arr);

?>