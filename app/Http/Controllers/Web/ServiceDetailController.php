<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CompanyProfileService;
use App\Services\ServiceDetailService;
use Illuminate\View\View;

class ServiceDetailController extends Controller
{
    public function __construct(
        private readonly ServiceDetailService $serviceDetailService,
        private readonly CompanyProfileService $companyProfileService,
    ) {}

    public function show(string $slug): View
    {
        $service = $this->serviceDetailService->findBySlug($slug);

        abort_if($service === null, 404);

        return view('web.service-detail', [
            'company' => $this->companyProfileService->profile(),
            'service' => $service,
        ]);
    }
}