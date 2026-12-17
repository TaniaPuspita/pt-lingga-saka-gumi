<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CompanyProfileService;
use App\Services\ContactPageContentService;
use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    public function __construct(
        private readonly CompanyProfileService $companyProfileService,
        private readonly ContactPageContentService $contactPageContentService
    ) {
    }

    public function __invoke(): View
    {
        return view('web.contact', [
            'company' => $this->companyProfileService->profile(),
            'contactContent' => $this->contactPageContentService->getForPublic(),
        ]);
    }
}