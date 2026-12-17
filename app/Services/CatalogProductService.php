<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\CatalogProduct;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Throwable;

class CatalogProductService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return CatalogProduct::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate($perPage);
    }

    public function getForPublic(): Collection
    {
        return CatalogProduct::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function getForNavigation(): Collection
    {
        return CatalogProduct::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function findForEditing(string $slug): CatalogProduct
    {
        return CatalogProduct::query()
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function findActiveBySlug(string $slug): ?CatalogProduct
    {
        return CatalogProduct::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();
    }

    public function defaultHighlights(): array
    {
        return [
            [
                'title' => 'Pilihan Produk',
                'description' => 'Informasi pilihan produk untuk kategori ini.',
            ],
            [
                'title' => 'Perlengkapan Pendukung',
                'description' => 'Melengkapi kebutuhan pada kategori ini.',
            ],
            [
                'title' => 'Konsultasi Kebutuhan',
                'description' => 'Hubungi tim untuk membahas kebutuhan produk.',
            ],
            [
                'title' => 'Dukungan Usaha',
                'description' => 'Mendukung kebutuhan usaha Anda.',
            ],
        ];
    }

    public function highlightsFor(CatalogProduct $product): array
    {
        $defaults = $this->defaultHighlights();
        $items = array_values(array_filter(
            $product->highlights ?? [],
            fn ($item): bool => is_array($item)
        ));

        if ($items === []) {
            return $defaults;
        }

        $defaultTitles = array_column($defaults, 'title');
        $savedTitles = array_column($items, 'title');

        // Kalau isinya memakai judul default, susun kembali sesuai urutan standar.
        if (array_diff($savedTitles, $defaultTitles) === []) {
            $savedByTitle = [];

            foreach ($items as $item) {
                $savedByTitle[$item['title']] = $item;
            }

            return array_map(
                fn (array $default): array => array_merge(
                    $default,
                    $savedByTitle[$default['title']] ?? []
                ),
                $defaults
            );
        }

        // Untuk ringkasan khusus kategori, pertahankan isinya dan lengkapi sampai 4 kartu.
        foreach ($defaults as $default) {
            if (count($items) >= 4) {
                break;
            }

            if (! in_array($default['title'], array_column($items, 'title'), true)) {
                $items[] = $default;
            }
        }

        return array_slice($items, 0, 4);
    }

    public function productInformationFor(CatalogProduct $product): array
    {
        $defaults = $this->defaultProductInformation($product->title);
        $saved = $product->product_information ?? [];
        $savedSteps = data_get($saved, 'steps', []);

        $steps = [];

        foreach ($defaults['steps'] as $index => $defaultStep) {
            $steps[] = array_merge(
                $defaultStep,
                data_get($savedSteps, $index, [])
            );
        }

        return array_merge($defaults, $saved, [
            'steps' => $steps,
        ]);
    }

    public function store(array $data, UploadedFile $image): CatalogProduct
    {
        $imagePath = UploadHelper::store($image, 'catalog/produk');
        $title = $data['title'];
        $description = $data['description'];

        try {
            $data['sort_order'] ??= ((int) CatalogProduct::max('sort_order')) + 1;
            $data['is_active'] ??= true;

            return CatalogProduct::query()->create([
                ...$data,
                'slug' => $this->makeUniqueSlug($title),
                'image' => $imagePath,
                'eyebrow' => 'Produk Kami / '.$title,
                'title_first' => $title,
                'title_second' => '',
                'detail_heading' => $title,
                'detail_description' => $description,
                'detail_image_alt' => $data['image_alt'],
                'highlights' => $this->defaultHighlights(),
                'product_information' => $this->defaultProductInformation($title),
                'benefits' => [
                    [
                        'title' => 'Pilihan Produk',
                        'description' => 'Tanyakan pilihan produk yang tersedia.',
                    ],
                    [
                        'title' => 'Sesuai Kebutuhan',
                        'description' => 'Diskusikan kebutuhan produk bersama tim.',
                    ],
                    [
                        'title' => 'Konsultasi',
                        'description' => 'Hubungi kami untuk informasi lebih lanjut.',
                    ],
                ],
            ]);
        } catch (Throwable $exception) {
            UploadHelper::delete($imagePath);

            throw $exception;
        }
    }

    public function update(
        CatalogProduct $product,
        array $data,
        ?UploadedFile $image = null
    ): CatalogProduct {
        $oldImagePath = $product->image;
        $newImagePath = $image
            ? UploadHelper::store($image, 'catalog/produk')
            : null;

        if (($data['sort_order'] ?? null) === null) {
            unset($data['sort_order']);
        }

        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        try {
            if ($newImagePath !== null) {
                $data['image'] = $newImagePath;
            }

            $product->update($data);
        } catch (Throwable $exception) {
            UploadHelper::delete($newImagePath);

            throw $exception;
        }

        if ($newImagePath !== null) {
            $this->deleteUploadedImage($oldImagePath);
        }

        return $product->refresh();
    }

    public function updateDetails(
        CatalogProduct $product,
        array $data,
        ?UploadedFile $detailImage = null
    ): CatalogProduct {
        $oldImagePath = $product->detail_image;
        $newImagePath = $detailImage
            ? UploadHelper::store($detailImage, 'catalog/produk/detail')
            : null;

        if (array_key_exists('title_second', $data)) {
            $data['title_second'] ??= '';
        }

        try {
            if ($newImagePath !== null) {
                $data['detail_image'] = $newImagePath;
            }

            $product->update($data);
        } catch (Throwable $exception) {
            UploadHelper::delete($newImagePath);

            throw $exception;
        }

        if ($newImagePath !== null) {
            $this->deleteUploadedImage($oldImagePath);
        }

        return $product->refresh();
    }

    public function delete(CatalogProduct $product): void
    {
        $imagePath = $product->image;
        $detailImagePath = $product->detail_image;

        $product->delete();

        $this->deleteUploadedImage($imagePath);

        if ($detailImagePath !== $imagePath) {
            $this->deleteUploadedImage($detailImagePath);
        }
    }

    private function defaultProductInformation(string $title): array
    {
        return [
            'eyebrow' => 'Informasi Produk',
            'heading' => 'Punya kebutuhan '.strtolower($title).'?',
            'description' => 'Ceritakan kebutuhan produk Anda kepada tim kami untuk mendapatkan informasi dan pilihan yang sesuai.',
            'steps' => [
                [
                    'title' => 'Sampaikan kebutuhan',
                    'description' => 'Ceritakan produk yang Anda cari.',
                ],
                [
                    'title' => 'Diskusikan pilihan',
                    'description' => 'Bahas kebutuhan dengan tim kami.',
                ],
                [
                    'title' => 'Lanjutkan konsultasi',
                    'description' => 'Hubungi kami melalui WhatsApp.',
                ],
            ],
        ];
    }

    private function makeUniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'produk';
        $slug = $baseSlug;
        $number = 2;

        while (CatalogProduct::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$number;
            $number++;
        }

        return $slug;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            UploadHelper::delete($path);
        }
    }
}