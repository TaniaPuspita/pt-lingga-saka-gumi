<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateGalleryContentRequest;
use App\Http\Requests\Admin\UpdateGallerySectionTextRequest;
use App\Services\CmsActivityLogger;
use App\Services\CompanyProfileService;
use App\Services\GalleryContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class GalleryContentController extends Controller
{
    public function __construct(
        private readonly GalleryContentService $galleryContentService,
        private readonly CompanyProfileService $companyProfileService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function edit(): View
    {
        return view('admin.gallery.hero.edit', [
            'content' => $this->galleryContentService->getForEditing(),
            'company' => $this->companyProfileService->profile(),
        ]);
    }

    public function update(UpdateGalleryContentRequest $request): RedirectResponse
    {
        try {
            $this->galleryContentService->update($request->validated());
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Konten Hero Galeri gagal disimpan.');
        }

        $this->cmsActivityLogger->log(
            'Galeri',
            'Diperbarui',
            'Konten Hero Galeri berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.gallery.hero.edit')
            ->with('success', 'Konten Hero Galeri berhasil disimpan.');
    }

    public function updateSectionText(
        UpdateGallerySectionTextRequest $request
    ): RedirectResponse {
        try {
            $this->galleryContentService->update($request->validated());
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Judul dan deskripsi galeri gagal disimpan.');
        }

        $type = $request->query('type', 'produk');
        $galleryName = $type === 'layanan' ? 'Galeri Layanan' : 'Galeri Produk';

        $this->cmsActivityLogger->log(
            'Galeri',
            'Diperbarui',
            'Judul dan deskripsi '.$galleryName.' berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.gallery.photos.index', [
                'type' => $type,
            ])
            ->with('success', 'Judul dan deskripsi galeri berhasil disimpan.');
    }
}