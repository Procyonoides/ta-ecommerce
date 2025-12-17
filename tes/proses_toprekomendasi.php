<?php
include '../config/koneksi.php';

asort($hasilrekomendasi);
$hasilrekomendasi = array_reverse($hasilrekomendasi);
$top3 = array_slice($hasilrekomendasi, 0, 3);
echo "<table>";
foreach ($top3 as $key => $value){
    $sql = "SELECT * FROM items WHERE id_item = '$key'";
    $result = $konek->query($sql);
    if($result->num_rows > 0){
        while ($row = $result->fetch_assoc()){
            $id     = $row['id_item'];
            $nm     = $row['nm_item'];
            $sql1   = "SELECT * FROM items WHERE id_item = '$tampung2[$key]';";
            $result1 = $konek->query($sql1);
            if ($result1->num_rows >0){
                while($row1 = $result1->fetch_assoc()){
                    $nm1    = $row1['nm_item'];
                }
            }
            
            if($tampung3[$key]<0){
                $kalimat = "tidak menyukai";
            }
            else{
                $kalimat = "menyukai";
            }
            
            $sql2 = "SELECT *, COUNT(*), min(rating) as a, max(rating) as b FROM rating WHERE item_id = '$tampung2[$key]' OR item_id = '$key' GROUP BY userid HAVING COUNT(*) = 2;";
            $result2 = $konek->query($sql2);
            $persenpemb = 0;
            $persenpeny = 0;
            if($result2->num_rows > 0){
                while ($row2 = $result2->fetch_assoc()){
                    if($tampung3[$key]<0){
                        if($row2["a"]<3 and $row2["b"]>=3){
                            $persenpemb += 1;
                        }
                    }
                    else{
                        if($row2["a"]>=3 and $row2["b"]>=3){
                            $persenpemb += 1;
                        }
                    }
                    $persenpeny += 1;
                }
            }
            
            echo "<td>"
            . "<table>"
                    . "<tr>"
                    . "<td>"
                    . "<p3><a href='detail.php?itemid=".$id."'><img src='../../images/items".$id."'></a></p3>"
                    . "<p4><a href='detail.php?itemid=".$id."'>".$nm."</a></p4>"
                    . "</td>"
                    . "</tr>"
                    . "<p5>".$persenpemb." dari ".$persenpeny." orang yang ".$kalimat." ".$nm1." juga menyukai</p5>"
                    . "<br><br>"
            . "</table>"
            . "</td>";
        }
    }
    else{
        echo "0 results";
    }
}
echo "</table>";
?>