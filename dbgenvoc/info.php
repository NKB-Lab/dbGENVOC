<?php
//phpinfo(); 
session_start();
// content="text/plain; charset=utf-8"
$captcha_num = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890abcdefghijklmnopqrstuvwxyz';
$captcha_num = substr(str_shuffle($captcha_num), 0, 6);
$_SESSION["code"] = $captcha_num;

DEFINE("TTF_DIR","/var/www/html/");
// Change this define to a font file that You know that You have

DEFINE("TTF_FONTFILE","BRADHITC.TTF");

 

// Text to display

DEFINE("TTF_TEXT","$captcha_num");
//DEFINE("TTF_TEXT","Hello World!");

 

$im = imagecreatetruecolor (400, 100);

$white = imagecolorallocate ($im, 255, 255, 255);

$black = imagecolorallocate ($im, 0, 0, 0);

$border_color = imagecolorallocate ($im, 50, 50, 50);
 

imagefilledrectangle($im,0,0,399,99,$white);

imagerectangle($im,0,0,399,99,$border_color);

imagettftext ($im, 30, 0, 90, 60, $black, TTF_DIR.TTF_FONTFILE,TTF_TEXT);

header ("Content-type: image/png");

imagepng ($im);

//$name="temp";
//$save ="../ocvdb/". strtolower($name) .".png";
//chmod($save,0755);
//imagepng($im, $save, 0, NULL);

// Cleanup the tempory image canvas.png

imagedestroy( $im );






?>
