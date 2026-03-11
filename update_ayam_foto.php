<?php

require 'vendor/autoload.php';

$db = new PDO('mysql:host=127.0.0.1;dbname=db_katalog', 'root', '');

$stmt = $db->prepare('UPDATE produks SET foto = ? WHERE nama_produk = ?');
$stmt->execute(['produk/ayam.png', 'ayam']);

echo "Database updated: produk 'ayam' sekarang menggunakan foto 'produk/ayam.png'\n";
