<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutSectionRequest extends FormRequest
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
                'hero_title_second' => ['required', 'string', 'max:150'],
                'hero_description' => ['required', 'string', 'max:3000'],
                'hero_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                'hero_image_alt' => ['required', 'string', 'max:180'],
                'hero_primary_label' => ['required', 'string', 'max:80'],
            ],

            'profil-perusahaan' => [
                'profile_eyebrow' => ['required', 'string', 'max:100'],
                'profile_title' => ['required', 'string', 'max:180'],
                'profile_description' => ['required', 'string', 'max:3000'],
                'profile_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                'profile_image_alt' => ['required', 'string', 'max:180'],
                'profile_location_label' => ['required', 'string', 'max:120'],
            ],

            'informasi-utama' => [
                'info_eyebrow' => ['required', 'string', 'max:120'],
                'info_title' => ['required', 'string', 'max:180'],
                'business_area' => ['required', 'string', 'max:2000'],
                'customer_types' => ['required', 'string', 'max:2000'],
            ],

            'visi-misi' => [
                'vision_mission_eyebrow' => ['required', 'string', 'max:100'],
                'vision_mission_title' => ['required', 'string', 'max:180'],
                'vision_text' => ['required', 'string', 'max:3000'],
                'mission_intro' => ['required', 'string', 'max:3000'],
            ],

            default => [],
        };
    }

    public function messages(): array
    {
        return [
            'hero_image.image' => 'Foto Hero harus berupa file gambar.',
            'hero_image.max' => 'Ukuran foto Hero maksimal 5 MB.',
            'profile_image.image' => 'Foto Profil harus berupa file gambar.',
            'profile_image.max' => 'Ukuran foto Profil maksimal 5 MB.',
        ];
    }
}