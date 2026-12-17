<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutContent extends Model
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

        'profile_eyebrow',
        'profile_title',
        'profile_description',
        'profile_image',
        'profile_image_alt',
        'profile_location_label',

        'info_eyebrow',
        'info_title',
        'business_area',
        'customer_types',

        'vision_mission_eyebrow',
        'vision_mission_title',
        'vision_text',
        'mission_intro',
    ];
}