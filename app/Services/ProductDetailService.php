<?php

namespace App\Services;

use Illuminate\Support\Collection;

class ProductDetailService
{
    public function __construct(
        private readonly CatalogProductService $catalogProductService
    ) {
    }

    public function findBySlug(string $slug): ?Collection
    {
        $product = $this->catalogProductService->findActiveBySlug($slug);

        if (! $product) {
            return null;
        }

        return collect([
            'title' => $product->title,
            'eyebrow' => $product->eyebrow,
            'title_first' => $product->title_first,
            'title_second' => $product->title_second,
            'description' => $product->description,
            'image' => $product->image_path,
            'image_alt' => $product->image_alt,
            'detail_image' => $this->imagePath($product->detail_image)
                ?? $product->image_path,
            'detail_image_alt' => $product->detail_image_alt
                ?: $product->image_alt,
            'detail_heading' => $product->detail_heading,
            'detail_description' => $product->detail_description,
            'highlights' => $this->catalogProductService->highlightsFor($product),
            'benefits' => $product->benefits ?? [],
            'product_information' => $this->catalogProductService->productInformationFor($product),
        ]);
    }

    private function imagePath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'images/')) {
            return $path;
        }

        return 'storage/'.$path;
    }
}