<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BerandaContent extends Model
{
    protected $fillable = [
        'slug',

        // Hero Beranda
        'hero_eyebrow',
        'hero_title_first',
        'hero_title_second',
        'hero_description',
        'hero_image',
        'hero_image_alt',
        'hero_primary_label',
        'hero_secondary_label',

        // Tentang Kami
        'about_eyebrow',
        'about_title',
        'about_description',
        'about_location',
        'about_image',
        'about_image_alt',
        'about_button_label',

        // Pengantar Produk
        'products_eyebrow',
        'products_title',
        'products_description',
        'products_button_label',

        // Pengantar Layanan
        'services_eyebrow',
        'services_title',
        'services_description',
        'services_button_label',

        // Komitmen Beranda
        'commitment_heading',
        'commitment_item_one',
        'commitment_item_two',
        'commitment_item_three',
    ];
}