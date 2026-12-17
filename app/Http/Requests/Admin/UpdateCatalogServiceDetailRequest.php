<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCatalogServiceDetailRequest extends FormRequest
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

            'tentang-layanan' => [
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
                'highlights' => ['required', 'array', 'size:3'],
                'highlights.*.title' => ['required', 'string', 'max:120'],
                'highlights.*.description' => ['required', 'string', 'max:500'],
            ],

            'informasi-layanan' => [
                'information' => ['required', 'array', 'min:1', 'max:8'],
                'information.*' => ['required', 'string', 'max:500'],
            ],

            'alur-layanan' => [
                'steps' => ['required', 'array', 'min:1', 'max:8'],
                'steps.*.title' => ['required', 'string', 'max:120'],
                'steps.*.description' => ['required', 'string', 'max:500'],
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

            'highlights.size' => 'Ringkasan layanan harus berjumlah tepat 3 kartu.',
            'highlights.*.title.required' => 'Judul ringkasan wajib diisi.',
            'highlights.*.description.required' => 'Deskripsi ringkasan wajib diisi.',

            'information.*.required' => 'Informasi layanan wajib diisi.',

            'steps.*.title.required' => 'Judul tahapan wajib diisi.',
            'steps.*.description.required' => 'Deskripsi tahapan wajib diisi.',
        ];
    }
}