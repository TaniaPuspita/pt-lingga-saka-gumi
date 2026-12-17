<?php

namespace Database\Seeders;

use App\Models\ContactPageContent;
use Illuminate\Database\Seeder;

class ContactPageContentSeeder extends Seeder
{
    public function run(): void
    {
        ContactPageContent::query()->firstOrCreate(
            ['slug' => 'utama'],
            [
                'hero_eyebrow' => 'Hubungi Kami',
                'hero_title_first' => 'Mari Terhubung',
                'hero_title_second' => 'dengan Kami',
                'hero_description' => 'Punya pertanyaan mengenai produk atau layanan kami? Hubungi tim PT. Lingga Saka Gumi untuk mendapatkan informasi lebih lanjut.',
                'hero_image' => 'images/tentang_kami/hero_tentangkami.jpg',
                'hero_image_alt' => 'Tim perusahaan sedang berdiskusi dengan pelanggan',
                'hero_primary_label' => 'Hubungi Kami',

                'contact_eyebrow' => 'Mari berbicara',
                'contact_heading' => 'Informasi Kontak',
                'contact_description' => 'Silakan hubungi kami melalui informasi berikut untuk pertanyaan produk, layanan, maupun konsultasi.',

                'form_badge' => 'Kirim pesan',
                'form_heading' => 'Kirim Pesan atau Permintaan Informasi',
                'form_description' => 'Lengkapi formulir berikut. Pesan akan disiapkan dan dikirim melalui WhatsApp.',
                'form_submit_label' => 'Kirim melalui WhatsApp',

                'location_eyebrow' => 'Temukan kami',
                'location_heading' => 'Lokasi Kami',
                'location_description' => 'Temukan lokasi kantor kami melalui peta berikut.',
            ]
        );
    }
}