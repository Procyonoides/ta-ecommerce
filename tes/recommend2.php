<?php
session_start();
include_once '../config/koneksi.php';
$userid = $_SESSION['ids'];
$query = array();
$totalItems = 1000;
$query = mysql_query("SELECT item_id, rating FROM rating WHERE userid = '$userid' AND item_id <= '$totalItems'");

 $i = 0;
 $res = array();
    while($row = mysql_fetch_assoc($query) ){
        $res[$i]['item_id'] = $row['item_id'];
        $res[$i]['rating'] = $row['rating'];
        $i++;
    }

$result = array();
if( $i == 0 ){	//for a new registered user
    $q = mysql_query("SELECT nm_item FROM items ORDER BY id DESC LIMIT 10");
    $i;
    while( $line = mysql_fetch_assoc( $q ))
    {
        $result[$i] = $line['nm_item'];
        $i++;
    }
}
else{	// for existing user

    //optimized query
    //$q = mysql_query("select m.movieId as movieId,m.movieTitle as movieTitle from ratingDetails as r right outer join movieProfile as m on r.movieId = m.movieId where r.movieId is NULL and r.userId = '$userid' and m.movieId <= '$totalMovies';");
    $q = mysql_query("SELECT id, nm_item FROM items WHERE  id <= '$totalItems' "
            . "AND id NOT IN('SELECT item_id FROM rating WHERE userid = '$userid' and movieId <= '$totalItems'')");//list of movies not watched by that user

    //echo count($q);
    $i = 0;
    $col = array();	//stores movies not seen
    while($row = mysql_fetch_assoc($q)){
        $col[$i]['id'] = $row['id'];
        $col[$i]['nm_item'] = $row['nm_item'];
        $i++;
    }

    //echo count($col);	
    $weighted_average_array = array();
    for($i=0;$i < sizeof($col);$i++){
        $final_score = 0;
        $total_similiarity = 0;
        for($j=0;$j < sizeof($res);$j++)
        {
            $mId1 = $col[$i]['id'];
            $mId2 = $res[$j]['id'];
            $score_query = mysql_query("SELECT score from similarityDetails where (mId1 = '$mId1' and mId2 = '$mId2') or (mId1 = '$mId2' and mId2 = '$mId1')");
            //$score = mysql_query("SELECT score from similarityDetails where (mId1 = '$col[$i][\'movieId\']' and mId2 = '$res[$j]['movieId']\') or (mId1 = \'$res[$j]['movieId']\' and mId2 = \'$col[$i]['movieId']\')");

            $sq = mysql_fetch_array($score_query, MYSQL_NUM );
            $score = $sq[0];
            $final_score += $score*$res[$j]['rating'];
            $total_similarity += $score;
        }

        $final_score /= $total_similarity;
        //$weighted_average_array[$col[$i]['movieTitle']] = $final_score;
        $weighted_average_array[$col[$i]['movieId']] = $final_score;
    }

    array_multisort($weighted_average_array,SORT_DESC);

    $result = array_keys($weighted_average_array);
    $result = array_slice($result,0,20);

    $result = implode(",",$result);
    $query_movieDetails = mysql_query("SELECT * FROM items WHERE id IN ($result);");
    $movieDetails = array(); //final movieDetails are stored

    $i = 0;
    while( $line = mysql_fetch_assoc($query_movieDetails) )
    {
            $movieDetails[$i]['nm_item'] = $line['nm_item'];
            $movieDetails[$i]['brand'] = $line['brand'];
            $movieDetails[$i]['kategori'] = $line['kategori'];
            $movieDetails[$i]['harga'] = $line['harga'];
            $i++;
    }
//	echo sizeof($result);
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>cleartuts - Login & Registration System</title>
<link rel="stylesheet" href="style.css" type="text/css" />
</head>
<body>
Your Recommendations:
<table style="width:100%">
	<?php	
	foreach($movieDetails as $movie)
	{
		?>
		<tr>
		<td><img src="<?php if( is_null($movie['posterUrl'])) echo "./hollywood.gif"; else echo $movie['posterUrl']; ?>" height="120" width="100"</td>
		<td>
			Nama Item: <?php echo $movie['nm_item'];?><br/>
			Merk: <?php echo $movie['brand'];?><br/>
			Kategori: <?php echo $movie['kategori'];?><br/>
			Harga: <?php echo $movie['harga'];?> <br/>
		</td>	
		</tr>
		<?php } ?>
</table>

<div>    
<div style=" text-align : center;bottom: 5px; width :100%;font-size : 20px">
Developed by 
<b><a href = "https://www.facebook.com/anshul.garg.52643?fref=ts">Anshul Garg</a> & 
<a href="https://www.facebook.com/pulkit.aggarwal.9?fref=ts">Pulkit Aggarwal</a></b>
</div>
</div>
</body>
</html>
