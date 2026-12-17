<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBerandaProductRequest;
use App\Http\Requests\Admin\UpdateBerandaProductRequest;
use App\Models\BerandaProduct;
use App\Services\BerandaProductService;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Throwable;

class BerandaProductController extends Controller
{
    public function __construct(
        private readonly BerandaProductService $berandaProductService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    /**
     * Arahkan alamat lama ke halaman Produk Beranda.
     */
    public function index(): RedirectResponse
    {
        return $this->backToProducts();
    }

    /**
     * Arahkan halaman tambah lama ke halaman Produk Beranda.
     */
    public function create(): RedirectResponse
    {
        return $this->backToProducts();
    }

    public function store(StoreBerandaProductRequest $request): RedirectResponse
    {
        try {
            $this->berandaProductService->store(
                $request->safe()->except('image'),
                $request->file('image')
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Kartu produk gagal ditambahkan.');
        }

        $this->cmsActivityLogger->log(
            'Beranda',
            'Ditambahkan',
            'Kartu produk berhasil ditambahkan ke Beranda.'
        );

        return $this->backToProducts()
            ->with('success', 'Kartu produk berhasil ditambahkan.');
    }

    /**
     * Arahkan halaman edit lama ke halaman Produk Beranda.
     */
    public function edit(BerandaProduct $product): RedirectResponse
    {
        return $this->backToProducts();
    }

    public function update(
        UpdateBerandaProductRequest $request,
        BerandaProduct $product
    ): RedirectResponse {
        try {
            $this->berandaProductService->update(
                $product,
                $request->safe()->except('image'),
                $request->file('image')
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Kartu produk gagal diperbarui.');
        }

        $this->cmsActivityLogger->log(
            'Beranda',
            'Diperbarui',
            'Kartu produk Beranda berhasil diperbarui.'
        );

        return $this->backToProducts()
            ->with('success', 'Kartu produk berhasil diperbarui.');
    }

    public function destroy(BerandaProduct $product): RedirectResponse
    {
        try {
            $this->berandaProductService->delete($product);
        } catch (Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Kartu produk gagal dihapus.');
        }

        $this->cmsActivityLogger->log(
            'Beranda',
            'Dihapus',
            'Kartu produk Beranda berhasil dihapus.'
        );

        return $this->backToProducts()
            ->with('success', 'Kartu produk berhasil dihapus.');
    }

    private function backToProducts(): RedirectResponse
    {
        return redirect()->route('admin.beranda.sections.edit', [
            'section' => 'produk',
        ]);
    }
}