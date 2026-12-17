<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProductServiceContentRequest;
use App\Services\CmsActivityLogger;
use App\Services\CompanyProfileService;
use App\Services\ProductServiceContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class ProductServiceContentController extends Controller
{
    public function __construct(
        private readonly ProductServiceContentService $productServiceContentService,
        private readonly CompanyProfileService $companyProfileService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function edit(): View
    {
        return view('admin.product-service.edit', [
            'content' => $this->productServiceContentService->getForEditing(),
            'company' => $this->companyProfileService->profile(),
        ]);
    }

    public function update(
        UpdateProductServiceContentRequest $request,
        string $section = 'hero'
    ): RedirectResponse {
        try {
            $this->productServiceContentService->update($request->validated());
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Konten Produk & Layanan gagal disimpan.');
        }

        $sectionName = match ($section) {
            'produk' => 'Pengantar Produk',
            'layanan' => 'Pengantar Layanan',
            default => 'Hero Produk & Layanan',
        };

        $this->cmsActivityLogger->log(
            'Produk & Layanan',
            'Diperbarui',
            $sectionName.' berhasil diperbarui.'
        );

        $destination = match ($section) {
            'produk' => 'admin.product-service.products.index',
            'layanan' => 'admin.product-service.services.index',
            default => 'admin.product-service.edit',
        };

        return redirect()
            ->route($destination)
            ->with('success', 'Konten berhasil disimpan.');
    }
}