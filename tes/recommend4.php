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
        $pemb = 0;
        $peny1 = 0;
        $peny2 = 0;
        $akar = 0;
        while($row2=mysqli_fetch_assoc($result2)){
            if(in_array($row2["item_id"], $items)){
                $sqlr = "SELECT AVG(rating) AS rata2RatingUser FROM rating WHERE userid='$userid' ";
                $resultr = $konek->query($sqlr);
                $duser  = array();
                while($rowr = mysqli_fetch_assoc($resultr)){
                    $duser[$u]["rata2RatingUser"] = $rowr["rata2RatingUser"];
                    $duserU = $duser[$u]["rata2RatingUser"];
                    //echo "<b>rata-rata rating = $duserU</b><br> ";
                }
                $index = -1;
                for($x = 0; $x < count($items); $x++){
                    if($items[$x]==$row2["item_id"]){
                        $index = $x;
                        break;
                    }
                }
                //$score1 += ($row2["rating"]-$rating[$index])*($row2["rating"]-$rating[$index]);
                $score  += ($row2["rating"]-$rating[$duserU])*($row2["rating"]-$rating[$duserU]);
                $pemb   += ($row2["rating"]-$rating[$duserU])*($row2["rating"]-$rating[$duserU]);
                $peny1  += (pow(($row2["rating"]-$rating[$duserU]), 2));
                $peny2  += (pow(($row2["rating"]-$rating[$duserU]), 2));
                $akar   += (sqrt($peny1)*sqrt($peny2));                
                //$score = $score + abs($row2["rating"]-$rating[$index]);
                $marked[$duserU] = 1;
                echo "pembilang=$pemb<br>";
                echo "penyebut1=$peny1<br>";
                echo "penyebut2=$peny2<br>";
                echo "akar=$akar<br>";
                echo "fu2=$score<br>";
            }

            else{
                $pemb += ($row2["rating"])*($row2["rating"]);
                //$score = $score + ($row2["rating"]);
            }
        }

        for($y=0; $y < count($items); $y++){
            if($marked[$y]==0){
                $pemb += ($rating[$y])*($rating[$y]);
                //$score = $score + ($rating[$y]);
            }
        }

        $pemb = 1/(sqrt($pemb) + 1);
        if($pemb > $max_similarity){
            $max_similarity = $pemb;
            $max_similarity_user = $comp_user;
        }
    }
}

echo "<br>";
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