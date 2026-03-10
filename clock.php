<?php 
date_default_timezone_set('Asia/Manila'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700" rel="stylesheet">
    <title>Clock In</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 
	<link href="//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.min.css" rel="stylesheet" type="text/css" />

	<link rel="stylesheet" href="dist/css/clock.css">
	<style>
	input::-webkit-outer-spin-button,
	input::-webkit-inner-spin-button {
		-webkit-appearance: none;
		margin: 0;
	}
	</style>
</head>
<body>
 <div class="alert" id='alert' role="alert">
 <center>
	<span id="message">Test alert content</span>
</center>
</div>
<div class="row">
<div class="col-lg-5" style="height: 520px;">
<div class = "clock disabled">
<p id="time"></p><p class="clockLabel"><?php echo date('l, m/d/Y');?></p>
</div>

<div class="buttons">
	<div style="display: table-cell; margin:auto"> 
		<button id="clockbutton" class="btn btn-sq-lg btn-success" disabled="disabled">
			<i class="fa fa-sign-in fa-5x"></i>
			<p style="font-size: 25px; margin-top: 12px;">Clock In</p>
		</a>
	</div>
</div>


</div>
<div class="col-lg-1"></div>
<div class="col-lg-4 disabled" id="pinpad" > 
  <form id="validate" method="get" onsubmit ="validateID(event)" autocomplete="off">
    <input type="text" name='text' id="text" maxlength="6" /></br>
	<p>&nbsp;</p>
    <input type="button" value="1" id="1" class="pinButton calc"/>
    <input type="button" value="2" id="2" class="pinButton calc"/>
    <input type="button" value="3" id="3" class="pinButton calc"/><br>
    <input type="button" value="4" id="4" class="pinButton calc"/>
    <input type="button" value="5" id="5" class="pinButton calc"/>
    <input type="button" value="6" id="6" class="pinButton calc"/><br>
    <input type="button" value="7" id="7" class="pinButton calc"/>
    <input type="button" value="8" id="8" class="pinButton calc"/>
    <input type="button" value="9" id="9" class="pinButton calc"/><br>
    <input type="button" value="Clear" id="clear" class="pinButton clear"/>
    <input type="button" value="0" id="0 " class="pinButton calc"/>
    <input type="submit" value="Enter" id="enter" class="pinButton enter"/>
  </form>
</div>
</div>
<script src="dist/js/clock.js"></script>
</body>
</html>