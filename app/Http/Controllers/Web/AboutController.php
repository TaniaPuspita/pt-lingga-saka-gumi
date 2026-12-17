<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AboutContentService;
use App\Services\AboutMissionService;
use App\Services\CompanyProfileService;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    public function __construct(
        private readonly CompanyProfileService $companyProfileService,
        private readonly AboutContentService $aboutContentService,
        private readonly AboutMissionService $aboutMissionService
    ) {
    }

    public function __invoke(): View
    {
        return view('web.about', [
            'company' => $this->companyProfileService->profile(),
            'about' => $this->aboutContentService->getForPublic(),
            'missions' => $this->aboutMissionService->getForPublic(),
        ]);
    }
}