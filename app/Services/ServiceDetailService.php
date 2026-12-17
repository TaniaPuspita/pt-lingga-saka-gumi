<?php

namespace App\Services;

use App\Models\CatalogService;
use Illuminate\Support\Collection;

class ServiceDetailService
{
    public function __construct(
        private readonly CatalogServiceService $catalogServiceService
    ) {
    }

    public function findBySlug(string $slug): ?Collection
    {
        $service = $this->catalogServiceService->findActiveBySlug($slug);

        if (! $service) {
            return null;
        }

        return collect([
            'title' => $service->title,
            'eyebrow' => $service->eyebrow,
            'title_first' => $service->title_first,
            'title_second' => $service->title_second,
            'description' => $service->description,
            'image' => $service->image_path,
            'image_alt' => $service->image_alt,
            'detail_image' => $this->imagePath($service->detail_image)
                ?? $service->image_path,
            'detail_image_alt' => $service->detail_image_alt
                ?: $service->image_alt,
            'detail_heading' => $service->detail_heading,
            'detail_description' => $service->detail_description,
            'highlights' => $service->highlights ?? [],
            'information' => $service->information ?? [],
            'steps' => $service->steps ?? [],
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