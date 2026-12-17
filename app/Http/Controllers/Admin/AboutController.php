<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAboutSectionRequest;
use App\Services\AboutContentService;
use App\Services\AboutMissionService;
use App\Services\CmsActivityLogger;
use App\Services\CompanyProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class AboutController extends Controller
{
    public function __construct(
        private readonly AboutContentService $aboutContentService,
        private readonly AboutMissionService $aboutMissionService,
        private readonly CompanyProfileService $companyProfileService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function editSection(string $section): View
    {
        $sectionTitles = [
            'hero' => 'Hero Tentang Kami',
            'profil-perusahaan' => 'Profil Perusahaan',
            'informasi-utama' => 'Informasi Utama',
            'visi-misi' => 'Visi & Misi',
        ];

        abort_unless(array_key_exists($section, $sectionTitles), 404);

        $viewData = [
            'section' => $section,
            'sectionTitle' => $sectionTitles[$section],
            'content' => $this->aboutContentService->getForEditing(),
            'company' => $this->companyProfileService->profile(),
        ];

        if ($section === 'visi-misi') {
            $viewData['missions'] = $this->aboutMissionService->getForManagement();
        }

        return view('admin.about.edit', $viewData);
    }

    public function updateSection(
        UpdateAboutSectionRequest $request,
        string $section
    ): RedirectResponse {
        try {
            $this->aboutContentService->updateSection(
                $section,
                $request->validated()
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Perubahan Tentang Kami gagal disimpan.');
        }

        $sectionNames = [
            'hero' => 'Hero Tentang Kami',
            'profil-perusahaan' => 'Profil Perusahaan',
            'informasi-utama' => 'Informasi Utama Tentang Kami',
            'visi-misi' => 'Konten Visi dan Misi',
        ];

        $sectionName = $sectionNames[$section] ?? 'Konten Tentang Kami';

        $this->cmsActivityLogger->log(
            'Tentang Kami',
            'Diperbarui',
            $sectionName.' berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.about.sections.edit', ['section' => $section])
            ->with('success', 'Perubahan berhasil disimpan.');
    }
}