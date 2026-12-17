<?php

namespace Database\Seeders;

use App\Models\BerandaProduct;
use App\Models\BerandaService;
use App\Models\CatalogProduct;
use App\Models\CatalogService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class CatalogContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->copyProducts();
        $this->copyServices();
    }

    private function copyProducts(): void
    {
        $legacyProducts = BerandaProduct::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($legacyProducts as $legacyProduct) {
            if (! $legacyProduct->slug) {
                continue;
            }

            if (CatalogProduct::query()->where('slug', $legacyProduct->slug)->exists()) {
                continue;
            }

            $detail = config("products.details.{$legacyProduct->slug}", []);
            $imagePath = $this->copyImage($legacyProduct->image, 'produk');

            CatalogProduct::query()->create([
                'slug' => $legacyProduct->slug,
                'title' => $legacyProduct->title,
                'description' => $legacyProduct->description,
                'image' => $imagePath,
                'image_alt' => $legacyProduct->image_alt,
                'sort_order' => $legacyProduct->sort_order,
                'is_active' => $legacyProduct->is_active,

                'eyebrow' => $detail['eyebrow'] ?? 'Produk Kami / '.$legacyProduct->title,
                'title_first' => $detail['title_first'] ?? $legacyProduct->title,
                'title_second' => $detail['title_second'] ?? '',
                'detail_heading' => $detail['detail_heading'] ?? $legacyProduct->title,
                'detail_description' => $detail['detail_description'] ?? $legacyProduct->description,
                'detail_image' => null,
                'detail_image_alt' => $detail['image_alt'] ?? $legacyProduct->image_alt,
                'highlights' => $detail['highlights'] ?? [],
                'benefits' => $detail['benefits'] ?? [],
            ]);
        }
    }

    private function copyServices(): void
    {
        $legacyServices = BerandaService::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $cardDetails = [
            'konveksi-pakaian' => [
                'category' => 'Jasa Produksi',
                'process' => 'Produksi · Pengerjaan · Finishing',
            ],
            'konstruksi-gedung' => [
                'category' => 'Jasa Konstruksi',
                'process' => 'Perencanaan · Pengerjaan · Finishing',
            ],
            'reparasi-komputer' => [
                'category' => 'Jasa Perbaikan',
                'process' => 'Diagnosa · Perbaikan · Perawatan',
            ],
        ];

        foreach ($legacyServices as $legacyService) {
            if (! $legacyService->slug) {
                continue;
            }

            if (CatalogService::query()->where('slug', $legacyService->slug)->exists()) {
                continue;
            }

            $detail = config("service-details.details.{$legacyService->slug}", []);
            $card = $cardDetails[$legacyService->slug] ?? [];
            $imagePath = $this->copyImage($legacyService->image, 'layanan');

            CatalogService::query()->create([
                'slug' => $legacyService->slug,
                'title' => $legacyService->title,
                'description' => $legacyService->description,
                'image' => $imagePath,
                'image_alt' => $legacyService->image_alt,
                'category' => $card['category'] ?? $legacyService->category,
                'process' => $card['process'] ?? $legacyService->process,
                'sort_order' => $legacyService->sort_order,
                'is_active' => $legacyService->is_active,

                'eyebrow' => $detail['eyebrow'] ?? 'Layanan Kami / '.$legacyService->title,
                'title_first' => $detail['title_first'] ?? $legacyService->title,
                'title_second' => $detail['title_second'] ?? '',
                'detail_heading' => $detail['detail_heading'] ?? $legacyService->title,
                'detail_description' => $detail['detail_description'] ?? $legacyService->description,
                'detail_image' => null,
                'detail_image_alt' => $detail['image_alt'] ?? $legacyService->image_alt,
                'highlights' => $detail['highlights'] ?? [],
                'information' => $detail['information'] ?? [],
                'steps' => $detail['steps'] ?? [],
            ]);
        }
    }

    private function copyImage(string $path, string $type): string
    {
        if (Str::startsWith($path, 'images/')) {
            return $path;
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            throw new RuntimeException('Foto katalog lama tidak ditemukan: '.$path);
        }

        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'jpg';
        $destination = 'catalog/'.$type.'/imported/'.Str::uuid().'.'.$extension;

        if (! $disk->copy($path, $destination)) {
            throw new RuntimeException('Foto katalog lama gagal disalin: '.$path);
        }

        return $destination;
    }
}