<?php
session_start();
$captcha_num = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890abcdefghijklmnopqrstuvwxyz';
$captcha_num = substr(str_shuffle($captcha_num), 0, 6);
$_SESSION["code"] = $captcha_num;
//echo exec('whoami');
// Change this defines to where Your fonts are stored

DEFINE("TTF_DIR","/var/www/html/dbgenvoc/");

// Change this define to a font file that You know that You have

DEFINE("TTF_FONTFILE","BRADHITC.TTF");

// Create the canvas

$canvas = imagecreate( 200, 100 ); 

// Define the colours to use

$black = imagecolorallocate( $canvas, 0, 0, 0 ); 

$white = imagecolorallocate( $canvas, 255, 255, 255 ); 

// Create a rectangle and fill it white

imagefilledrectangle( $canvas, 0, 0, 200, 100, $white ); 

// The path to the font

//$font = "verdana.ttf";
//$font = "BRADHITC.TTF";
//$font = "FRSCRIPT.TTF";

// The text to use

//$text = "House";
$text=$_SESSION["code"];

// The font size

$size = "30";  

// Set the path to the image to watermark

$input_image = "sample.png";

// Calculate the size of the text

// If php has been setup without ttf support this will not work.

$box = imagettfbbox( $size, 0,  TTF_DIR.TTF_FONTFILE, $text ); 
//$box = imagettfbbox( $size, 0, $font, $text ); 

$x = (200 - ($box[2] - $box[0])) / 2; 

$y = (100 - ($box[1] - $box[7])) / 2; 

$y -= $box[7]; 

// Add the text to the image

imageTTFText( $canvas, $size, 0, $x, $y, $black, TTF_DIR.TTF_FONTFILE, $text ); 
//imageTTFText( $canvas, $size, 0, $x, $y, $black, $font, $text ); 
//imageTTFText( $canvas, 30, 0, 90, 60, $black, $font, $text ); 

// Make white transparent

imagecolortransparent ( $canvas, $white ); 

// Save the text image as temp.png
header( "Content-type: image/png" );

//imagepng( $canvas, "temp.png" ); 
imagepng( $canvas);
$name="temp"; 
$save ="../dbgenvoc/". strtolower($name) .".png";
chmod($save,0755);
imagepng($canvas, $save, 0, NULL);

// Cleanup the tempory image canvas.png

ImageDestroy( $canvas ); 

// Read in the text watermark image

$watermark = imagecreatefrompng( "temp.png" ); 

// Returns the width of the given image resource 

$watermark_width = imagesx( $watermark );

//Returns the height of the given image resource   

$watermark_height = imagesy( $watermark );   

$image = imagecreatetruecolor( $watermark_width, $watermark_height );   

$image = imagecreatefromjpeg( $input_image );

// Find the size of the original image and read it into an array     

$size = getimagesize( $input_image ); 

// Set the positions of the watermark on the image

$dest_x = $size[0] - $watermark_width - 100;   

$dest_y = $size[1] - $watermark_height - 200;   

imagecopymerge($image, $watermark, $dest_x, $dest_y, 0, 0, $watermark_width, $watermark_height, 50);  

// Save the watermarked image as watermarked.jpg

imagejpeg( $image, "watermarked.jpg" );

// Clear the memory of the tempory image    

imagedestroy( $image );   

imagedestroy( $watermark );   

// Delete the text watermark image

//unlink( "temp.png"); 

?>
