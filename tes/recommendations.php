<?php
	session_start();
	include_once '../config/koneksi.php';
	$userid = $_SESSION['ids'];
	$query = array();
	$totalitem = 1000;

	//fetch movies rated by user
	$query = mysql_query("SELECT item_id, rating from rating where userid = '$userid' and id <= '$totalitem'");

	$i = 0;
	$res = array();
        while($row = mysql_fetch_assoc($query) )
        {
                $res[$i]['id'] = $row['id'];
                $res[$i]['rating'] = $row['rating'];
                $i++;
        }

	$result = array();

	if( $i == 0 )	//for a new registered user
	{
	
        	$query_itemDetails = mysql_query("select * from items order by id desc limit 20;");
	        $movieDetails = array(); //final movieDetails are stored
	
        	$i = 0;
	        while( $line = mysql_fetch_assoc($query_itemDetails) )
        	{
		
                	$movieDetails[$i]['nm_item'] = $line['nm_item'];
	                $movieDetails[$i]['kategori'] = $line['kategori'];
        	        $movieDetails[$i]['brand'] = $line['brand'];
                	$movieDetails[$i]['harga'] = $line['harga'];
        	        $i++;
        	}
	
	}
	else	// for existing user
	{

	//optimized query
	//$q = mysql_query("select m.movieId as movieId,m.movieTitle as movieTitle from ratingDetails as r right join movieProfile as m on r.movieId = m.movieId where r.movieId is NULL and r.userId = \'$userid\' and m.movieId <= \'$totalMovies\';");

		//fetch movies not rated by user
		$q = mysql_query("SELECT id,m_item from items where id <= '$totalitem' and id not in(SELECT item_id from rating where userid = '$userid' and id <= '$totalMovies')");//list of movies not watched by that user
	
		$i = 0;
		$col = array();	//stores movies not seen	
		while($row = mysql_fetch_assoc($q)){
                    $col[$i]['id'] = $row['id'];
                    $col[$i]['nm_item'] = $row['nm_item'];
                    $i++;
		}

		$weighted_average_array = array();
		$indexes = array();
		for($i =0;$i <= $totalitem;$i++){
                    $weighted_average_array[$i] = -10000;
                    $indexes[$i] = $i;
		}

		for($i=0;$i < sizeof($col);$i++){
                    $final_score = 0;
                    $total_similiarity = 0;			
                    for($j=0;$j < sizeof($res);$j++){
                        $mId1 = $col[$i]['id'];
                        $mId2 = $res[$j]['id'];
                        $score_query = mysql_query("SELECT score from similarityDetails where (mId1 = '$mId1' and mId2 = '$mId2') or (mId1 = '$mId2' and mId2 = '$mId1')");

                        $sq = mysql_fetch_array($score_query, MYSQL_NUM );
                        $score = $sq[0];
                        $final_score += $score*$res[$j]['rating'];
                        $total_similarity += $score;
                    }

                    $final_score /= $total_similarity;
                    $weighted_average_array[$col[$i]['id']] = $final_score;
		}

		array_multisort($weighted_average_array,$indexes);


	//---------------------------------------------------------------------------TODO
	/* after sorting w_a_a, the required indexes havve to be movieIds but as of now, indexes starting from 0,....19 are being fetched.*/
	//------------------------------------------------------------------
		$indexes = array_reverse($indexes);
		$result = array_slice($indexes,0,20);
	
		
		$result = implode(",",$result);
		$query_movieDetails = mysql_query("select * from items where id in ($result) order by id desc;");
		$movieDetails = array(); //final movieDetails are stored

		$i = 0;
		while( $line = mysql_fetch_assoc($query_movieDetails) )
		{
			$movieDetails[$i]['nm_item'] = $line['nm_item'];
			$movieDetails[$i]['kategori'] = $line['kategori'];
			$movieDetails[$i]['brand'] = $line['brand'];
			$i++;
		}
	}
?>

<!DOCTYPE html>
<html>
<head>
  	<title>WhatToWatch</title>
  	<!-- core CSS -->
  	<link href="css/bootstrap1.min.css" rel="stylesheet">
  	<link href="css/styles.css" rel="stylesheet">
  	<link rel="stylesheet" href="style.css" type="text/css" />
</head>

<body>

<!-- header start -->
<header id="header">
  	<nav id="main-nav" class="navbar navbar-default navbar-fixed-top" role="banner">
    	<div class="container">
      		<div class="navbar-header">
        		<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
	          	<span class="sr-only">Toggle navigation</span>
        	  	<span class="icon-bar"></span>
          		<span class="icon-bar"></span>
	          	<span class="icon-bar"></span>
        		</button>
        		<a class="navbar-brand" href="#"><span style="font-size: 35px;color: #FFF;line-height: 1em;font-weight: bold;">WhatToWatch</span></a>
	      	</div>

      		<!-- menu items -->
	      <div class="collapse navbar-collapse navbar-right">
        		<ul class="nav navbar-nav">
	        	<li class="scroll"><a href="index.php">Home</a></li>
		       	<li class="scroll"><a href="movielist.php">Movie List</a></li>
			<li class="scroll"><a href="movieRated.php">Rated Movies</a></li>
			<li class="scroll"><a href="ratingInput.php">Rate More</a></li>
		        <li class="scroll"><a href="logout.php">Logout</a></li>
        		</ul>
      	      </div>
    	</div>
    	<!--.container end-->
  	</nav>
  	<!--nav end-->
</header>
<!--header end-->


	<div style="margin-left:30px"><b>Your Recommendations:</b></div>

	<?php	
		foreach($movieDetails as $movie)
		{
	?>
	<div class="well well-small">
		<article>
			<header>
				<h4> <?php echo $movie['nm_item']?> </h4> 
			</header>

		   <div>
			 <div class="row-fluid">
			 <div class="span12">
				<div class="span2">
					<img src="<?php if( is_null($movie['posterUrl'])) echo "./hollywood.gif"; else echo $movie['posterUrl']; ?> " height = "113" width = "150" class="img-polaroid poster">
				</div>
				<div class="span8">
				    <div class="row-fluid">
						<div class="span2">
						   <strong> Director: </strong>
						</div>
						<div class="span10">
							<?php echo $movie['kategori']?>
						</div>
					</div>

					<div class="row-fluid">
						<div class="span2">
							<strong> Runtime:</strong>
						</div>
						<div class="span10">
							<?php echo $movie['brand'] ?>
						</div>
					 </div>

					<div class="row-fluid">
						<div class="span2">
						   <strong>  Plot:</strong>
						</div>
						<div class="span10">
							<?php echo $movie['plot'] ?>
						</div>
					</div>
				</div>
			</div>
		        </div> <!-- extra movie data div -->
		</div>
		</article>
	</div>



	<?php 	} ?>
	
	<!--footer start -->
 	<div id="footerRelative">
	Developed by 
		<b><a href = "https://www.facebook.com/anshul.garg.52643?fref=ts">Anshul Garg</a> & 
		<a href="https://www.facebook.com/pulkit.aggarwal.9?fref=ts">Pulkit Aggarwal</a></b>
	</div>	
	<!-- footer end -->

</body>
</html>
