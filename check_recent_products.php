<?php

require 'vendor/autoload.php';

$db = new PDO('mysql:host=127.0.0.1;dbname=db_katalog', 'root', '');
$result = $db->query('SELECT id_produk, nama_produk, foto FROM produks ORDER BY id_produk DESC LIMIT 5');

echo "=== 5 Produk Terakhir ===\n";
while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: " . $row['id_produk'] . " | Nama: " . $row['nama_produk'] . " | Foto: " . $row['foto'] . "\n";
    
    // Check if file exists
    $filePath = 'public/storage/' . $row['foto'];
    $exists = file_exists($filePath) ? "✓ EXISTS" : "✗ NOT FOUND";
    echo "  File: " . $filePath . " => " . $exists . "\n";
}
