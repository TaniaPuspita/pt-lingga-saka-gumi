<?php

namespace Database\Seeders;

use App\Models\AboutContent;
use App\Models\AboutMission;
use Illuminate\Database\Seeder;

class AboutContentSeeder extends Seeder
{
    public function run(): void
    {
        AboutContent::query()->firstOrCreate(
            ['slug' => 'utama'],
            [
                'hero_eyebrow' => 'Tentang Kami',
                'hero_title_first' => 'Mitra untuk beragam',
                'hero_title_second' => 'kebutuhan usaha.',
                'hero_description' => 'Berbasis di Denpasar, Bali, PT. Lingga Saka Gumi menyediakan produk tekstil, bahan konstruksi, perlengkapan dapur, komputer, dan mesin usaha. Kami juga melayani konveksi pakaian, konstruksi gedung, serta reparasi komputer.',
                'hero_image' => 'images/tentang_kami/hero_tentangkami.jpg',
                'hero_image_alt' => 'Area pergudangan PT. Lingga Saka Gumi',
                'hero_primary_label' => 'Hubungi Kami',

                'profile_eyebrow' => 'Tentang Perusahaan',
                'profile_title' => 'Mitra untuk beragam kebutuhan usaha',
                'profile_description' => 'PT. Lingga Saka Gumi hadir untuk membantu pelaku usaha mendapatkan produk dan dukungan yang dibutuhkan. Berbasis di Denpasar, kami melayani beragam kebutuhan bisnis dengan komunikasi yang jelas dan pelayanan yang sigap.',
                'profile_image' => 'images/beranda/tentang_kami.jpg',
                'profile_image_alt' => 'Tim PT. Lingga Saka Gumi',
                'profile_location_label' => 'Berbasis di Denpasar, Bali',

                'info_eyebrow' => 'PT. Lingga Saka Gumi dalam singkat',
                'info_title' => 'Informasi Utama Kami',
                'business_area' => 'Perdagangan, Konveksi, Konstruksi, dan Reparasi Komputer',
                'customer_types' => 'Instansi, Perusahaan, dan Masyarakat Umum',

                'vision_mission_eyebrow' => 'Visi & Misi',
                'vision_mission_title' => 'Visi dan Misi PT. Lingga Saka Gumi',
                'vision_text' => 'Menjadi mitra usaha yang dapat diandalkan dalam memenuhi beragam kebutuhan produk dan layanan melalui pelayanan yang profesional, responsif, dan berorientasi pada kebutuhan pelanggan.',
                'mission_intro' => 'Menjadi perusahaan yang mampu memenuhi beragam kebutuhan pelanggan melalui penyediaan produk dan layanan teknologi informasi yang sesuai dengan kebutuhan.',
            ]
        );

        $missions = [
            [
                'title' => 'Menyediakan Produk yang Relevan',
                'description' => 'Mendukung kebutuhan pelanggan melalui penyediaan beragam produk sesuai bidang usaha perusahaan.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Memberikan Pelayanan Profesional',
                'description' => 'Membangun komunikasi yang jelas dan memberikan pelayanan yang responsif.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Mendukung Kebutuhan Pelanggan',
                'description' => 'Membantu pelanggan memperoleh solusi produk dan layanan sesuai kebutuhan usahanya.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Menjaga Kualitas Pelayanan',
                'description' => 'Mengupayakan pelayanan yang konsisten dalam setiap proses kerja sama.',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($missions as $mission) {
            AboutMission::query()->firstOrCreate(
                ['title' => $mission['title']],
                $mission
            );
        }
    }
}