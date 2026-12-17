<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BerandaContentService;
use App\Services\BerandaProductService;
use App\Services\BerandaServiceService;
use App\Services\CompanyProfileService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly CompanyProfileService $companyProfileService,
        private readonly BerandaContentService $berandaContentService,
        private readonly BerandaProductService $berandaProductService,
        private readonly BerandaServiceService $berandaServiceService
    ) {
    }

    public function __invoke(): View
    {
        $products = $this->berandaProductService->getForPublic();
        $services = $this->berandaServiceService->getForPublic();

        $galleryItems = $products
            ->map(fn ($product) => [
                'image' => asset($product->image_path),
                'alt' => $product->image_alt,
                'caption' => $product->title,
            ])
            ->concat(
                $services->map(fn ($service) => [
                    'image' => asset($service->image_path),
                    'alt' => $service->image_alt,
                    'caption' => $service->title,
                ])
            )
            ->values()
            ->all();

        return view('web.home', [
            'company' => $this->companyProfileService->profile(),
            'homepage' => $this->berandaContentService->getForPublic(),
            'products' => $products,
            'services' => $services,
            'galleryItems' => $galleryItems,
        ]);
    }
}