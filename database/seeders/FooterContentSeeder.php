<?php

namespace Database\Seeders;

use App\Models\FooterContent;
use Illuminate\Database\Seeder;

class FooterContentSeeder extends Seeder
{
    public function run(): void
    {
        FooterContent::query()->updateOrCreate(
            ['slug' => 'utama'],
            [
                'company_description' => 'Mitra pengadaan produk dan layanan untuk mendukung kebutuhan usaha Anda.',
                'navigation_heading' => 'Navigasi',
                'contact_heading' => 'Kontak Kami',
                'contact_phone_label' => 'Telepon',
                'contact_email_label' => 'Email',
                'action_heading' => 'Hubungi Kami',
                'action_description' => 'Ada pertanyaan tentang produk atau layanan? Hubungi kami melalui WhatsApp.',
                'action_button_label' => 'Chat WhatsApp',
                'copyright_text' => 'Hak cipta dilindungi.',
            ]
        );
    }
}