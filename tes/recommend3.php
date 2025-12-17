<?php
include '../config/koneksi.php';
error_reporting(0);
session_start();

$userid = $_SESSION['ids'];
$start = microtime(true);

//echo "3";
$sql1 = "SELECT item_id, rating FROM rating WHERE userid='$userid' ";
$result1 = $konek->query($sql1); 

$items = array();
while($row1 = mysqli_fetch_assoc($result1)){
    $items[$row1["item_id"]] = $row1["rating"];
    $test = $items[$row1["item_id"]];
    echo "test1=$test <br>";
}

$relevant_users = array();
for($x = 0; $x <= 671; $x++){
    $relevant_users[$x]=0;
}

foreach ($items as $key => $value) {
    $sql4 = "SELECT userid FROM rating WHERE item_id='$key' ";
    $result4 = $konek->query($sql4);
    while($row4=mysqli_fetch_assoc($result4)){
        $relevant_users[$row4["userid"]]=1;
    }
}

$max_similarity = -1;
$max_similarity_user = -1;

for($t = 1; $t<=671; $t++){
    if($relevant_users[$t]==1 && $t!=$userid){
        $sql2 = "SELECT item_id,rating FROM rating WHERE userid='$t' ";
        $result2 = $konek->query($sql2);

        $marked = array();
        $score = 0;
        while($row2=mysqli_fetch_assoc($result2)){
            if(array_key_exists($row2["item_id"], $items)){
                $score = $score + ($row2["rating"]-$items[$row2["item_id"]])*($row2["rating"]-$items[$row2["item_id"]]);
                //$score = $score + ($row2["rating"]-$items[$row2["item_id"]]);
                $marked[$row2["item_id"]] = 1;
                echo " score=$score <br>";
            }

            else{
                $score = $score + ($row2["rating"])*($row2["rating"]);
                //$score = $score + ($row2["rating"]);
            }
        }

        /*
        foreach ($genres as $key => $value) {
    echo "Genre: $key"."<br>";
    */

        foreach ($items as $key => $value){
            if(array_key_exists($key,$marked)==false){
                //$score = $score + ($value)*($value);
                $score = $score + ($value);
            }
        }

        $score = 1/(sqrt($score) + 1);
        //$score = 1/($score + 1);

        if($score > $max_similarity){
            $max_similarity = $score;
            $max_similarity_user = $t;
        }
    }
}

echo $max_similarity."<br>";
echo $max_similarity_user."<br>";

$sql3 = "SELECT item_id FROM rating WHERE userid='$max_similarity_user' ";
$result3 = $konek->query($sql3);

$max_similarity_user_array = array();
while($row3=mysqli_fetch_assoc($result3)){
    if(array_key_exists($row3["item_id"],$items)==false){
        array_push($max_similarity_user_array, $row3["item_id"]);
    }
}

for($x = 0; $x < count($max_similarity_user_array); $x++){
    $sql4="SELECT nm_item,harga FROM items WHERE id='$max_similarity_user_array[$x]'";
    $result4 = $konek->query($sql4);
    while($row4=mysqli_fetch_assoc($result4)){
        echo $row4["nm_item"]." ".$row4["harga"]."<br>";
    }
}

$time_elapsed_secs = microtime(true) - $start;
echo $time_elapsed_secs;