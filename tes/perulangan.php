<?php
include '../config/koneksi.php';
$array1 = array();
$sql = mysql_query("SELECT * FROM rating");
while ($r = mysql_fetch_array($sql)){
    //$array1 = array_merge($array1, array_map('trim', explode(",", $r['rating'])));
    $i = $r['rating'];
    echo "$a";
}

$array2 = array();
$result = mysql_query("SELECT rating FROM rating");
while ($row = mysql_fetch_array($result, MYSQL_BOTH)) {
    $array2[$i]['rating'] = $row['rating'];
    $a1[$i] = $array2[$i]['rating'];
    // OR 
    // $array1[] = $row[1];
    echo "$a1[$i]";
}

for($i = 0; $i<$jitem; $i++){
    for($j = $i+1; $j<$jitem; $j++){
        $pemb   = 0;
        $peny1  = 0;
        $peny2  = 0;
        foreach ($array2 as $users => $ratings){
            if($recommendation[$users][$ditem[$i]] > 0 and $recommendation[$users][$ditem[$j]] > 0){
                $pemb   += (($recommendation[$users][$ditem[$i]] - $duser[$users]) * ($recommendation[$users][$ditem[$j]] - $duser[$users]));
                $peny1  += (pow(($recommendation[$users][$ditem[$i]] - $duser[$users]), 2));
                $peny2  += (pow(($recommendation[$users][$ditem[$i]] - $duser[$users]), 2));
            }
        }
        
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

echo "<br><br><br><br>";

/*$dot_product=array_sum(array_map(create_function('$a, $b', 'return $a * $b;'), $a1, $a2));
function dotp($arr1, $arr2){
     return array_sum(array_map(create_function('$a, $b', 'return $a * $b;'), $arr1, $arr2));
}
$similarity=dotp($id1,$id2)/sqrt(dotp($id1,$id1)*dotp($id2,$id2));*/

echo "<br><br><br><br>";

$nama = array("Ken", "Akechi", "Nobunaga", "Tokugawa", "Yukimura");
/*for($i=0; $i<5; $i++){
    echo "$nama[$i]";
    echo "<br>";
}*/
foreach ($nama as $coeg) {
    echo "$coeg";
    echo "<br>";
}


?>