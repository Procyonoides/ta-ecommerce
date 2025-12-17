<?php

function recommender(){
    include '../../config/koneksi.php';
    $activeUserId = $_SESSION['ids'];
    // get average
    $sqlr = "SELECT AVG(rating) AS rata2RatingUser FROM rating WHERE userid='$activeUserId' ";
    $resultr = $konek->query($sqlr);
    $duser  = array();
    while($rowr = mysqli_fetch_assoc($resultr)){
        $duser[$u]["rata2RatingUser"] = $rowr["rata2RatingUser"];
        $duserU = $duser[$u]["rata2RatingUser"];
    }
    
    ///////////////////////////////////////////////////////////////////////////
    //creat rating matrix
    $query1 = "SELECT item_id,userid,rating FROM rating";

    $usersCount = 1;
    $itemsCount = 1;

    if ($result = $konek->query($query1)) {
        while ($row = $result->fetch_assoc()) {
            $uId = $row["userid"];
            $mId = $row["item_id"];
            $rate[$uId][$mId] = $row["rating"];
            if ($uId > $usersCount)
                $usersCount = $uId;
            if ($mId > $itemsCount)
                $itemsCount = $mId;
        }
    }

    //
    for ($i=1; $i<=$usersCount; $i++){
        $sum = 0; //for calculating avarage of user rates
        $count = 0; //for calculating avarage of user rates

        //Avarage for each user
        if ($i != $activeUserId){
            for ($j=1; $j<=$itemsCount; $j++){
                if (!empty($rate[$i][$j])){
                    $sum = $sum + $rate[$i][$j];
                    $count++;
                }
            }
            if ($count == 0)
                $ActiveUserAvarage = NULL;
            else {
                $tempAvg = $sum/$count;
                $rateAvarage[$i] = $tempAvg; // avarage of each user rates
            }
        }		
        $numerator = 0;
        $denominatorTemp1 = 0;
        $denominatorTemp2 = 0;
        
        $pemb   = 0;
        $peny1  = 0;
        $peny2  = 0;
        for ($j=1; $j<=$itemsCount; $j++){
            if (!empty($rate[$activeUserId][$j]) && !empty($rate[$i][$j]) && $i != $activeUserId){
                $pemb += (($rate[$activeUserId][$j] - $duserU)*($rate[$i][$j] - $rateAvarage[$i]));
                $peny1 += (pow(($rate[$activeUserId][$j] - $duserU), 2));
                $peny2 += (pow(($rate[$i][$j] - $rateAvarage[$i]), 2));
                $akar = (sqrt($peny1)) * (sqrt($peny2));
            }
        }
        if ($i != $activeUserId){
            if ($akar == 0)
                $sim[$i] = NULL;
            else
                $sim[$i] = $pemb / $akar;
        }
    }


    $k=60; //for kNN
    for ($i=1; $i<=$k; $i++){
        $max = -10;
        for ($j=1; $j<=$usersCount; $j++)
            if ($j != $activeUserId)
                if ($sim [$j] > $max){
                    $max = $sim [$j];
                    $neighbourTEMP = $j;
                }
        $neighbours [$i] = $neighbourTEMP;
        $sim [$neighbourTEMP] = -10;
    }

    for ($i=1; $i<=$itemsCount; $i++){ 
        if (empty ($rate [$activeUserId][$i])){
            $T1=0;
            $T2=0;
            for ($j=1; $j<=$k; $j++){ 
                if (!empty($rate[$neighbours [$j]][$i])){
                    $T1 += ($rate[$neighbours [$j]][$i] - $rateAvarage[$neighbours [$j]]) * $sim [$i];
                    $T2 += abs ($sim [$i]);
                }
            }
            if ($T2 == 0) 
                $prediction[$i] = 0;
            else
                $prediction[$i] = $duserU + ($T1/$T2);
        }
    }

    $t = 1;
    $n=6; // TOP N recommendation
    for ($i=1; $i<=$n; $i++){ 
        $max = 0; 
        for ($j=1; $j<=$itemsCount; $j++)
            if (!empty ($prediction [$j]))
                if ($prediction [$j] > $max){
                    $max = $prediction [$j];
                    $topN = $j;
                }
        $top_n [$i] = $topN;
        $prediction [$topN] = 0;

        $query2  = "SELECT * FROM items WHERE id='$topN' ";
        $result2 = $konek->query($query2);
        $jml_rec = mysqli_num_rows($result2); 
        while($rowitem = $result2->fetch_assoc()) {
            $id_item[$t]    = $rowitem ["id"];
            $item_id[$t]    = $rowitem ["item_id"];
            $nm_item[$t]    = $rowitem ["nm_item"];
            $cover[$t]      = $rowitem ["cover"];
            $harga[$t]      = $rowitem ["harga"];
            $brand[$t]      = $rowitem ["brand"];
            $stok[$t]       = $rowitem ["stok"];
            $t++;
        }
    }

    if($jml_rec > 0){
        // showing movies in the main.php
        $j = 1;
        while ($j<=sizeof ($top_n)) {
            echo "
                <div class=\""; if($j<4){echo"item active";}else{echo"item";} echo "\">
                    <div class=\"col-sm-4\">
                        <div class=\"product-image-wrapper\">
                            <div class=\"single-products\">
                                <div class=\"product-info text-center\">
                                    <img class=\"img-items\" src=\"../../images/items/$cover[$j]\" alt=\"\"/>
                                    <h2 class=\"h2-title\"><a href=\"item-detail.php?id=$item_id[$j]\">
                                        $nm_item[$j]</a></h2>
                                    <p>formatRupiah($harga[$j])</p>
                                    <a href=\"index.php?add=$id_item[$j]\" class=\"btn btn-default add-to-cart\">
                                        <i class=\"fa fa-shopping-cart\"></i> Add to Cart
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>";            
            $j++;
        }
    }
    else{
        echo "<center><h4>No Recommendation</h4><center><hr>";
    }
}

?>
