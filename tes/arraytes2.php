<?php
include '../config/koneksi.php';
$userid = $_SESSION['ids'];
$sql1 = "SELECT item_id, rating FROM rating WHERE userid='$userid' ";
$result1 = $konek->query($sql1);

$itemI = array();
$itemJ = array();
$items = array();
while($row1 = mysqli_fetch_assoc($result1)){
    $items[$row1["item_id"]] = $row1["item_id"];
    $itemI[$row1["rating"]] = $row1["rating"];
    $itemJ[$row1["rating"]] = $row1["rating"];
    $ditemI = $itemI[$row1["rating"]];
    $ditemJ = $itemJ[$row1["rating"]];
    $pemb = 0;
    for($i = 0; $i<count($itemI); $i++){
        for($j = $i+1; $j<count($itemI); $j++){
            echo $ditem[$i]."-";
            $pemb   = $itemI[$i] + $itemJ[$j];
            $peny1  = (pow(($itemI[$i] - $duser[$u]), 2));
            $peny2  = (pow(($itemJ[$j] - $duser[$u]), 2));            

            $akar = (sqrt($peny1)) * (sqrt($peny2));
            if($akar == 0){
                $kemiripan[$ditem[$i]][$ditem[$j]] = 0;
                $kemiripan[$ditem[$j]][$ditem[$i]] = 0;
            }
            else{
                $kemiripan[$ditem[$i]][$ditem[$j]] = $pemb/$akar;
                $kemiripan[$ditem[$j]][$ditem[$i]] = $pemb/$akar;
            }
        }
    }
	
}
echo $ditemI[$i]. " + ";
echo $ditemJ[$j]. " = ";
echo $pemb."<br>";


