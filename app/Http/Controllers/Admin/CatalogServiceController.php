<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCatalogServiceRequest;
use App\Http\Requests\Admin\UpdateCatalogServiceDetailRequest;
use App\Http\Requests\Admin\UpdateCatalogServiceRequest;
use App\Models\CatalogService;
use App\Services\CatalogServiceService;
use App\Services\CmsActivityLogger;
use App\Services\ProductServiceContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class CatalogServiceController extends Controller
{
    public function __construct(
        private readonly CatalogServiceService $catalogServiceService,
        private readonly ProductServiceContentService $productServiceContentService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function index(): View
    {
        return view('admin.product-service.services.index', [
            'content' => $this->productServiceContentService->getForEditing(),
            'services' => $this->catalogServiceService->paginate(),
            'previewServices' => $this->catalogServiceService->getForPublic(),
        ]);
    }

    public function create(): View
    {
        return view('admin.product-service.services.create');
    }

    public function store(StoreCatalogServiceRequest $request): RedirectResponse
    {
        try {
            $this->catalogServiceService->store(
                $request->safe()->except('image'),
                $request->file('image')
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Kartu layanan gagal ditambahkan.');
        }

        $this->cmsActivityLogger->log(
            'Produk & Layanan',
            'Ditambahkan',
            'Layanan baru berhasil ditambahkan ke katalog.'
        );

        return redirect()
            ->route('admin.product-service.services.index')
            ->with('success', 'Kartu layanan berhasil ditambahkan.');
    }

    public function edit(CatalogService $service): View
    {
        return view('admin.product-service.services.edit', [
            'service' => $service,
        ]);
    }

    public function update(
        UpdateCatalogServiceRequest $request,
        CatalogService $service
    ): RedirectResponse {
        try {
            $this->catalogServiceService->update(
                $service,
                $request->safe()->except('image'),
                $request->file('image')
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Kartu layanan gagal diperbarui.');
        }

        $this->cmsActivityLogger->log(
            'Produk & Layanan',
            'Diperbarui',
            'Data layanan katalog berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.product-service.services.index')
            ->with('success', 'Kartu layanan berhasil diperbarui.');
    }

    public function destroy(CatalogService $service): RedirectResponse
    {
        try {
            $this->catalogServiceService->delete($service);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->with('error', 'Kartu layanan gagal dihapus.');
        }

        $this->cmsActivityLogger->log(
            'Produk & Layanan',
            'Dihapus',
            'Layanan berhasil dihapus dari katalog.'
        );

        return redirect()
            ->route('admin.product-service.services.index')
            ->with('success', 'Kartu layanan berhasil dihapus.');
    }

    public function editDetail(string $slug, string $section): View
    {
        $sectionTitles = [
            'hero' => 'Hero Layanan',
            'ringkasan' => 'Ringkasan Layanan',
            'tentang-layanan' => 'Tentang Layanan',
            'informasi-layanan' => 'Informasi Layanan',
            'alur-layanan' => 'Alur Layanan',
        ];

        abort_unless(isset($sectionTitles[$section]), 404);

        return view('admin.product-service.services.detail-edit', [
            'service' => $this->catalogServiceService->findForEditing($slug),
            'section' => $section,
            'sectionTitle' => $sectionTitles[$section],
        ]);
    }

    public function updateDetail(
        UpdateCatalogServiceDetailRequest $request,
        string $slug,
        string $section
    ): RedirectResponse {
        try {
            $this->catalogServiceService->updateDetails(
                $this->catalogServiceService->findForEditing($slug),
                $request->safe()->except('detail_image_upload'),
                $request->file('detail_image_upload')
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Detail layanan gagal diperbarui.');
        }

        $sectionNames = [
            'hero' => 'Hero',
            'ringkasan' => 'Ringkasan',
            'tentang-layanan' => 'Tentang Layanan',
            'informasi-layanan' => 'Informasi Layanan',
            'alur-layanan' => 'Alur Layanan',
        ];

        $sectionName = $sectionNames[$section] ?? 'Detail Layanan';

        $this->cmsActivityLogger->log(
            'Produk & Layanan',
            'Diperbarui',
            $sectionName.' berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.product-service.services.details.edit', [
                'slug' => $slug,
                'section' => $section,
            ])
            ->with('success', 'Detail layanan berhasil diperbarui.');
    }
}