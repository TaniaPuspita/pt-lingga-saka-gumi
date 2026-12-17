<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateFooterContentRequest;
use App\Services\CmsActivityLogger;
use App\Services\CompanyProfileService;
use App\Services\ContactPageContentService;
use App\Services\FooterContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class FooterContentController extends Controller
{
    public function __construct(
        private readonly FooterContentService $footerContentService,
        private readonly ContactPageContentService $contactPageContentService,
        private readonly CompanyProfileService $companyProfileService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function edit(): View
    {
        return view('admin.footer.edit', [
            'content' => $this->footerContentService->getForEditing(),
            'contactContent' => $this->contactPageContentService->getForEditing(),
            'company' => $this->companyProfileService->profile(),
        ]);
    }

    public function update(UpdateFooterContentRequest $request): RedirectResponse
    {
        try {
            $this->footerContentService->update($request->validated());
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Konten Footer gagal disimpan.');
        }

        $this->cmsActivityLogger->log(
            'Footer',
            'Diperbarui',
            'Konten Footer berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.footer.edit')
            ->with('success', 'Konten Footer berhasil disimpan.');
    }
}