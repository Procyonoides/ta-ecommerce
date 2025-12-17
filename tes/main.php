<?php include './method4.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <title>MovieRS</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" type="text/css" href="main.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="assets/css/bootstrap-responsive.css" rel="stylesheet">
        <link href="../css/bootstrap.min.css" rel="stylesheet" media="screen">
        <script src="../js/bootstrap.min.js"></script>
        <script src="../js/jquery-3.1.1.min.js"></script>
    </head>
  
    <body>
        <header class="container">
            <div class="row">
                <h1 class="col-sm-4">Movie<span class="rstitle">RS</span></h1>
                <nav class="col-sm-8 text-right">
                    <a class="active" href="./main.php">Main Page</a>
                </nav>
            </div>
        </header>

        <div class="container">
            <p class="text1">
            Hello!
            </p>
            <div class="text3 text1 endofcontex" style="margin-top:-5px;">
                We have some recommeds for you!
            </div>
        </div>

        <div class="container">
            <div class="rcmdiv">
                <p class="rcmtitle">>Recomended Movies:</p>
                <div class="moviediv">
                    <?php recommender($id); ?>
                </div>
                <br>
                <p class="rcmtitle">>New Movies:</p>

                <div class="moviediv">
                    <?php newmovies(); ?>
                </div>
            </div>
        </div>
        <br><br>
    </body>
</html>
