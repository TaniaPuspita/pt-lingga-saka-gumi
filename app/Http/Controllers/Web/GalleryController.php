<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CatalogProductService;
use App\Services\CatalogServiceService;
use App\Services\CompanyProfileService;
use App\Services\GalleryContentService;
use App\Services\GalleryPhotoService;
use Illuminate\Contracts\View\View;

class GalleryController extends Controller
{
    public function __construct(
        private readonly CompanyProfileService $companyProfileService,
        private readonly CatalogProductService $catalogProductService,
        private readonly CatalogServiceService $catalogServiceService,
        private readonly GalleryContentService $galleryContentService,
        private readonly GalleryPhotoService $galleryPhotoService
    ) {
    }

    public function __invoke(): View
    {
        $productCatalogItems = $this->catalogProductService
            ->getForPublic()
            ->map(fn ($product) => [
                'image' => $product->image_url,
                'alt' => $product->image_alt,
                'caption' => $product->title,
                'description' => $product->description,
            ]);

        $productAdditionalItems = $this->galleryPhotoService
            ->getForPublic('produk')
            ->map(fn ($photo) => [
                'image' => $photo->image_url,
                'alt' => $photo->image_alt,
                'caption' => $photo->title,
                'description' => $photo->description,
            ]);

        $serviceCatalogItems = $this->catalogServiceService
            ->getForPublic()
            ->map(fn ($service) => [
                'image' => $service->image_url,
                'alt' => $service->image_alt,
                'caption' => $service->title,
                'description' => $service->description,
            ]);

        $serviceAdditionalItems = $this->galleryPhotoService
            ->getForPublic('layanan')
            ->map(fn ($photo) => [
                'image' => $photo->image_url,
                'alt' => $photo->image_alt,
                'caption' => $photo->title,
                'description' => $photo->description,
            ]);

        return view('web.gallery', [
            'company' => $this->companyProfileService->profile(),
            'galleryContent' => $this->galleryContentService->getForPublic(),
            'productGalleryItems' => $productCatalogItems
                ->concat($productAdditionalItems)
                ->values()
                ->all(),
            'serviceGalleryItems' => $serviceCatalogItems
                ->concat($serviceAdditionalItems)
                ->values()
                ->all(),
        ]);
    }
}