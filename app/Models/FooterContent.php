<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterContent extends Model
{
    protected $fillable = [
        'slug',
        'logo_path',
        'logo_alt',
        'company_description',
        'navigation_heading',
        'contact_heading',
        'contact_phone_label',
        'contact_email_label',
        'action_heading',
        'action_description',
        'action_button_label',
        'copyright_text',
    ];
}