<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductServiceContent extends Model
{
    protected $fillable = [
        'slug',
        'hero_eyebrow',
        'hero_title_first',
        'hero_title_second',
        'hero_description',
        'hero_image',
        'hero_image_alt',
        'hero_primary_label',
        'hero_secondary_label',
        'products_eyebrow',
        'products_title',
        'products_description',
        'services_eyebrow',
        'services_title',
        'services_description',
    ];
}