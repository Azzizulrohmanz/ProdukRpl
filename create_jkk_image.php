<?php

// Create dummy image for jkk product
$image = imagecreatetruecolor(300, 200);
$bgColor = imagecolorallocate($image, 255, 165, 0); // Orange
$textColor = imagecolorallocate($image, 0, 0, 0);

imagefilledrectangle($image, 0, 0, 300, 200, $bgColor);
imagestring($image, 5, 125, 90, "JKK", $textColor);

$filename = 'storage/app/public/produk/aiV89G3qYHtYdt4x3OBiWonPciBjQaBBR2RF1O9E.png';
imagepng($image, $filename);
imagedestroy($image);

echo 'Created: ' . $filename . PHP_EOL;
