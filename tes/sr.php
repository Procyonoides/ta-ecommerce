<?php

function recommender($activeUserId){
    include './koneksi.php';
    //$activeUserId = 2; // it must retrive from website
    
    // get average
    $sqlr = "SELECT AVG(rating) AS rata2RatingUser FROM rating WHERE userid='$activeUserId' ";
    $resultr = $konek->query($sqlr);
    $duser  = array();
    while($rowr = mysqli_fetch_assoc($resultr)){
        $duser[$u]["rata2RatingUser"] = $rowr["rata2RatingUser"];
        $duserU = $duser[$u]["rata2RatingUser"];
        echo "<br><b>rata-rata rating = $duserU</b><br> ";
    }
    //////////////////////////////////////////////////////////////////////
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

    //avarage of rates for active user
    $sum = 0;
    $count = 0;
    for ($i=1; $i<=$itemsCount; $i++){
        if (!empty($rate[$activeUserId][$i])){
            $sum = $sum + $rate[$activeUserId][$i];
            $count++;
        }
    }
    if ($count == 0)
        $ActiveUserAvarage = NULL;
    else{
        $tempAvg = $sum/$count;
        $ActiveUserAvarage = $tempAvg; // avarage of each user rates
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
            //echo "avarage ", $i, " ", $rateAvarage[$i], "<br>"; // just for test
        }		
        $numerator = 0;
        $denominatorTemp1 = 0;
        $denominatorTemp2 = 0;
        
        $pemb   = 0;
        $peny1  = 0;
        $peny2  = 0;
        for ($j=1; $j<=$itemsCount; $j++){
            if (!empty($rate[$activeUserId][$j]) && !empty($rate[$i][$j]) && $i != $activeUserId){  //reviwe C set in the article! (weight calculation for find kNN)
                $pemb += (($rate[$activeUserId][$j] - $duserU)*($rate[$i][$j] - $rateAvarage[$i]));
                $peny1 += (pow(($rate[$activeUserId][$j] - $duserU), 2));
                $peny2 += (pow(($rate[$i][$j] - $rateAvarage[$i]), 2));
                //$temp1 = $rate[$activeUserId][$j] - $duserU;
                //$temp2 = $rate[$i][$j] - $rateAvarage[$i];
                //$temp3 = $temp1*$temp2;
                //$numerator = $numerator + $temp3;
                //$denominatorTemp1 = $denominatorTemp1 + (pow(($temp1), 2));
                $akar = (sqrt($peny1)) * (sqrt($peny2));
                //echo $akar."* ";
            }
        }
        //A popular measure that compares ratings where the effects of mean and variance
        //have been removed is thePearson Correlation(PC) similarity

        //$denominator = sqrt($denominatorTemp1 * $denominatorTemp1);
        //echo $denominator.", ";
        if ($i != $activeUserId){
            if ($akar == 0)
                //there are no any movie
                $sim[$i] = NULL;
            else
                $sim[$i] = $pemb / $akar;
                //echo "<br>weight between  ", $i, " & active user is (", $sim[$i],") <br> "; //just for test
                //echo $sim[$i].", ";
                //echo "";
        }
    }


    $k=60; //for kNN   // CHANGE // IMPORTANT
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
    
    //for ($i=1; $i<=$k; $i++) 
            //echo $neighbours [$i], "-"; // just for test

    for ($i=1; $i<=$itemsCount; $i++){ // Prediction rate for each movie i that not rated by active user
        if (empty ($rate [$activeUserId][$i])){
            $T1=0;
            $T2=0;
            for ($j=1; $j<=$k; $j++){ // for neighbour j
                if (!empty($rate[$neighbours [$j]][$i])){
                    $T1 += ($rate[$neighbours [$j]][$i] - $rateAvarage[$neighbours [$j]]) * $sim [$i];
                    $T2 += abs ($sim [$i]);
                    echo $T1.", ";
                }
            }
            if ($T2 == 0) // No movie in common
                $prediction[$i] = 0;
            else
                $prediction[$i] = $duserU + ($T1/$T2);
                //echo $prediction[$i].",";
        }
    }

    $t = 1;
    $n=5; // TOP N recommendation
    for ($i=1; $i<=$n; $i++){ //select n movie
        $max = 0; //find max rates (prediction) for new movies
        for ($j=1; $j<=$itemsCount; $j++)
            if (!empty ($prediction [$j]))
                if ($prediction [$j] > $max){
                    $max = $prediction [$j];
                    $topN = $j;
                }
        $top_n [$i] = $topN;
        $prediction [$topN] = 0;

        $query2 = "SELECT nm_item,harga FROM items WHERE id='$topN' ";
        $result2 = $konek->query($query2);
        while($rowmovie = $result2->fetch_assoc()) {
            $moviename[$t] = $rowmovie ["nm_item"];
            $movieimage[$t] = $rowmovie ["harga"];
            $t++;
        }
    }

    // showing movies in the main.php	
    $j = 1;
    while ($j<=sizeof ($top_n)) {
        echo '<div class="eachMoviediv">';
        echo '<center>';
        echo '<h1>'.$movieimage[$j].'</h1>';
        echo '<br>';
        echo '</center>';
        echo '<center>';
        echo '<a class="moviename" href="movie.php?movieid='.$top_n[$j].'"> '.$moviename[$j].' </a>';
        echo '</center>';
        echo '</div>';
        $j++;
    }

    //for ($i=1; $i<=$itemsCount; $i++)
            //if (!empty ($prediction [$i]))
                    //echo "prediction for item ", $i," -> ", $prediction [$i], " <br>"; // just for test
}

function newmovies (){
    include './koneksi.php';
    //$konek = new mysqli("localhost","root","","rec");
    //Read new movies  
    $i = 0;
    $query2 = "SELECT id,nm_item,harga FROM items ORDER BY id DESC LIMIT 5";
    $result2 = $konek->query($query2);

    while($rowmovie = $result2->fetch_assoc()) {
        $movie_id[$i] = $rowmovie ["id"];
        $moviename[$i] = $rowmovie ["nm_item"];
        $movieimage[$i] = $rowmovie ["harga"];
        //
        $i++;
    }
    //if i=0 -> fetch last movie
    //if i=1 and i=2 fetch previus movies
    //its defined for 5 movies

    $j = 0;
    while ($j<=4) {
        echo '<div class="eachMoviediv">';
        echo '<h1>'.$movieimage[$j].'</h1>';
        echo '<br>';
        echo '<center>';
        echo '<a class="moviename" href="movie.php?movieid='.$movie_id[$j].'"> '.$moviename[$j].' </a>';
        echo '</center>';
        echo '</div>';
        $j++;
    }
}

?>
