<?php

namespace Database\Seeders;

use App\Models\GalleryContent;
use Illuminate\Database\Seeder;

class GalleryContentSeeder extends Seeder
{
    public function run(): void
    {
        $content = GalleryContent::query()->firstOrNew([
            'slug' => 'utama',
        ]);

        if (! $content->exists) {
            $content->fill([
                'hero_eyebrow' => 'Galeri',
                'hero_title_first' => 'Produk & layanan',
                'hero_title_second' => 'kami dalam kegiatan',
                'hero_description' => 'Lihat dokumentasi produk, pekerjaan, dan kegiatan PT. Lingga Saka Gumi di Denpasar, Bali.',
                'hero_image' => 'images/produklayanan/hero_produklayanan.jpg',
                'hero_image_alt' => 'Rak berisi kain dan produk di gudang',
                'hero_primary_label' => 'Hubungi Kami',
                'hero_secondary_label' => 'Lihat galeri',
            ]);
        }

        $defaults = [
            'products_title' => 'Galeri Produk',
            'products_description' => 'Lihat berbagai produk yang mendukung kebutuhan usaha, mulai dari bahan tekstil dan konstruksi hingga perlengkapan kerja.',
            'services_title' => 'Galeri Layanan',
            'services_description' => 'Kenali layanan konveksi pakaian, konstruksi gedung, dan reparasi komputer yang dapat dikonsultasikan sesuai kebutuhan.',
        ];

        foreach ($defaults as $field => $value) {
            if (blank($content->{$field})) {
                $content->{$field} = $value;
            }
        }

        $content->save();
    }
}