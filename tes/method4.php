<?php
include './koneksi.php';
function recommender($activeUserId){
    //retrive variables from item.php
    //
    //$activeUserId = 2; // it must retrive from website

    //information for konekecting to database
    /*$host = "localhost";
    $dbname = "simplers";
    $dbusername = "root";
    $dbpassword = "";*/

    //////////////////////////////////////////////////////////////////////
    //creat rating matrix
    //$konek = new mysqli($host,$dbusername,$dbpassword,$dbname);
    $query1 = "SELECT item_id, userid, rating FROM rating";

    $usersCount = 1;
    $itemsCount = 1;

    if ($result = $konek->query($query1)) {
        while ($row = $result->fetch_assoc()) {
            $uId = $row["userid"];
            $mId = $row["item_id"];
            $rating[$uId][$mId] = $row["rating"];
            if ($uId > $usersCount)
                $usersCount = $uId;
            if ($mId > $itemsCount)
                $itemsCount = $mId;
        }
    }
    //just for test
    //for ($i=1; $i<=$usersCount; $i++){ //ID fields in the database start from 1 so I started matrix indexes from 1 too!
        //for ($j=1; $j<=$itemsCount; $j++){
            //echo "user ", $i, " rating for ", $j, " is" ;
            //if (empty($rating[$i][$j]))
                //echo " NULL";
            //else
                //echo " ", $rating[$i][$j];
            //echo "<br>";
        //}
        //echo "-----------------------------------";
        //echo "<br>";
    //}

    ////////////////////////////////////////////////////////////////////
    //calculating of each user Simulation (weight) to active user

    //avarage of ratings for active user
    $sum = 0;
    $count = 0;
    for ($i=1; $i<=$itemsCount; $i++){
        if (!empty($rating[$activeUserId][$i])){
            $sum = $sum + $rating[$activeUserId][$i];
            $count++;
        }
    }
    if ($count == 0)
        $ActiveUserAvarage = NULL;
    else{
        $tempAvg = $sum/$count;
        $ActiveUserAvarage = $tempAvg; // avarage of each user ratings
    }

    //
    for ($i=1; $i<=$usersCount; $i++){
        $sum = 0; //for calculating avarage of user ratings
        $count = 0; //for calculating avarage of user ratings

        //Avarage for each user
        if ($i != $activeUserId){
            for ($j=1; $j<=$itemsCount; $j++){
                if (!empty($rating[$i][$j])){
                    $sum = $sum + $rating[$i][$j];
                    $count++;
                }
            }
            if ($count == 0)
                $ActiveUserAvarage = NULL;
            else {
                $tempAvg = $sum/$count;
                $ratingAvarage[$i] = $tempAvg; // avarage of each user ratings
            }
            //echo "avarage ", $i, " ", $ratingAvarage[$i], "<br>"; // just for test
        }		
        $numerator = 0;
        $denominatorTemp1 = 0;
        $denominatorTemp2 = 0;
        for ($j=1; $j<=$itemsCount; $j++){
            if (!empty($rating[$activeUserId][$j]) && !empty($rating[$i][$j]) && $i != $activeUserId){  //reviwe C set in the article! (weight calculation for find kNN)
                $temp1 = $rating[$activeUserId][$j] - $ActiveUserAvarage;
                $temp2 = $rating[$i][$j] - $ratingAvarage[$i];
                $temp3 = $temp1*$temp2;
                $numerator = $numerator + $temp3;
                $denominatorTemp1 = $denominatorTemp1 + ($temp1*$temp1);
                $denominatorTemp2 = $denominatorTemp2 + ($temp2*$temp2);	
            }
        }
        //A popular measure that compares ratings where the effects of mean and variance
        //have been removed is thePearson Correlation(PC) similarity

        $denominator = sqrt($denominatorTemp1 * $denominatorTemp1);
        if ($i != $activeUserId){
            if ($denominator == 0)
                //there are no any item
                $sim[$i] = NULL;
            else
                $sim[$i] = $numerator / $denominator;
            //echo "weight between  ", $i, " & active user is (", $sim[$i],") <br> "; //just for test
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

    for ($i=1; $i<=$itemsCount; $i++){ // Prediction rating for each items i that not ratingd by active user
        if (empty ($rating [$activeUserId][$i])){
            $T1=0;
            $T2=0;
            for ($j=1; $j<=$k; $j++){ // for neighbour j
                if (!empty($rating[$neighbours [$j]][$i])){
                    $T1 = $T1 + ($rating[$neighbours [$j]][$i] - $ratingAvarage[$neighbours [$j]] ) * $sim [$neighbours [$j]];
                    $T2 = $T2 + abs ($sim [$neighbours [$j]]);
                }
            }
            if ($T2 == 0) // No items in common
                $prediction[$i] = 0;
            else
                $prediction[$i] = $ActiveUserAvarage + ($T1/$T2);
        }
    }

    $t = 1;
    $n=5; // TOP N recommendation
    for ($i=1; $i<=$n; $i++){ //select n item
        $max = 0; //find max ratings (prediction) for new items
        for ($j=1; $j<=$itemsCount; $j++)
            if (!empty ($prediction [$j]))
                if ($prediction [$j] > $max){
                    $max = $prediction [$j];
                    $topN = $j;
                }
        $top_n [$i] = $topN;
        $prediction [$topN] = 0;

        $query2 = "SELECT nm_item,cover FROM items WHERE id='$topN' ";
        $result2 = $konek->query($query2);
        while($rowitems = $result2->fetch_assoc()) {
            $itemname[$t] = $rowitems ["nm_item"];
            $itemimage[$t] = $rowitems ["cover"];
            $t++;
        }
    }

    // showing items in the main.php	
    $j = 1;
    while ($j<=sizeof ($top_n)) {
        echo '<div class="eachMoviediv">';
        echo '<center>';
        echo '<img class="itemimg" src="'.$itemimage[$j].'"/>';
        echo '<br>';
        echo '</center>';
        echo '<center>';
        echo '<a class="itemname" href="item.php?itemid='.$top_n[$j].'"> '.$itemname[$j].' </a>';
        echo '</center>';
        echo '</div>';
        $j++;
    }
    
    //for ($i=1; $i<=$itemsCount; $i++)
        //if (!empty ($prediction [$i]))
            //echo "prediction for item ", $i," -> ", $prediction [$i], " <br>"; // just for test
}

function newitems (){
    //Read new items  
    $i = 0;
    $query2 = "SELECT id,name,image FROM items ORDER BY id DESC LIMIT 5";
    $result2 = $konek->query($query2);

    while($rowitems = $result2->fetch_assoc()) {
        $item_id[$i] = $rowitems ["id"];
        $itemname[$i] = $rowitems ["nm_item"];
        $itemimage[$i] = $rowitems ["cover"];
        //
        $i++;
    }
    //if i=0 -> fetch last item
    //if i=1 and i=2 fetch previus items
    //its defined for 5 items

    $j = 0;
    while ($j<=4) {
        echo '<div class="eachMoviediv">';
        echo '<img class="itemimg" src="'.$itemimage[$j].'"/>';
        echo '<br>';
        echo '<center>';
        echo '<a class="itemname" href="item.php?itemid='.$item_id[$j].'"> '.$itemname[$j].' </a>';
        echo '</center>';
        echo '</div>';
        $j++;
    }
}

?>
