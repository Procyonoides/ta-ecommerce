<?php include '../../config/statistik.php'; ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width">

<link rel="stylesheet" href="../../css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="../../css/style.css" type="text/css">
<link rel="stylesheet" href="../../css/font-awesome.min.css" type="text/css">
<link rel="stylesheet" href="../../plugin/bar-rating/themes/fontawesome-stars.css" type="text/css">
<link rel="stylesheet" href="../../plugin/bar-rating/themes/fontawesome-stars-o.css" type="text/css">
<link rel="stylesheet" href="../../css/star-rating.css">
<link rel="stylesheet" href="../../css/stylepaging.css">
<link rel="shortcut icon" href="../../images/favicon.ico">

<script src="../../js/jquery-3.1.1.min.js" type="text/javascript"></script>
<script src="../../js/bootstrap.js" type="text/javascript"></script>
<script src="../../js/star-rating.js" type="text/javascript"></script>
<script src="../../plugin/bar-rating/jquery.barrating.min.js" type="text/javascript"></script>
<script src="../../plugin/tinymce/tinymce.min.js" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $(document).ready(function (){
            var $inp = $('.rating2');		
            //$inp.attr('value','4');			
            $inp.rating({
                min: 0,
                max: 5,
                step: 0.1,
                size: 'xs',
                showClear: false,
                showCaption: false,
            });
        });
        $('.rating').barrating({
            theme: 'fontawesome-stars',
            onSelect: function(value, text, event) {
                // Get element id by data-id attribute
                var el = this;
                var el_id = el.$elem.data('id');

                // rating was selected by a user
                if (typeof(event) !== 'undefined') {                        
                    var split_id = el_id.split("_");
                    var id = split_id[1];  //id

                    // AJAX Request
                    $.ajax({
                        url: 'aksi_rating.php',
                        type: 'post',
                        data: {id:id,rating:value},
                        dataType: 'json',
                        success: function(data){
                            // Update average
                            var average = data['averageRating'];
                            $('#avgrating_'+id).text(average);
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