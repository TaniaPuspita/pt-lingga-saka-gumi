<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductServiceContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return match ($this->route('section') ?? 'hero') {
            'hero' => [
                'hero_eyebrow' => ['required', 'string', 'max:100'],
                'hero_title_first' => ['required', 'string', 'max:150'],
                'hero_title_second' => ['required', 'string', 'max:150'],
                'hero_description' => ['required', 'string', 'max:3000'],
                'hero_image' => [
                    'sometimes',
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
                'hero_image_alt' => ['required', 'string', 'max:180'],
                'hero_primary_label' => ['required', 'string', 'max:100'],
                'hero_secondary_label' => ['required', 'string', 'max:100'],
            ],

            'produk' => [
                'products_eyebrow' => ['required', 'string', 'max:100'],
                'products_title' => ['required', 'string', 'max:180'],
                'products_description' => ['required', 'string', 'max:3000'],
            ],

            'layanan' => [
                'services_eyebrow' => ['required', 'string', 'max:100'],
                'services_title' => ['required', 'string', 'max:180'],
                'services_description' => ['required', 'string', 'max:3000'],
            ],

            default => [],
        };
    }

    public function messages(): array
    {
        return [
            'hero_image.image' => 'Foto Hero harus berupa file gambar.',
            'hero_image.mimes' => 'Foto Hero harus berformat JPG, JPEG, PNG, atau WebP.',
            'hero_image.max' => 'Ukuran Foto Hero maksimal 5 MB.',
        ];
    }
}