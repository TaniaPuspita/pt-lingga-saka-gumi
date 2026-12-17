<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAboutMissionRequest;
use App\Http\Requests\Admin\UpdateAboutMissionRequest;
use App\Models\AboutMission;
use App\Services\AboutMissionService;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Throwable;

class AboutMissionController extends Controller
{
    public function __construct(
        private readonly AboutMissionService $aboutMissionService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function store(StoreAboutMissionRequest $request): RedirectResponse
    {
        try {
            $this->aboutMissionService->store($request->validated());
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Poin Misi gagal ditambahkan.');
        }

        $this->cmsActivityLogger->log(
            'Tentang Kami',
            'Ditambahkan',
            'Poin Misi berhasil ditambahkan.'
        );

        return $this->backToVisionMission()
            ->with('success', 'Poin Misi berhasil ditambahkan.');
    }

    public function update(
        UpdateAboutMissionRequest $request,
        AboutMission $mission
    ): RedirectResponse {
        try {
            $this->aboutMissionService->update(
                $mission,
                $request->validated()
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Poin Misi gagal diperbarui.');
        }

        $this->cmsActivityLogger->log(
            'Tentang Kami',
            'Diperbarui',
            'Poin Misi berhasil diperbarui.'
        );

        return $this->backToVisionMission()
            ->with('success', 'Poin Misi berhasil diperbarui.');
    }

    public function destroy(AboutMission $mission): RedirectResponse
    {
        try {
            $this->aboutMissionService->delete($mission);
        } catch (Throwable $exception) {
            report($exception);

            return $this->backToVisionMission()
                ->with('error', 'Poin Misi gagal dihapus.');
        }

        $this->cmsActivityLogger->log(
            'Tentang Kami',
            'Dihapus',
            'Poin Misi berhasil dihapus.'
        );

        return $this->backToVisionMission()
            ->with('success', 'Poin Misi berhasil dihapus.');
    }

    private function backToVisionMission(): RedirectResponse
    {
        return redirect()->route('admin.about.sections.edit', [
            'section' => 'visi-misi',
        ]);
    }
}