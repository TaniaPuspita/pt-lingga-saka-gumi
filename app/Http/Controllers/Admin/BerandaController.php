<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBerandaRequest;
use App\Http\Requests\Admin\UpdateBerandaSectionRequest;
use App\Models\BerandaProduct;
use App\Models\BerandaService;
use App\Services\BerandaContentService;
use App\Services\BerandaProductService;
use App\Services\BerandaServiceService;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class BerandaController extends Controller
{
    public function __construct(
        private readonly BerandaContentService $berandaContentService,
        private readonly BerandaProductService $berandaProductService,
        private readonly BerandaServiceService $berandaServiceService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function edit(): RedirectResponse
    {
        return redirect()->route('admin.beranda.sections.edit', [
            'section' => 'hero',
        ]);
    }

    public function update(UpdateBerandaRequest $request): RedirectResponse
    {
        try {
            $this->berandaContentService->update($request->validated());
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Konten Beranda gagal diperbarui.');
        }

        $this->cmsActivityLogger->log(
            'Beranda',
            'Diperbarui',
            'Konten utama Beranda berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.beranda.sections.edit', ['section' => 'hero'])
            ->with('success', 'Konten Beranda berhasil diperbarui.');
    }

    public function editSection(string $section): View
    {
        $sectionTitles = [
            'hero' => 'Hero Beranda',
            'komitmen' => 'Komitmen Kami',
            'tentang-kami' => 'Tentang Kami di Beranda',
            'produk' => 'Produk Beranda',
            'layanan' => 'Layanan Beranda',
            'galeri' => 'Galeri Beranda',
        ];

        $viewData = [
            'content' => $this->berandaContentService->getForEditing(),
            'section' => $section,
            'sectionTitle' => $sectionTitles[$section],
        ];

        if ($section === 'produk') {
            $viewData['products'] = $this->berandaProductService->paginate();
            $viewData['activeProducts'] = $this->berandaProductService->getForPublic();
            $viewData['newProduct'] = new BerandaProduct();
        }

        if ($section === 'layanan') {
            $viewData['serviceCards'] = $this->berandaServiceService->paginate(100);
            $viewData['activeServiceCards'] = $this->berandaServiceService->getForPublic();
            $viewData['newService'] = new BerandaService();
        }

        if ($section === 'galeri') {
            $products = $this->berandaProductService->getForPublic();
            $services = $this->berandaServiceService->getForPublic();

            $viewData['galleryItems'] = $products
                ->map(fn ($product) => [
                    'image' => asset($product->image_path),
                    'alt' => $product->image_alt,
                    'caption' => $product->title,
                ])
                ->concat(
                    $services->map(fn ($service) => [
                        'image' => asset($service->image_path),
                        'alt' => $service->image_alt,
                        'caption' => $service->title,
                    ])
                )
                ->values()
                ->all();
        }

        return view('admin.beranda.edit', $viewData);
    }

    public function updateSection(
        UpdateBerandaSectionRequest $request,
        string $section
    ): RedirectResponse {
        try {
            $this->berandaContentService->updateSection(
                $section,
                $request->validated()
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Perubahan section Beranda gagal disimpan.');
        }

        $sectionNames = [
            'hero' => 'Hero Beranda',
            'komitmen' => 'Komitmen Beranda',
            'tentang-kami' => 'Tentang Kami di Beranda',
            'produk' => 'Pengantar Produk Beranda',
            'layanan' => 'Pengantar Layanan Beranda',
            'galeri' => 'Galeri Beranda',
        ];

        $sectionName = $sectionNames[$section] ?? 'Konten Beranda';

        $this->cmsActivityLogger->log(
            'Beranda',
            'Diperbarui',
            $sectionName.' berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.beranda.sections.edit', ['section' => $section])
            ->with('success', 'Perubahan berhasil disimpan.');
    }
}