   
<!DOCTYPE html>
<html lang="en">

  <head>
    <title>RateYo - Scratchpad</title>
    <meta charset="utf-8"></meta>
    <script src="../plugin/RateYo/jquery.rateyo.min.css" type="text/javascript"></script>

    
    
</head>
  <body>

    <div>
      <div class="counter" style="float: left;
                            font-weight: bold;
                            margin-left: 10px;
                            margin-top: 7px;"></div>
      <div style="clear: both"></div>
    </div>
	<-- Readonly -->
	<div id="rateYoo"></div>
	
	<-- Precision -->
	<div id="rateYoPre"></div>
	
	<-- Multicolor -->
	<div id="rateYoMc"></div>	
	<script src="../js/jquery-3.1.1.min.js" type="text/javascript"></script>
    <script src="../plugin/RateYo/jquery.rateyo.min.js" type="text/javascript"></script>

    <script>	  
	/* Javascript Readonly*/ 
	$(function () {	 
	  $("#rateYoo").rateYo({
		rating: 3.2,
		readOnly: true
	  });
	});
	
	/* Javascript Precision*/ 
	$(function () { 
	  $("#rateYoPre").rateYo({
		rating: 4.25,
		precision: 2,
	  });
	});
	// Getter
	var normalFill = $("#rateYoPre").rateYo("option", "precision"); //returns 2	 
	// Setter
	$("#rateYoPre").rateYo("option", "precision", 3); //returns a jQuery Element
	
	/* Javascript Multicolor*/ 
	$(function () { 
	  $("#rateYoMc").rateYo({ 
		rating    : 1.6,
		spacing   : "5px",
		multiColor: { 
		  "startColor": "#FF0000", //RED
		  "endColor"  : "#00FF00"  //GREEN
		}
	  }); 
	});
	// Getter
	var ratedFill = $("#rateYoMc").rateYo("option", "multiColor"); //returns `Object` 
	// Setter
	$("#rateYoMc").rateYo("option", "multiColor", false); // disables multi color rating and returns a jQuery Element
    </script>
  </body>
</html>
