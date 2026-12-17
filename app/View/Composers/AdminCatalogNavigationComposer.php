<?php

namespace App\View\Composers;

use App\Services\CatalogProductService;
use App\Services\CatalogServiceService;
use Illuminate\View\View;

class AdminCatalogNavigationComposer
{
    public function __construct(
        private readonly CatalogProductService $catalogProductService,
        private readonly CatalogServiceService $catalogServiceService
    ) {
    }

    public function compose(View $view): void
    {
        $view->with([
            'catalogProducts' => $this->catalogProductService->getForNavigation(),
            'catalogServices' => $this->catalogServiceService->getForNavigation(),
        ]);
    }
}