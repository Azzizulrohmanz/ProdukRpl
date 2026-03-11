<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'id_user' => 1,
                'nama_produk' => 'Laptop Gaming',
                'deskripsi' => 'Laptop gaming dengan spesifikasi tinggi untuk gaming maksimal',
                'foto' => 'produk/laptop.png',
                'tanggal_upload' => now()->format('Y-m-d'),
            ],
            [
                'id_user' => 1,
                'nama_produk' => 'Mouse Wireless',
                'deskripsi' => 'Mouse wireless ergonomis dengan presisi tinggi',
                'foto' => 'produk/mouse.png',
                'tanggal_upload' => now()->format('Y-m-d'),
            ],
            [
                'id_user' => 1,
                'nama_produk' => 'Mechanical Keyboard',
                'deskripsi' => 'Keyboard mekanik RGB dengan switch cherry MX',
                'foto' => 'produk/keyboard.png',
                'tanggal_upload' => now()->format('Y-m-d'),
            ],
        ];

        foreach ($products as $product) {
            Produk::create($product);
        }
    }
}
