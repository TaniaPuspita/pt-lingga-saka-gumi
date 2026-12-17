<?php

namespace App\Services;

class CompanyProfileService
{
    public function profile(): array
    {
        return [
            'name' => 'PT. Lingga Saka Gumi',
            'email' => 'linggasakagumi@gmail.com',
            'phone' => '08113383827',
            'whatsapp' => '628113383827',
            'address' => 'Jalan Tukad Batanghari Blok B Nomor 1, Kelurahan Panjer, Kecamatan Denpasar Selatan, Kota Denpasar, Provinsi Bali',
        ];
    }
}