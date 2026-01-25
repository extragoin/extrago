<?php
include_once '../modules/session.php';
session_start();
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); 
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); 

$im = @imagecreatefromjpeg("captcha.jpg"); 
$rand = mt_rand(1000,99999);


ImageString($im, 5, 2, 2,$rand, ImageColorAllocate ($im, 0, 0, 0));
$_SESSION['captcha'] = $rand;


Header ('Content-type: image/jpeg');
imagejpeg($im,NULL,100);
ImageDestroy($im);
?>