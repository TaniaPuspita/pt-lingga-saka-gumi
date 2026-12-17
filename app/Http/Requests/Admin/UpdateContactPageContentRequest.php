<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactPageContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return match ($this->route('section')) {
            'hero' => [
                'hero_eyebrow' => ['required', 'string', 'max:100'],
                'hero_title_first' => ['required', 'string', 'max:150'],
                'hero_title_second' => ['nullable', 'string', 'max:150'],
                'hero_description' => ['required', 'string', 'max:2000'],
                'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                'hero_image_alt' => ['required', 'string', 'max:180'],
                'hero_primary_label' => ['required', 'string', 'max:80'],
            ],

            'informasi-kontak' => [
                'contact_eyebrow' => ['required', 'string', 'max:100'],
                'contact_heading' => ['required', 'string', 'max:150'],
                'contact_description' => ['required', 'string', 'max:2000'],

                'contact_phone' => ['required', 'string', 'max:50'],
                'contact_whatsapp' => ['required', 'string', 'regex:/^[0-9]{8,15}$/'],
                'contact_email' => ['required', 'email', 'max:150'],
                'contact_phone_label' => ['required', 'string', 'max:100'],
                'contact_email_label' => ['required', 'string', 'max:100'],

                'form_badge' => ['required', 'string', 'max:80'],
                'form_heading' => ['required', 'string', 'max:180'],
                'form_description' => ['required', 'string', 'max:2000'],
                'form_submit_label' => ['required', 'string', 'max:100'],

                'form_name_label' => ['required', 'string', 'max:100'],
                'form_email_label' => ['required', 'string', 'max:100'],
                'form_phone_label' => ['required', 'string', 'max:100'],
                'form_subject_label' => ['required', 'string', 'max:100'],
                'form_message_label' => ['required', 'string', 'max:120'],

                'form_name_placeholder' => ['required', 'string', 'max:180'],
                'form_email_placeholder' => ['required', 'string', 'max:180'],
                'form_phone_placeholder' => ['required', 'string', 'max:180'],
                'form_subject_placeholder' => ['required', 'string', 'max:180'],
                'form_message_placeholder' => ['required', 'string', 'max:220'],

                'form_subject_options' => ['required', 'string', 'max:1000'],
            ],

            'maps' => [
                'location_eyebrow' => ['required', 'string', 'max:100'],
                'location_heading' => ['required', 'string', 'max:150'],
                'location_description' => ['required', 'string', 'max:2000'],

                'location_company_name' => ['required', 'string', 'max:150'],
                'location_address_label' => ['required', 'string', 'max:100'],
                'contact_address' => ['required', 'string', 'max:2000'],
                'location_maps_label' => ['required', 'string', 'max:100'],
                'location_maps_url' => ['nullable', 'url', 'max:500'],
            ],

            default => [],
        };
    }
}