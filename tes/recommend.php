<?php
include '../config/koneksi.php';
error_reporting(0);
session_start();
$userid = $_SESSION['ids'];

$start = microtime(true);
//echo "3";
$sql1 = "SELECT item_id,rating FROM rating WHERE userid='$userid' ";
$result1 = $konek->query($sql1); 

$items = array();
while($row1=mysqli_fetch_assoc($result1)){
    $items[$row1["item_id"]] = $row1["rating"];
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
        $sql2 = "SELECT item_id, rating FROM rating WHERE userid='$t' ";
        $result2 = $konek->query($sql2);

        $marked = array();
        $score = 0;
        while($row2 = mysqli_fetch_assoc($result2)){
            if(array_key_exists($row2["item_id"],$items)){
                //$score += (($row2["rating"]-$items[$row2["item_id"]])*($row2["rating"]-$items[$row2["item_id"]]));
                $score += ($row2["rating"]-$items[$row2["item_id"]]);
                $marked[$row2["item_id"]] = 1;
            }

            else{
                //$score += ($row2["rating"])*($row2["rating"]);
                $score += ($row2["rating"]);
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
    $sql4="SELECT * FROM items WHERE id='$max_similarity_user_array[$x]'";
    $result4 = $konek->query($sql4);
    while($row4=mysqli_fetch_assoc($result4)){
?>
    <table border="1">
        <tr>
            <td>Cover</td>
            <td>:</td>
            <td><img src="../images/items/thumb_<?php echo $row4['cover'] ?>"/></td>
        </tr>
        
        <tr>
            <td>Nama</td>
            <td>:</td>
            <td><?php echo $row4['nm_item'] ?></td>
        </tr>
        
        <tr>
            <td>Merk</td>
            <td>:</td>
            <td><?php echo $row4['brand'] ?></td>
        </tr>
        
        <tr>
            <td>Kategori</td>
            <td>:</td>
            <td><?php echo $row4['kategori'] ?></td>
        </tr>
        
        <tr>
            <td>Harga</td>
            <td>:</td>
            <td><?php echo $row4['harga'] ?></td>
        </tr>
        
        <tr>
            <td>Deskripsi</td>
            <td>:</td>
            <td><?php echo $row4['deskripsi'] ?></td>
        </tr>
    </table><br>
<?php
    }
}

$time_elapsed_secs = microtime(true) - $start;
echo $time_elapsed_secs;


/*$sql3 = "SELECT item_id FROM rating WHERE userid='$max_similarity_user' ";
$result3 = $konek->query($sql3);

$max_similarity_user_array = array();
while($row3=mysqli_fetch_assoc($result3)){
    if(array_key_exists($row3["item_id"],$items)==false){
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

//echo "3";
$sql1 = "SELECT item_id, rating FROM rating WHERE userid='$userid' ";
$result1 = $konek->query($sql1); 

$itemI = array();
$itemJ = array();
$items = array();
while($row1 = mysqli_fetch_assoc($result1)){
    $items[$row1["item_id"]] = $row1["item_id"];
    $itemI[$row1["item_id"]] = $row1["rating"];
    $itemJ[$row1["item_id"]] = $row1["rating"];
    $testitem = $items[$row1["item_id"]];
    $ditemI = $itemI[$row1["item_id"]];
    $ditemJ = $itemJ[$row1["item_id"]];
    echo "test1=$test <br>";
    echo "test2=$ditemI <br>";
    echo count($itemI)."test3=$ditemJ <br>";
    
    //get average
    $sqlr = "SELECT AVG(rating) AS rata2RatingUser FROM rating WHERE userid='$userid' ";
    $resultr = $konek->query($sqlr);
    $duser  = array();
    while($rowr = mysqli_fetch_assoc($resultr)){
        $duser[$u]["rata2RatingUser"] = $rowr["rata2RatingUser"];
        $duserU = $duser[$u]["rata2RatingUser"];
        echo "<br><b>rata-rata rating = $duserU</b><br> ";
    }
    for($i = 0; $i<count($items); $i++){
        for($j = $i+1; $j<count($items); $j++){
            //$pemb   = 0;
            $peny1  = 0;
            $peny2  = 0;

            $pemb1   = $items[$i] -2;
            /*$pemb   += (($itemI[$i] - $duser[$u]) * ($itemJ[$j] - $duser[$u]));
            $peny1  += (pow(($itemI[$i] - $duser[$u]), 2));
            $peny2  += (pow(($itemJ[$j] - $duser[$u]), 2));*/

            /*echo "<b>pembilang</b>=$pemb1<br>";
            echo "penyebut1=$peny1<br>";
            echo "penyebut2=$peny2<br>";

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
}*/


/*sim(i,j) {
    item1 = 0
    item2 = 0

    // calculate the sums for the ith and jth items
    // minus each users' avg rating.
    for (k = 0; k < length(data); k++) {
        item1 += (data[k][i] - avg(data[k]))
        item2 += (data[k][j] - avg(data[k]))
    }

    result (item1*item2)/(sqrt(item1*item1)*sqrt(item2*item2))
    return result
}*/

$query3 = mysql_query("SELECT rating AS ratingUser FROM rating WHERE userid='$userid'");
while($row3 = mysql_fetch_assoc($query3) ){
    $recommendation[$iduser['ratingUser']]  = $row3['ratingUser'];
    $i++;
}

//prediksi item
for($i = 0; $i<$jitem; $i++){
    if ($recommendation[$iduser['ratingUser']][$ditem[$i['item_id']]] == 0) {
        $nilairekomendasipembilang = 0;
        $nilairekomendasipenyebut = 0;
        for($j = 0; $j<$jitem; $j++){
            if($ditem[$i] <> $ditem[$j]){
                $nilairekomendasipembilang += $recommendation[$iduser['ratingUser']][$ditem[$j['item_id']]] * $kemiripan[$ditem[$i['item_id']]][$ditem[$j['item_id']]];
                $nilairekomendasipenyebut += abs($kemiripan[$ditem[$i['item_id']]][$ditem[$j['item_id']]]);
            }            
        }

        if($nilairekomendasipenyebut == 0){
            $hasilrekomendasi[$ditem[$i['item_id']]] = 0;
        }
        else{
            $hasilrekomendasi[$ditem[$i['item_id']]] = $nilairekomendasipembilang/$nilairekomendasipenyebut;
        }
    }
}
?>

<div style="margin-left:30px"><b><br/>Your Recommendations:</b></div>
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


<div class="panel-body">
    <form method="POST" id="frm-add-category" action="#">
        <h4><?php echo $userid ?></h4>
        <table class="table-account">
            <tr>
                <td>Username</td>
                <td>:</td>
                <td><?php echo $username; ?></td>
            </tr>

            <tr>
                <td>Nama Depan</td>
                <td>:</td>
                <td><?php echo $nm_depan; ?></td>
            </tr>

            <tr>
                <td>Nama Belakang</td>
                <td>:</td>
                <td><?php echo $nm_belakang; ?></td>
            </tr>

            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td><?php echo $sex; ?></td>
            </tr>

            <tr>
                <td>Email</td>
                <td>:</td>
                <td><?php echo $email; ?></td>
            </tr>
        </table>

        <div class="form-group btn-ch-profile">
            <a href="#" class="btn btn-primary" data-target="#modalUbah" data-toggle="modal">Ubah Data</a>
        </div>
    </form>
</div>