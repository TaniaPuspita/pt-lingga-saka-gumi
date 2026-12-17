<?php

namespace Database\Seeders;

use App\Models\CtaContent;
use Illuminate\Database\Seeder;

class CtaContentSeeder extends Seeder
{
    public function run(): void
    {
        CtaContent::query()->updateOrCreate(
            ['slug' => 'utama'],
            [
                'heading' => 'Butuh Produk atau Layanan untuk Kebutuhan Anda?',
                'description' => 'Sampaikan kebutuhan Anda kepada tim PT. Lingga Saka Gumi.',
                'button_label' => 'Hubungi Kami',
            ]
        );
    }
}