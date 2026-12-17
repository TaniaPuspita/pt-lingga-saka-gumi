<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContactPageContentRequest;
use App\Services\CompanyProfileService;
use App\Services\ContactPageContentService;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class ContactPageContentController extends Controller
{
    public function __construct(
        private readonly ContactPageContentService $contactPageContentService,
        private readonly CompanyProfileService $companyProfileService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function edit(): RedirectResponse
    {
        return redirect()->route('admin.contact.sections.edit', [
            'section' => 'hero',
        ]);
    }

    public function editSection(string $section): View
    {
        $sectionTitles = [
            'hero' => 'Hero Kontak',
            'informasi-kontak' => 'Informasi Kontak',
            'maps' => 'Lokasi dan Maps',
        ];

        abort_unless(array_key_exists($section, $sectionTitles), 404);

        return view('admin.contact.edit', [
            'content' => $this->contactPageContentService->getForEditing(),
            'company' => $this->companyProfileService->profile(),
            'section' => $section,
            'sectionTitle' => $sectionTitles[$section],
        ]);
    }

    public function updateSection(
        UpdateContactPageContentRequest $request,
        string $section
    ): RedirectResponse {
        try {
            $this->contactPageContentService->update($request->validated());
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Konten '.$this->sectionName($section).' gagal disimpan.');
        }

        $sectionName = $this->sectionName($section);

        $this->cmsActivityLogger->log(
            'Kontak',
            'Diperbarui',
            $sectionName.' berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.contact.sections.edit', ['section' => $section])
            ->with('success', 'Konten '.$sectionName.' berhasil disimpan.');
    }

    private function sectionName(string $section): string
    {
        return match ($section) {
            'hero' => 'Hero Kontak',
            'informasi-kontak' => 'Informasi Kontak',
            'maps' => 'Lokasi dan Maps',
            default => 'Kontak',
        };
    }
}