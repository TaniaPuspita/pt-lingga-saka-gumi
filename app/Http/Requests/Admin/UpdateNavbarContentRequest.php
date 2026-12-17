<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNavbarContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'announcement_enabled' => $this->boolean('announcement_enabled'),
        ]);
    }

    public function rules(): array
    {
        return [
            'announcement_enabled' => ['required', 'boolean'],
            'announcement_text' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'logo_alt' => ['required', 'string', 'max:150'],
            'company_name' => ['required', 'string', 'max:150'],
            'contact_button_label' => ['required', 'string', 'max:80'],

            'home_label' => ['required', 'string', 'max:80'],
            'about_label' => ['required', 'string', 'max:80'],
            'products_label' => ['required', 'string', 'max:80'],
            'gallery_label' => ['required', 'string', 'max:80'],
            'contact_label' => ['required', 'string', 'max:80'],
        ];
    }

    public function messages(): array
    {
        return [
            'announcement_text.required' => 'Teks baris pengumuman wajib diisi.',
            'logo.image' => 'Logo harus berupa file gambar.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WebP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
            'logo_alt.required' => 'Teks alternatif logo wajib diisi.',
            'company_name.required' => 'Nama perusahaan wajib diisi.',
            'contact_button_label.required' => 'Teks tombol kontak wajib diisi.',
            'home_label.required' => 'Label menu Beranda wajib diisi.',
            'about_label.required' => 'Label menu Tentang Kami wajib diisi.',
            'products_label.required' => 'Label menu Produk & Layanan wajib diisi.',
            'gallery_label.required' => 'Label menu Galeri wajib diisi.',
            'contact_label.required' => 'Label menu Kontak wajib diisi.',
        ];
    }
}