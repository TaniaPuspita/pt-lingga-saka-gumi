<?php

namespace Database\Seeders;

use App\Models\ProductServiceContent;
use Illuminate\Database\Seeder;

class ProductServiceContentSeeder extends Seeder
{
    public function run(): void
    {
        ProductServiceContent::query()->firstOrCreate(
            ['slug' => 'utama'],
            [
                'hero_eyebrow' => 'Produk & Layanan',
                'hero_title_first' => 'Solusi untuk',
                'hero_title_second' => 'kebutuhan usaha.',
                'hero_description' => 'Temukan beragam produk dan layanan untuk mendukung kegiatan usaha Anda, mulai dari tekstil dan konstruksi hingga komputer dan perlengkapan industri.',
                'hero_image' => 'images/produklayanan/hero_produklayanan.jpg',
                'hero_image_alt' => 'Rak berisi berbagai bahan konstruksi',
                'hero_primary_label' => 'Konsultasi via WhatsApp',
                'hero_secondary_label' => 'Jelajahi kategori',

                'products_eyebrow' => 'Kategori Produk',
                'products_title' => 'Produk untuk mendukung pekerjaan Anda',
                'products_description' => 'Pilih kategori yang sesuai. Hubungi tim kami untuk menanyakan ketersediaan dan kebutuhan produk.',

                'services_eyebrow' => 'Jasa / Layanan',
                'services_title' => 'Layanan yang Kami Kerjakan',
                'services_description' => 'Pilih jasa sesuai kebutuhan proyek, produksi, atau perangkat usaha Anda.',
            ]
        );
    }
}