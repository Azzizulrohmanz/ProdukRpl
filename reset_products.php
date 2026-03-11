<?php

require 'vendor/autoload.php';

$db = new PDO('mysql:host=127.0.0.1;dbname=db_katalog', 'root', '');

// Delete all produks
$db->exec('DELETE FROM produks');

echo "Semua produk berhasil dihapus dari database\n";

// Insert produk baru dengan file yang ada
$products = [
    [
        'id_user' => 1,
        'nama_produk' => 'Laptop Gaming',
        'deskripsi' => 'Laptop gaming dengan spesifikasi tinggi untuk gaming maksimal',
        'foto' => 'produk/laptop.png',
        'tanggal_upload' => date('Y-m-d'),
    ],
    [
        'id_user' => 1,
        'nama_produk' => 'Mouse Wireless',
        'deskripsi' => 'Mouse wireless ergonomis dengan presisi tinggi',
        'foto' => 'produk/mouse.png',
        'tanggal_upload' => date('Y-m-d'),
    ],
    [
        'id_user' => 1,
        'nama_produk' => 'Mechanical Keyboard',
        'deskripsi' => 'Keyboard mekanik RGB dengan switch cherry MX',
        'foto' => 'produk/keyboard.png',
        'tanggal_upload' => date('Y-m-d'),
    ],
];

foreach ($products as $p) {
    $stmt = $db->prepare('INSERT INTO produks (id_user, nama_produk, deskripsi, foto, tanggal_upload, created_at, updated_at) 
                         VALUES (?, ?, ?, ?, ?, NOW(), NOW())');
    $stmt->execute([$p['id_user'], $p['nama_produk'], $p['deskripsi'], $p['foto'], $p['tanggal_upload']]);
    echo "Produk '" . $p['nama_produk'] . "' berhasil ditambahkan\n";
}
