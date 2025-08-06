<?php 
	session_start(); 
	$text = rand(10000,99999); 
	$_SESSION["vercode"] = $text; 
	$height = 35; 
	$width = 70;   
	$image_p = imagecreate($width, $height); 
	$blue  = imagecolorallocate($image_p, 30, 65, 171); 
	$white = imagecolorallocate($image_p, 255, 255, 255); 
	$font_size = 20; 
	imagestring($image_p, $font_size, 10,10, $text, $white); 
	imagejpeg($image_p, null, 80); 
?>