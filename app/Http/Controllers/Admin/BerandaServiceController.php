<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBerandaServiceRequest;
use App\Http\Requests\Admin\UpdateBerandaServiceRequest;
use App\Models\BerandaService;
use App\Services\BerandaServiceService;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Throwable;

class BerandaServiceController extends Controller
{
    public function __construct(
        private readonly BerandaServiceService $berandaServiceService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function store(StoreBerandaServiceRequest $request): RedirectResponse
    {
        try {
            $this->berandaServiceService->store($request->validated());
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Kartu layanan gagal ditambahkan.');
        }

        $this->cmsActivityLogger->log(
            'Beranda',
            'Ditambahkan',
            'Kartu layanan berhasil ditambahkan ke Beranda.'
        );

        return $this->backToServices()
            ->with('success', 'Kartu layanan berhasil ditambahkan.');
    }

    public function update(
        UpdateBerandaServiceRequest $request,
        BerandaService $service
    ): RedirectResponse {
        try {
            $this->berandaServiceService->update(
                $service,
                $request->validated()
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Kartu layanan gagal diperbarui.');
        }

        $this->cmsActivityLogger->log(
            'Beranda',
            'Diperbarui',
            'Kartu layanan Beranda berhasil diperbarui.'
        );

        return $this->backToServices()
            ->with('success', 'Kartu layanan berhasil diperbarui.');
    }

    public function destroy(BerandaService $service): RedirectResponse
    {
        try {
            $this->berandaServiceService->delete($service);
        } catch (Throwable $exception) {
            report($exception);

            return $this->backToServices()
                ->with('error', 'Kartu layanan gagal dihapus.');
        }

        $this->cmsActivityLogger->log(
            'Beranda',
            'Dihapus',
            'Kartu layanan Beranda berhasil dihapus.'
        );

        return $this->backToServices()
            ->with('success', 'Kartu layanan berhasil dihapus.');
    }

    private function backToServices(): RedirectResponse
    {
        return redirect()->route('admin.beranda.sections.edit', [
            'section' => 'layanan',
        ]);
    }
}