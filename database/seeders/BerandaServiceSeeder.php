<?php

namespace Database\Seeders;

use App\Models\BerandaService;
use Illuminate\Database\Seeder;

class BerandaServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Tekstil & Konveksi',
                'description' => 'Kegiatan industri pakaian jadi dan perdagangan tekstil.',
                'image' => 'images/layanan/layanan1.jpg',
                'image_alt' => 'Kegiatan tekstil dan konveksi',
                'category' => 'Jasa',
                'process' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Konstruksi Gedung',
                'description' => 'Konstruksi gedung sesuai jenis kebutuhan dan proyek.',
                'image' => 'images/layanan/layanan2.jpg',
                'image_alt' => 'Pekerjaan konstruksi gedung',
                'category' => 'Jasa',
                'process' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Reparasi Komputer',
                'description' => 'Reparasi komputer dan peralatan sejenisnya.',
                'image' => 'images/layanan/layanan3.jpg',
                'image_alt' => 'Teknisi sedang memperbaiki komputer',
                'category' => 'Jasa',
                'process' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            BerandaService::query()->firstOrCreate(
                ['title' => $service['title']],
                $service
            );
        }
    }
}