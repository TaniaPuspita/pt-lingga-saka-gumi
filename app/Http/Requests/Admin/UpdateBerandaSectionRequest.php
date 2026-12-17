<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBerandaSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return match ($this->route('section')) {
            'hero' => [
                'hero_eyebrow' => ['required', 'string', 'max:120'],
                'hero_title_first' => ['required', 'string', 'max:150'],
                'hero_title_second' => ['required', 'string', 'max:150'],
                'hero_description' => ['required', 'string', 'max:1000'],
                'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                'hero_image_alt' => ['required', 'string', 'max:255'],
                'hero_primary_label' => ['required', 'string', 'max:80'],
                'hero_secondary_label' => ['required', 'string', 'max:80'],
            ],

            'komitmen' => [
                'commitment_heading' => ['required', 'string', 'max:120'],
                'commitment_item_one' => ['required', 'string', 'max:80'],
                'commitment_item_two' => ['required', 'string', 'max:80'],
                'commitment_item_three' => ['required', 'string', 'max:80'],
            ],

            'tentang-kami' => [
                'about_eyebrow' => ['required', 'string', 'max:120'],
                'about_title' => ['required', 'string', 'max:180'],
                'about_description' => ['required', 'string', 'max:1500'],
                'about_location' => ['required', 'string', 'max:180'],
                'about_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                'about_image_alt' => ['required', 'string', 'max:255'],
                'about_button_label' => ['required', 'string', 'max:80'],
            ],

            'produk' => [
                'products_eyebrow' => ['required', 'string', 'max:120'],
                'products_title' => ['required', 'string', 'max:180'],
                'products_description' => ['required', 'string', 'max:1000'],
                'products_button_label' => ['required', 'string', 'max:80'],
            ],

            'layanan' => [
                'services_eyebrow' => ['required', 'string', 'max:120'],
                'services_title' => ['required', 'string', 'max:180'],
                'services_description' => ['required', 'string', 'max:1000'],
                'services_button_label' => ['required', 'string', 'max:80'],
            ],

            default => [],
        };
    }

    public function attributes(): array
    {
        return [
            'hero_eyebrow' => 'label kecil hero',
            'hero_title_first' => 'judul hero baris pertama',
            'hero_title_second' => 'judul hero baris kedua',
            'hero_description' => 'deskripsi hero',
            'hero_image' => 'foto hero',
            'hero_image_alt' => 'teks alternatif foto hero',
            'hero_primary_label' => 'teks tombol utama hero',
            'hero_secondary_label' => 'teks tombol kedua hero',

            'commitment_heading' => 'judul Komitmen Kami',
            'commitment_item_one' => 'teks nilai Responsif',
            'commitment_item_two' => 'teks nilai Fleksibel',
            'commitment_item_three' => 'teks nilai Berorientasi solusi',

            'about_eyebrow' => 'label bagian Tentang Kami',
            'about_title' => 'judul bagian Tentang Kami',
            'about_description' => 'deskripsi bagian Tentang Kami',
            'about_location' => 'lokasi perusahaan',
            'about_image' => 'foto Tentang Kami',
            'about_image_alt' => 'teks alternatif foto Tentang Kami',
            'about_button_label' => 'teks tombol Tentang Kami',

            'products_eyebrow' => 'label bagian Produk',
            'products_title' => 'judul bagian Produk',
            'products_description' => 'deskripsi bagian Produk',
            'products_button_label' => 'teks tombol bagian Produk',

            'services_eyebrow' => 'label bagian Layanan',
            'services_title' => 'judul bagian Layanan',
            'services_description' => 'deskripsi bagian Layanan',
            'services_button_label' => 'teks tombol bagian Layanan',
        ];
    }
}