<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGalleryPhotoRequest;
use App\Http\Requests\Admin\UpdateGalleryPhotoRequest;
use App\Models\GalleryPhoto;
use App\Services\CatalogProductService;
use App\Services\CatalogServiceService;
use App\Services\CmsActivityLogger;
use App\Services\GalleryContentService;
use App\Services\GalleryPhotoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class GalleryPhotoController extends Controller
{
    public function __construct(
        private readonly GalleryPhotoService $galleryPhotoService,
        private readonly GalleryContentService $galleryContentService,
        private readonly CatalogProductService $catalogProductService,
        private readonly CatalogServiceService $catalogServiceService,
        private readonly CmsActivityLogger $cmsActivityLogger
    ) {
    }

    public function index(Request $request): View
    {
        $type = $request->query('type', 'produk');

        if (! in_array($type, ['produk', 'layanan'], true)) {
            $type = 'produk';
        }

        return view('admin.gallery.photos.index', [
            'products' => $this->catalogProductService->getForPublic(),
            'services' => $this->catalogServiceService->getForPublic(),
            'photos' => $this->galleryPhotoService->paginate($type),
            'selectedType' => $type,
            'galleryContent' => $this->galleryContentService->getForEditing(),
        ]);
    }

    public function create(Request $request): View
    {
        $type = $request->query('type', 'produk');

        if (! in_array($type, ['produk', 'layanan'], true)) {
            $type = 'produk';
        }

        return view('admin.gallery.photos.create', [
            'selectedType' => $type,
        ]);
    }

    public function store(StoreGalleryPhotoRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $image = $request->file('image');

            unset($data['image']);

            $photo = $this->galleryPhotoService->store($data, $image);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Foto galeri gagal ditambahkan.');
        }

        $galleryName = $photo->type === 'layanan'
            ? 'Galeri Layanan'
            : 'Galeri Produk';

        $this->cmsActivityLogger->log(
            'Galeri',
            'Ditambahkan',
            'Foto berhasil ditambahkan ke '.$galleryName.'.'
        );

        return redirect()
            ->route('admin.gallery.photos.index', ['type' => $photo->type])
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(GalleryPhoto $photo): View
    {
        return view('admin.gallery.photos.edit', [
            'photo' => $photo,
            'selectedType' => $photo->type,
        ]);
    }

    public function update(
        UpdateGalleryPhotoRequest $request,
        GalleryPhoto $photo
    ): RedirectResponse {
        try {
            $data = $request->validated();
            $image = $request->file('image');

            unset($data['image']);

            $this->galleryPhotoService->update($photo, $data, $image);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Foto galeri gagal diperbarui.');
        }

        $galleryName = $photo->type === 'layanan'
            ? 'Galeri Layanan'
            : 'Galeri Produk';

        $this->cmsActivityLogger->log(
            'Galeri',
            'Diperbarui',
            'Foto pada '.$galleryName.' berhasil diperbarui.'
        );

        return redirect()
            ->route('admin.gallery.photos.index', ['type' => $photo->type])
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(GalleryPhoto $photo): RedirectResponse
    {
        $type = $photo->type;

        try {
            $this->galleryPhotoService->delete($photo);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.gallery.photos.index', ['type' => $type])
                ->with('error', 'Foto galeri gagal dihapus.');
        }

        $galleryName = $type === 'layanan'
            ? 'Galeri Layanan'
            : 'Galeri Produk';

        $this->cmsActivityLogger->log(
            'Galeri',
            'Dihapus',
            'Foto berhasil dihapus dari '.$galleryName.'.'
        );

        return redirect()
            ->route('admin.gallery.photos.index', ['type' => $type])
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}