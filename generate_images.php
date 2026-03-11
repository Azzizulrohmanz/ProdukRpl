<?php

$products = [
    ['name' => 'Laptop', 'color' => [70, 130, 180]],
    ['name' => 'Mouse', 'color' => [220, 20, 60]],
    ['name' => 'Keyboard', 'color' => [34, 139, 34]],
];

$uploadDir = 'storage/app/public/produk/';

foreach ($products as $prod) {
    $image = imagecreatetruecolor(300, 200);
    $bgColor = imagecolorallocate($image, $prod['color'][0], $prod['color'][1], $prod['color'][2]);
    $textColor = imagecolorallocate($image, 255, 255, 255);
    
    imagefilledrectangle($image, 0, 0, 300, 200, $bgColor);
    imagestring($image, 5, 80, 90, $prod['name'], $textColor);
    
    $filename = $uploadDir . strtolower(str_replace(' ', '_', $prod['name'])) . '.png';
    imagepng($image, $filename);
    imagedestroy($image);
    echo 'Created: ' . $filename . PHP_EOL;
}

echo 'Sample images created successfully!' . PHP_EOL;
