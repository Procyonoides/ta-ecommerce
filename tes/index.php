<?php
include "../config/koneksi.php";
?>
<html>
    <head>
        <title>5 Star Rating system with jQuery, AJAX, and PHP</title>

        <!-- CSS -->
        <link href="style.css" type="text/css" rel="stylesheet" />
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width">
        <title>Item Detail | Gaafisto</title>
        <link rel="stylesheet" href="../css/bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="../css/style.css" type="text/css">
        <link rel="stylesheet" href="../css/font-awesome.min.css" type="text/css">
        <link rel="shortcut icon" href="../images/favicon.ico">
        <link rel="stylesheet" href="../css/star-rating.css">
        <link rel="stylesheet" href="../css/font-awesome.min.css">
        <link rel="stylesheet" href="../plugin/bar-rating/themes/fontawesome-stars.css" type="text/css">
        
        <script src="../js/jquery-3.1.1.min.js" type="text/javascript"></script>
        <script src="../js/bootstrap.js" type="text/javascript"></script>
        <script src="../js/star-rating.js" type="text/javascript"></script>
        <script src="../plugin/bar-rating/jquery.barrating.min.js" type="text/javascript"></script>
        <script type="text/javascript">
        $(function() {
            $('.rating').barrating({
                theme: 'fontawesome-stars',
                onSelect: function(value, text, event) {

                    // Get element id by data-id attribute
                    var el = this;
                    var el_id = el.$elem.data('id');

                    // rating was selected by a user
                    if (typeof(event) !== 'undefined') {
                        
                        var split_id = el_id.split("_");

                        var postid = split_id[1];  // postid

                        // AJAX Request
                        $.ajax({
                            url: 'rating_ajax.php',
                            type: 'post',
                            data: {postid:postid,rating:value},
                            dataType: 'json',
                            success: function(data){
                                // Update average
                                var average = data['averageRating'];
                                $('#avgrating_'+postid).text(average);
                            }
                        });
                    }
                }
            });
        });
        
        $(document).ready(function() {
            // remove the selection on the dropdown menu
            $('.rating').val([]);
            // remove all "selectec" css to show as "unselected" by default
            $(".br-widget a").removeClass('br-selected');
            // remove default "selected text", if any
            $(".br-current-rating").empty();
        });
        </script>
    </head>
    <body>
        <div class="content">

            <?php
            $userid = $_SESSION['ids'];
            $query = "SELECT * FROM items";
            $result = mysqli_query($konek,$query);
            while($r = mysqli_fetch_array($result)){
                $id_item    = $r['id'];
                $item_id    = $r['item_id'];
                $cover      = $r['cover'];
                $nm_item    = $r['nm_item'];
                $kategori   = $r['kategori'];;
                $brand      = $r['brand'];;
                $harga      = $r['harga'];;
                $deskripsi  = $r['deskripsi'];
                //$link = $row['link'];

                // User rating
                $query = "SELECT * FROM rating WHERE item_id=".$id_item." and userid=".$userid;
                $userresult = mysqli_query($konek, $query) or die(mysqli_error());
                $fetchRating = mysqli_fetch_array($userresult);
                $rating = $fetchRating['rating'];

                // get average
                $query = "SELECT ROUND(AVG(rating),1) as averageRating FROM rating WHERE item_id=".$id_item;
                $avgresult = mysqli_query($konek, $query) or die(mysqli_error());
                $fetchAverage = mysqli_fetch_array($avgresult);
                $averageRating = $fetchAverage['averageRating'];

                if($averageRating <= 0){
                    $averageRating = "0.0";
                }
            ?>
                <div class="post">
                    <h1><a href='#' class='link' target='_blank'><?php echo $title; ?></a></h1>
                    <div class="post-text">
                        <?php echo $content; ?>
                    </div>
                    
                    <div class="post-action">
                        <!-- Rating -->
                        <select class='rating' id='rating_<?php echo $id_item; ?>' data-id='rating_<?php echo $id_item; ?>'>
                            <option value="1" >1</option>
                            <option value="2" >2</option>
                            <option value="3" >3</option>
                            <option value="4" >4</option>
                            <option value="5" >5</option>
                        </select>
                        <div style='clear: both;'></div>
                        Average Rating : <span id='avgrating_<?php echo $id_item; ?>'><?php echo $averageRating; ?></span>

                        <!-- Set rating -->
                        <script type='text/javascript'>
                        $(document).ready(function(){
                            $('#rating_<?php echo $id_item; ?>').barrating('set',<?php echo $rating; ?>);
                        });
                        </script>
                    </div>
                </div>
            <?php
                }
            ?>
        </div>       
    </body>
</html>
