<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\NavbarContent;
use Illuminate\Http\UploadedFile;
use Throwable;

class NavbarContentService
{
    public function getForEditing(): NavbarContent
    {
        return NavbarContent::query()->firstOrCreate(
            [],
            [
                'announcement_enabled' => true,
                'announcement_text' => 'Mitra Pengadaan Terpercaya • Denpasar, Bali',
                'logo_alt' => 'Logo PT. Lingga Saka Gumi',
                'company_name' => 'PT. Lingga Saka Gumi',
                'contact_button_label' => 'Hubungi Kami',
                'home_label' => 'Beranda',
                'about_label' => 'Tentang Kami',
                'products_label' => 'Produk & Layanan',
                'gallery_label' => 'Galeri',
                'contact_label' => 'Kontak',
            ]
        );
    }

    public function update(array $data, ?UploadedFile $logo = null): NavbarContent
    {
        $content = $this->getForEditing();
        $oldLogoPath = $content->logo_path;
        $newLogoPath = $logo
            ? UploadHelper::store($logo, 'navbar')
            : null;

        try {
            if ($newLogoPath !== null) {
                $data['logo_path'] = $newLogoPath;
            }

            $content->update($data);
        } catch (Throwable $exception) {
            if ($newLogoPath !== null) {
                UploadHelper::delete($newLogoPath);
            }

            throw $exception;
        }

        if ($newLogoPath !== null && $oldLogoPath !== null) {
            UploadHelper::delete($oldLogoPath);
        }

        return $content->refresh();
    }
}