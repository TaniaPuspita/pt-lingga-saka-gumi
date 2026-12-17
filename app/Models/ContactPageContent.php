<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactPageContent extends Model
{
    protected $fillable = [
        'slug',

        // Hero Kontak
        'hero_eyebrow',
        'hero_title_first',
        'hero_title_second',
        'hero_description',
        'hero_image',
        'hero_image_alt',
        'hero_primary_label',

        // Pengantar informasi kontak
        'contact_eyebrow',
        'contact_heading',
        'contact_description',

        // Informasi telepon dan email
        'contact_phone',
        'contact_whatsapp',
        'contact_email',
        'contact_phone_label',
        'contact_email_label',

        // Pengantar formulir WhatsApp
        'form_badge',
        'form_heading',
        'form_description',
        'form_submit_label',

        // Label, placeholder, dan pilihan formulir
        'form_name_label',
        'form_email_label',
        'form_phone_label',
        'form_subject_label',
        'form_message_label',
        'form_name_placeholder',
        'form_email_placeholder',
        'form_phone_placeholder',
        'form_subject_placeholder',
        'form_message_placeholder',
        'form_subject_options',

        // Lokasi dan Maps
        'location_eyebrow',
        'location_heading',
        'location_description',
        'location_company_name',
        'location_address_label',
        'contact_address',
        'location_maps_url',
        'location_maps_label',
    ];
}