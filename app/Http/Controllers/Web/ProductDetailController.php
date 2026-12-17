<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CompanyProfileService;
use App\Services\ProductDetailService;
use Illuminate\View\View;

class ProductDetailController extends Controller
{
    public function __construct(
        private readonly ProductDetailService $productDetailService,
        private readonly CompanyProfileService $companyProfileService,
    ) {}

    public function show(string $slug): View
    {
        $product = $this->productDetailService->findBySlug($slug);

        abort_if($product === null, 404);

        return view('web.product-detail', [
            'company' => $this->companyProfileService->profile(),
            'product' => $product,
        ]);
    }
}