<?php
include '../config/koneksi.php';

$userid     = $_SESSION['ids'];
$id_item    = $_POST['id'];
$rating     = $_POST['rating'];
$kategori   = $_POST['kategori'];

// Check entry within table
$query1 = "SELECT COUNT(*) AS cntpost FROM rating WHERE item_id=".$id_item." and userid=".$userid;

$result1 = mysqli_query($konek,$query1);
$fetchdata = mysqli_fetch_array($result1);
$count = $fetchdata['cntpost'];

if($count == 0){
    $insertquery = "INSERT INTO rating(userid, item_id, rating) VALUES(".$userid.",".$id_item.",".$rating.")";
    mysqli_query($konek,$insertquery);
    
}else {
    $updatequery = "UPDATE rating SET rating=".$rating." WHERE userid=".$userid." AND item_id=".$id_item;
    mysqli_query($konek,$updatequery);
}

// get average
$query2 = "SELECT ROUND(AVG(rating),1) as averageRating FROM rating WHERE item_id=".$id_item;
$result2 = mysqli_query($konek, $query2) or die(mysqli_error());
$fetchAverage = mysqli_fetch_array($result2);
$averageRating = $fetchAverage['averageRating'];

$return_arr = array("averageRating"=>$averageRating);
echo json_encode($return_arr);

?>