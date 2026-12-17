<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCatalogProductRequest;
use App\Http\Requests\Admin\UpdateCatalogProductDetailRequest;
use App\Http\Requests\Admin\UpdateCatalogProductRequest;
use App\Models\CatalogProduct;
use App\Services\CatalogProductService;
use App\Services\CmsActivityLogger;
use App\Services\ProductServiceContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class CatalogProductController extends Controller
{
    public function __construct(
        private readonly CatalogProductService $catalogProductService,
        private readonly ProductServiceContentService $productServiceContentService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function index(): View
    {
        return view('admin.product-service.products.index', [
            'content' => $this->productServiceContentService->getForEditing(),
            'products' => $this->catalogProductService->paginate(),
            'previewProducts' => $this->catalogProductService->getForPublic(),
        ]);
    }

    public function create(): View
    {
        return view('admin.product-service.products.create');
    }

    public function store(StoreCatalogProductRequest $request): RedirectResponse
    {
        try {
            $this->catalogProductService->store(
                $request->safe()->except('image'),
                $request->file('image')
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Kartu produk gagal ditambahkan.');
        }

        $this->cmsActivityLogger->log(
            'Produk & Layanan',
            'Ditambahkan',
            'Produk baru berhasil ditambahkan ke katalog.'
        );

        return redirect()
            ->route('admin.product-service.products.index')
            ->with('success', 'Kartu produk berhasil ditambahkan.');
    }

    public function edit(CatalogProduct $product): View
    {
        return view('admin.product-service.products.edit', [
            'product' => $product,
        ]);
    }

    public function update(
        UpdateCatalogProductRequest $request,
        CatalogProduct $product
    ): RedirectResponse {
        try {
            $this->catalogProductService->update(
                $product,
                $request->safe()->except('image'),
                $request->file('image')
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Kartu produk gagal diperbarui.');
        }

        $this->cmsActivityLogger->log(
            'Produk & Layanan',
            'Diperbarui',
            'Data produk katalog berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.product-service.products.index')
            ->with('success', 'Kartu produk berhasil diperbarui.');
    }

    public function destroy(CatalogProduct $product): RedirectResponse
    {
        try {
            $this->catalogProductService->delete($product);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->with('error', 'Kartu produk gagal dihapus.');
        }

        $this->cmsActivityLogger->log(
            'Produk & Layanan',
            'Dihapus',
            'Produk berhasil dihapus dari katalog.'
        );

        return redirect()
            ->route('admin.product-service.products.index')
            ->with('success', 'Kartu produk berhasil dihapus.');
    }

    public function editDetail(string $slug, string $section): View
    {
        $sectionTitles = [
            'hero' => 'Hero Produk',
            'ringkasan' => 'Ringkasan Produk',
            'tentang-kategori' => 'Tentang Kategori',
            'keunggulan' => 'Keunggulan Produk',
            'informasi-produk' => 'Informasi Produk',
        ];

        abort_unless(isset($sectionTitles[$section]), 404);

        $product = $this->catalogProductService->findForEditing($slug);

        return view('admin.product-service.products.detail-edit', [
            'product' => $product,
            'section' => $section,
            'sectionTitle' => $sectionTitles[$section],
            'highlights' => $this->catalogProductService->highlightsFor($product),
            'productInformation' => $this->catalogProductService->productInformationFor($product),
        ]);
    }

    public function updateDetail(
        UpdateCatalogProductDetailRequest $request,
        string $slug,
        string $section
    ): RedirectResponse {
        try {
            $this->catalogProductService->updateDetails(
                $this->catalogProductService->findForEditing($slug),
                $request->safe()->except('detail_image_upload'),
                $request->file('detail_image_upload')
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Detail produk gagal diperbarui.');
        }

        $sectionNames = [
            'hero' => 'Hero',
            'ringkasan' => 'Ringkasan',
            'tentang-kategori' => 'Tentang Kategori',
            'keunggulan' => 'Keunggulan',
            'informasi-produk' => 'Informasi Produk',
        ];

        $sectionName = $sectionNames[$section] ?? 'Detail Produk';

        $this->cmsActivityLogger->log(
            'Produk & Layanan',
            'Diperbarui',
            $sectionName.' produk berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.product-service.products.details.edit', [
                'slug' => $slug,
                'section' => $section,
            ])
            ->with('success', 'Detail produk berhasil diperbarui.');
    }
}