<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BerandaServiceService;
use App\Services\CatalogProductService;
use App\Services\CatalogServiceService;
use App\Services\CompanyProfileService;
use App\Services\ProductServiceContentService;
use Illuminate\Contracts\View\View;

class ProductServiceController extends Controller
{
    public function __construct(
        private readonly CompanyProfileService $companyProfileService,
        private readonly ProductServiceContentService $productServiceContentService,
        private readonly CatalogProductService $catalogProductService,
        private readonly CatalogServiceService $catalogServiceService
    ) {
    }

    public function __invoke(): View
    {
        return view('web.productservice', [
            'company' => $this->companyProfileService->profile(),
            'pageContent' => $this->productServiceContentService->getForPublic(),
            'products' => $this->catalogProductService->getForPublic(),
            'services' => $this->catalogServiceService->getForPublic(),
        ]);
    }
}