<?php
error_reporting(0);
session_start();
include '../config/koneksi.php';

//similarity
$userid = $_SESSION['ids'];
$jitem = 1000;

//fetch movies rated by user
$query = mysql_query("SELECT item_id, rating FROM rating WHERE userid = '$userid' AND id_rating <= '$jitem'");
$res = array();
while($row = mysql_fetch_assoc($query) ){
    $res[$i]['item_id'] = $row['item_id'];
    $res[$i]['rating']  = $row['rating'];

    $ditem[$i] = $res[$i]['item_id'];
    $ditem[$j] = $res[$i]['item_id'];
    
    $i++;
}

$query2 = mysql_query("SELECT AVG(rating) AS rata2RatingUser FROM rating WHERE userid='$userid'");
$res2 = array();
while($row2 = mysql_fetch_assoc($query2) ){
    $res2[$i]['rata2RatingUser']  = $row2['rata2RatingUser'];
    $duser[$users] = $res2[$i]['rata2RatingUser'];
    $i++;
}
//$result = array();

$weighted_average_array = array();
$recommendation = array($userid => $res[$i]['rating']);
for($i = 0; $i<$jitem; $i++){
    for($j = $i+1; $j<$jitem; $j++){
        $weighted_average_array[$i] = -10000;
        $indexes[$i] = $i;
        $pemb   = 0;
        $peny1  = 0;
        $peny2  = 0;
        $ditem[$i];
        $ditem[$j];
        
        foreach ($recommendation as $users => $ratings){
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

$query3 = mysql_query("SELECT rating AS ratingUser FROM rating WHERE userid='$userid'");
$i = 0;
$res3 = array();
while($row3 = mysql_fetch_assoc($query3) ){
    $res3[$i]['ratingUser']  = $row3['ratingUser'];
    $recommendation[$iduser] = $res3[$i]['ratingUser'];
    $i++;
}
//prediksi item
for($i = 0; $i<$jitem; $i++){
    if ($recommendation[$iduser][$ditem[$i]] == 0) {
        $nilairekomendasipembilang = 0;
        $nilairekomendasipenyebut = 0;
        for($j = 0; $j<$jitem; $j++){
            if($ditem[$i] <> $ditem[$j]){
                $nilairekomendasipembilang += $recommendation[$iduser][$ditem[$j]] * $kemiripan[$ditem[$i]][$ditem[$j]];
                $nilairekomendasipenyebut += abs($kemiripan[$ditem[$i]][$ditem[$j]]);
            }            
        }

        if($nilairekomendasipenyebut == 0){
            $hasilrekomendasi[$ditem[$i]] = 0;
        }
        else{
            $hasilrekomendasi[$ditem[$i]] = $nilairekomendasipembilang/$nilairekomendasipenyebut;
        }
    }
}
?>

<?php 
$userid = $_SESSION['ids'];
$q1 = "SELECT rating, item_id FROM rating WHERE userid='$userid'";
$r141 = mysqli_query($konek,$q1);
while($r14 = mysqli_fetch_array($r141)){
    $rating14    = $r14['id'];
    $item14    = $r14['item_id'];
}
echo "$rating14";
?>

<div style="margin-left:30px"><b>Your Recommendations:</b></div>
<table border='1'>
    <tr>
        <td width='100px'><?php $_SESSION['ids']; ?></td>
        <td width='100px'><?php $rating14 ?></td>
        <td width='100px'><?php $item14 ?></td>
    </tr>
</table>

<?php
include '../config/koneksi.php';
asort($hasilrekomendasi);
$hasilrekomendasi = array_reverse($hasilrekomendasi);
$top3 = array_slice($hasilrekomendasi, 0, 3);
?>
<table border="1">
    <?php
foreach ($top3 as $key => $value){
    $sql = "SELECT * FROM items WHERE id_item = '$key'";
    $result = $konek->query($sql);
    if($result->num_rows > 0){
        while ($row4 = $result->fetch_assoc()){
            $id         = $row4['id_item'];
            $nm         = $row4['nm_item'];
            $cover      = $row4['cover'];
            $kategori   = $row4['kategori'];
            $brand      = $row4['brand'];
            $stok       = $row4['stok'];
            $harga      = $row4['harga'];
            $deskripsi  = $row4['deskripsi'];
            $sql1   = "SELECT * FROM items WHERE id_item = '$tampung2[$key]';";
            $result1 = $konek->query($sql1);
            if ($result1->num_rows >0){
                while($row5 = $result1->fetch_assoc()){
                    $id1         = $row5['id_item'];
                    $nm1         = $row5['nm_item'];
                    $cover1      = $row5['cover'];
                    $kategori1   = $row5['kategori'];
                    $brand1      = $row5['brand'];
                    $stok1       = $row5['stok'];
                    $harga1      = $row5['harga'];
                    $deskripsi1  = $row5['deskripsi'];
                }
            }
            
            if($tampung3[$key]<0){
                $kalimat = "tidak menyukai";
            }
            else{
                $kalimat = "menyukai";
            }
            
            $sql2 = "SELECT *, COUNT(*), MIN(rating) AS a, MAX(rating) AS b FROM rating WHERE item_id = '$tampung2[$key]' OR item_id = '$key' GROUP BY userid HAVING COUNT(*) = 2;";
            $result2 = $konek->query($sql2);
            $persenpemb = 0;
            $persenpeny = 0;
            if($result2->num_rows > 0){
                while ($row6 = $result2->fetch_assoc()){
                    if($tampung3[$key]<0){
                        if($row6["a"]<3 and $row6["b"]>=3){
                            $persenpemb += 1;
                        }
                    }
                    else{
                        if($row6["a"]>=3 and $row6["b"]>=3){
                            $persenpemb += 1;
                        }
                    }
                    $persenpeny += 1;
                }
            }
        ?>
    <td>
        <table>
            <tr>
                <td>
                    <p3><a href="detail.php?itemid='<?php $id ?>'"><img src='../images/items/thumb_<?php $cover ?>'></a></p3>
                    <p4><a href='detail.php?itemid=".$id."'><?php echo $nm ?></a></p4>
                </td>
            </tr>
            <p5><?php $persenpemb ?> dari <?php $persenpeny ?> orang yang <?php $kalimat ?> <?php $nm1 ?> juga menyukai</p5>
            <br><br>
        </table>
    </td>
    <?php
        }
    }
    else{
        echo "0 results";
    }
} ?>
</table>