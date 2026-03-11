<?php

// Create image for "ayam"
$image = imagecreatetruecolor(300, 200);
$bgColor = imagecolorallocate($image, 184, 134, 11); // Dark goldenrod
$textColor = imagecolorallocate($image, 255, 255, 255);

imagefilledrectangle($image, 0, 0, 300, 200, $bgColor);
imagestring($image, 5, 115, 90, "AYAM", $textColor);

$filename = 'storage/app/public/produk/ayam.png';
imagepng($image, $filename);
imagedestroy($image);

echo 'Created: ' . $filename . PHP_EOL;
