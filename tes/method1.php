<?php
include '../config/koneksi.php';
error_reporting(0);
session_start();
$userid = $_SESSION['ids'];

$start = microtime(true);
$sql1 = "SELECT item_id,rating FROM rating WHERE userid='$userid' ";
$result1 = $konek->query($sql1); 

$items = array();
$rating = array();

while($row1=mysqli_fetch_assoc($result1)){
    array_push($items,$row1["item_id"]);
    array_push($rating,$row1["rating"]);
}

$max_similarity = -1;
$max_similarity_user = -1;

for($comp_user = 1; $comp_user<=671; $comp_user++){
    if($comp_user!=$userid){
        $sql2 = "SELECT item_id,rating FROM rating WHERE userid='$comp_user' ";
        $result2 = $konek->query($sql2);

        $marked = array_fill(0,count($items),0);
        $score = 0;
        while($row2=mysqli_fetch_assoc($result2)){
            if(in_array($row2["item_id"], $items)){
                $index = -1;
                for($x = 0; $x < count($items); $x++){
                    if($items[$x]==$row2["item_id"]){
                        $index = $x;
                        break;
                    }
                }

                $score = $score + ($row2["rating"]-$rating[$index])*($row2["rating"]-$rating[$index]);
                //$score = $score + abs($row2["rating"]-$rating[$index]);
                $marked[$index] = 1;
            }

            else{
                $score = $score + ($row2["rating"])*($row2["rating"]);
                //$score = $score + ($row2["rating"]);
            }
        }

        for($y = 0; $y < count($items); $y++){
            if($marked[$y]==0){
                $score = $score + ($rating[$y])*($rating[$y]);
                //$score = $score + ($rating[$y]);
            }
        }

        $score = 1/(sqrt($score) + 1);
        if($score > $max_similarity){
            $max_similarity = $score;
            $max_similarity_user = $comp_user;
        }
    }
}

echo $max_similarity."<br>";
echo $max_similarity_user."<br>";

$sql3 = "SELECT item_id FROM rating WHERE userid='$max_similarity_user' ";
$result3 = $konek->query($sql3);

$max_similarity_user_array = array();
while($row3=mysqli_fetch_assoc($result3)){
    if(in_array($row3["item_id"], $items) === false){
        array_push($max_similarity_user_array, $row3["item_id"]);	
    }
}

for($x = 0; $x < count($max_similarity_user_array); $x++){
    $sql4="SELECT nm_item,kategori FROM items WHERE id='$max_similarity_user_array[$x]'";
    $result4 = $konek->query($sql4);
    while($row4=mysqli_fetch_assoc($result4)){
        echo $row4["nm_item"]." ".$row4["kategori"]."<br>";
    }
}

$time_elapsed_secs = microtime(true) - $start;
echo $time_elapsed_secs;