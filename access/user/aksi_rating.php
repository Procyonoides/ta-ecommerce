<?php
include '../../config/koneksi.php';

$userid     = $_SESSION['ids'];
$id_item    = $_POST['id'];
$rating     = $_POST['rating'];
$kategori   = $_POST['kategori'];

// Check entry within table
$query1 = "SELECT COUNT(*) AS cntitem FROM rating WHERE item_id=".$id_item." AND userid=".$userid;

$result1 = mysqli_query($konek,$query1);
$fetchdata = mysqli_fetch_array($result1);
$count = $fetchdata['cntitem'];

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

//get total user rating item
$query4 = "SELECT COUNT(userid) AS jml_user_rate FROM rating WHERE item_id=".$id_item;
$result4 = mysqli_query($konek, $query4) or die(mysqli_error());
$fetchTot = mysqli_fetch_array($result4);
$totalURate = $fetchTot['jml_user_rate'];

$query3 = "SELECT COUNT(*) AS cntitem FROM dataitems WHERE item_id=".$id_item;
$result3 = mysqli_query($konek,$query3);
$fetchdata2 = mysqli_fetch_array($result3);
$count2 = $fetchdata2['cntitem'];
if($count2 == 0){
    $insertquery = "INSERT INTO dataitems(item_id, num_of_rate, avg_rate) VALUES(".$id_item.",".$totalURate.",".$averageRating.")";
    mysqli_query($konek,$insertquery);    
}else {
    $updatequery = "UPDATE dataitems SET num_of_rate=".$totalURate.", avg_rate=".$averageRating." WHERE item_id=".$id_item;
    mysqli_query($konek,$updatequery);
}

?>