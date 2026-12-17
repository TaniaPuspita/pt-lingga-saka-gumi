<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGalleryContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hero_eyebrow' => ['required', 'string', 'max:100'],
            'hero_title_first' => ['required', 'string', 'max:150'],
            'hero_title_second' => ['nullable', 'string', 'max:150'],
            'hero_description' => ['required', 'string'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_image_alt' => ['required', 'string', 'max:180'],
            'hero_primary_label' => ['required', 'string', 'max:80'],
            'hero_secondary_label' => ['required', 'string', 'max:80'],
        ];
    }
}