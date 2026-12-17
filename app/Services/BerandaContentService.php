<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\BerandaContent;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use InvalidArgumentException;

class BerandaContentService
{
    private const SLUG = 'utama';

    public function getForPublic(): BerandaContent
    {
        return BerandaContent::firstOrCreate(
            ['slug' => self::SLUG],
            $this->defaults()
        );
    }

    public function getForEditing(): BerandaContent
    {
        return $this->getForPublic();
    }

    /**
     * Memperbarui data Beranda untuk form lama yang masih mengirim
     * seluruh section.
     */
    public function update(array $data): BerandaContent
    {
        return $this->save($data, ['hero_image', 'about_image']);
    }

    /**
     * Memperbarui hanya field dari submenu yang sedang diedit.
     */
    public function updateSection(string $section, array $data): BerandaContent
    {
        $fieldsBySection = [
            'hero' => [
                'hero_eyebrow',
                'hero_title_first',
                'hero_title_second',
                'hero_description',
                'hero_image',
                'hero_image_alt',
                'hero_primary_label',
                'hero_secondary_label',
            ],
            'komitmen' => [
                'commitment_heading',
                'commitment_item_one',
                'commitment_item_two',
                'commitment_item_three',
            ],
            'tentang-kami' => [
                'about_eyebrow',
                'about_title',
                'about_description',
                'about_location',
                'about_image',
                'about_image_alt',
                'about_button_label',
            ],
            'produk' => [
                'products_eyebrow',
                'products_title',
                'products_description',
                'products_button_label',
            ],
            'layanan' => [
                'services_eyebrow',
                'services_title',
                'services_description',
                'services_button_label',
            ],
        ];

        if (! isset($fieldsBySection[$section])) {
            throw new InvalidArgumentException('Section Beranda tidak dikenali.');
        }

        $fields = $fieldsBySection[$section];
        $imageFields = array_values(array_intersect(
            $fields,
            ['hero_image', 'about_image']
        ));

        return $this->save(Arr::only($data, $fields), $imageFields);
    }

    private function save(array $data, array $imageFields): BerandaContent
    {
        $content = $this->getForEditing();
        $values = Arr::except($data, $imageFields);

        foreach ($imageFields as $imageField) {
            $image = $data[$imageField] ?? null;

            if (! $image instanceof UploadedFile) {
                continue;
            }

            $values[$imageField] = UploadHelper::replaceImage(
                $image,
                $content->{$imageField},
                'beranda'
            );
        }

        $content->fill($values);
        $content->save();

        return $content->refresh();
    }

    private function defaults(): array
    {
        return [
            // Hero Beranda
            'hero_eyebrow' => 'Mitra kebutuhan usaha Anda',
            'hero_title_first' => 'Satu mitra untuk',
            'hero_title_second' => 'beragam kebutuhan.',
            'hero_description' => 'Dari konveksi dan tekstil hingga bahan konstruksi, perlengkapan rumah tangga, komputer, dan layanan pendukung usaha.',
            'hero_image_alt' => 'Area penyimpanan bahan dan perlengkapan usaha',
            'hero_primary_label' => 'Konsultasi via WhatsApp',
            'hero_secondary_label' => 'Lihat Produk & Layanan',

            // Tentang Kami
            'about_eyebrow' => 'Tentang Kami',
            'about_title' => 'Mitra untuk kebutuhan usaha Anda',
            'about_description' => 'PT. Lingga Saka Gumi menyediakan produk dan layanan untuk mendukung kebutuhan usaha di Denpasar, Bali.',
            'about_location' => 'Denpasar, Bali',
            'about_image_alt' => 'Kegiatan dan lingkungan kerja PT. Lingga Saka Gumi',
            'about_button_label' => 'Kenal Lebih Dekat',

            // Pengantar Produk
            'products_eyebrow' => 'Pilihan Produk',
            'products_title' => 'Beragam Produk untuk Mendukung Kebutuhan',
            'products_description' => 'Pilih kategori produk untuk kebutuhan usaha Anda.',
            'products_button_label' => 'Tanya produk',

            // Pengantar Layanan
            'services_eyebrow' => 'Layanan Kami',
            'services_title' => 'Layanan untuk Mendukung Usaha Anda',
            'services_description' => 'Temukan layanan yang sesuai dengan kebutuhan usaha dan proyek Anda.',
            'services_button_label' => 'Konsultasikan kebutuhan',

            // Komitmen Beranda
            'commitment_heading' => 'Komitmen Kami',
            'commitment_item_one' => 'Responsif',
            'commitment_item_two' => 'Fleksibel',
            'commitment_item_three' => 'Berorientasi solusi',
        ];
    }
}