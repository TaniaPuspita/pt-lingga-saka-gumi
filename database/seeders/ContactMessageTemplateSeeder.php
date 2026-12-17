<?php

namespace Database\Seeders;

use App\Models\ContactMessageTemplate;
use Illuminate\Database\Seeder;

class ContactMessageTemplateSeeder extends Seeder
{
    public function run(): void
    {
        ContactMessageTemplate::query()->updateOrCreate(
            ['is_default' => true],
            [
                'name' => 'Balasan Pesan Kontak',
                'body' => <<<'TEXT'
Yth. {{nama}},

Terima kasih telah menghubungi PT. Lingga Saka Gumi mengenai {{subjek}}. Pesan Anda sudah kami terima.

Pesan:
{{pesan}}

Tim kami akan meninjau kebutuhan Anda dan menghubungi Anda kembali melalui WhatsApp.

Salam,
Tim PT. Lingga Saka Gumi
TEXT,
            ],
        );
    }
}