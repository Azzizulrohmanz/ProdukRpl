<?php

require 'vendor/autoload.php';

$db = new PDO('mysql:host=127.0.0.1;dbname=db_katalog', 'root', '');

// Get all products dengan foto yang tidak ada
$result = $db->query('SELECT id_produk, nama_produk, foto FROM produks');

echo "=== Fixing Missing Images ===\n";
$fixedCount = 0;

while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $filePathFull = 'public/storage/' . $row['foto'];
    
    if (!file_exists($filePathFull)) {
        // Generate new image dengan nama file sederhana
        $newFilename = 'produk/' . strtolower(str_replace(' ', '_', $row['nama_produk'])) . '.png';
        $newfull = 'storage/app/public/' . $newFilename;
        
        // Create image
        $image = imagecreatetruecolor(300, 200);
        $bgColor = imagecolorallocate($image, rand(50, 200), rand(50, 200), rand(50, 200));
        $textColor = imagecolorallocate($image, 255, 255, 255);
        
        imagefilledrectangle($image, 0, 0, 300, 200, $bgColor);
        imagestring($image, 5, 50, 90, substr($row['nama_produk'], 0, 15), $textColor);
        
        imagepng($image, $newfull);
        imagedestroy($image);
        
        // Update database
        $stmt = $db->prepare('UPDATE produks SET foto = ? WHERE id_produk = ?');
        $stmt->execute([$newFilename, $row['id_produk']]);
        
        echo "✓ Fixed: " . $row['nama_produk'] . " => " . $newFilename . "\n";
        $fixedCount++;
    }
}

echo "\nTotal fixed: " . $fixedCount . "\n";
