<?php

require 'vendor/autoload.php';

$db = new PDO('mysql:host=127.0.0.1;dbname=db_katalog', 'root', '');
$result = $db->query('SELECT id_produk, nama_produk, foto FROM produks WHERE nama_produk LIKE "%ayam%" ORDER BY id_produk');

echo "=== Produk 'ayam' ===\n";
while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: " . $row['id_produk'] . " | Nama: " . $row['nama_produk'] . " | Foto: " . $row['foto'] . "\n";
}
