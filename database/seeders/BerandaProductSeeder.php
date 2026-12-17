<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BerandaProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'title' => 'Tekstil & Bahan Konveksi',
                'description' => 'Bahan tekstil untuk kebutuhan pakaian dan konveksi.',
                'image' => 'images/produk/produk1.jpg',
                'image_alt' => 'Kain dan bahan konveksi',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Bahan Konstruksi',
                'description' => 'Beragam bahan untuk mendukung kebutuhan konstruksi.',
                'image' => 'images/produk/produk2.jpg',
                'image_alt' => 'Bahan konstruksi',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Peralatan Masak & Dapur',
                'description' => 'Peralatan dapur dan elektronik rumah tangga.',
                'image' => 'images/produk/produk3.jpg',
                'image_alt' => 'Peralatan masak dan perlengkapan dapur',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Komputer & Perlengkapan',
                'description' => 'Komputer serta perlengkapan pendukungnya.',
                'image' => 'images/produk/produk4.jpg',
                'image_alt' => 'Komputer dan perlengkapannya',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Suku Cadang Elektronik',
                'description' => 'Suku cadang untuk berbagai kebutuhan elektronik.',
                'image' => 'images/produk/produk5.jpg',
                'image_alt' => 'Komponen dan suku cadang elektronik',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Mesin Kantor & Industri',
                'description' => 'Mesin dan perlengkapannya untuk kebutuhan usaha.',
                'image' => 'images/produk/produk6.jpg',
                'image_alt' => 'Mesin kantor dan industri',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            DB::table('beranda_products')->updateOrInsert(
                ['title' => $product['title']],
                [
                    ...$product,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}