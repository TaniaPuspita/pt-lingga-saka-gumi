<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCatalogProductDetailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return match ($this->route('section')) {
            'hero' => [
                'eyebrow' => ['required', 'string', 'max:180'],
                'title_first' => ['required', 'string', 'max:150'],
                'title_second' => ['nullable', 'string', 'max:150'],
                'description' => ['required', 'string', 'max:2000'],
            ],

            'tentang-kategori' => [
                'detail_heading' => ['required', 'string', 'max:180'],
                'detail_description' => ['required', 'string', 'max:3000'],
                'detail_image_upload' => [
                    'sometimes',
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
                'detail_image_alt' => ['required', 'string', 'max:180'],
            ],

            'ringkasan' => [
                'highlights' => ['required', 'array', 'size:4'],
                'highlights.*.title' => ['required', 'string', 'max:120'],
                'highlights.*.description' => ['required', 'string', 'max:500'],
            ],

            'keunggulan' => [
                'benefits' => ['required', 'array', 'min:1', 'max:8'],
                'benefits.*.title' => ['required', 'string', 'max:120'],
                'benefits.*.description' => ['required', 'string', 'max:500'],
            ],

            'informasi-produk' => [
                'product_information' => ['required', 'array'],
                'product_information.eyebrow' => ['required', 'string', 'max:100'],
                'product_information.heading' => ['required', 'string', 'max:180'],
                'product_information.description' => ['required', 'string', 'max:2000'],
                'product_information.steps' => ['required', 'array', 'size:3'],
                'product_information.steps.*.title' => ['required', 'string', 'max:120'],
                'product_information.steps.*.description' => ['required', 'string', 'max:500'],
            ],

            default => [],
        };
    }

    public function messages(): array
    {
        return [
            'detail_image_upload.image' => 'Foto detail harus berupa gambar.',
            'detail_image_upload.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WebP.',
            'detail_image_upload.max' => 'Ukuran foto maksimal 5 MB.',

            'highlights.size' => 'Ringkasan harus berjumlah tepat 4 kartu.',
            'highlights.*.title.required' => 'Judul ringkasan wajib diisi.',
            'highlights.*.description.required' => 'Deskripsi ringkasan wajib diisi.',

            'benefits.*.title.required' => 'Judul keunggulan wajib diisi.',
            'benefits.*.description.required' => 'Deskripsi keunggulan wajib diisi.',

            'product_information.eyebrow.required' => 'Label Informasi Produk wajib diisi.',
            'product_information.heading.required' => 'Judul Informasi Produk wajib diisi.',
            'product_information.description.required' => 'Deskripsi Informasi Produk wajib diisi.',
            'product_information.steps.size' => 'Tahapan konsultasi harus berjumlah tepat 3.',
            'product_information.steps.*.title.required' => 'Judul tahapan wajib diisi.',
            'product_information.steps.*.description.required' => 'Deskripsi tahapan wajib diisi.',
        ];
    }
}