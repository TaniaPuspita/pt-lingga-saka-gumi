<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavbarContent extends Model
{
    protected $fillable = [
        'announcement_enabled',
        'announcement_text',
        'logo_path',
        'logo_alt',
        'company_name',
        'contact_button_label',
        'home_label',
        'about_label',
        'products_label',
        'gallery_label',
        'contact_label',
    ];

    protected function casts(): array
    {
        return [
            'announcement_enabled' => 'boolean',
        ];
    }
}