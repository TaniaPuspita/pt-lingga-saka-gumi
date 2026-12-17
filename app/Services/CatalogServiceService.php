<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\CatalogService;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Throwable;

class CatalogServiceService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return CatalogService::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate($perPage);
    }

    public function getForPublic(): Collection
    {
        return CatalogService::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function getForNavigation(): Collection
    {
        return CatalogService::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function findForEditing(string $slug): CatalogService
    {
        return CatalogService::query()
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function findActiveBySlug(string $slug): ?CatalogService
    {
        return CatalogService::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();
    }

    public function store(array $data, UploadedFile $image): CatalogService
    {
        $imagePath = UploadHelper::store($image, 'catalog/layanan');
        $title = $data['title'];
        $description = $data['description'];

        try {
            $data['sort_order'] ??= ((int) CatalogService::max('sort_order')) + 1;
            $data['is_active'] ??= true;

            return CatalogService::query()->create([
                ...$data,
                'slug' => $this->makeUniqueSlug($title),
                'image' => $imagePath,
                'eyebrow' => 'Layanan Kami / '.$title,
                'title_first' => $title,
                'title_second' => '',
                'detail_heading' => $title,
                'detail_description' => $description,
                'detail_image_alt' => $data['image_alt'],
                'highlights' => [
                    [
                        'title' => 'Lingkup Layanan',
                        'description' => 'Diskusikan lingkup layanan bersama tim.',
                    ],
                    [
                        'title' => 'Penyesuaian Kebutuhan',
                        'description' => 'Sesuaikan kebutuhan dengan layanan yang tersedia.',
                    ],
                    [
                        'title' => 'Konsultasi Tim',
                        'description' => 'Hubungi tim untuk membahas layanan.',
                    ],
                ],
                'information' => [
                    'Lingkup layanan dibahas sesuai kebutuhan.',
                    'Rincian layanan dapat dikonsultasikan bersama tim.',
                    'Tindak lanjut dibicarakan setelah konsultasi.',
                ],
                'steps' => [
                    [
                        'title' => 'Sampaikan kebutuhan',
                        'description' => 'Ceritakan kebutuhan layanan Anda.',
                    ],
                    [
                        'title' => 'Diskusikan rincian',
                        'description' => 'Bahas rincian layanan bersama tim.',
                    ],
                    [
                        'title' => 'Tindak lanjut',
                        'description' => 'Lanjutkan sesuai hasil diskusi.',
                    ],
                ],
            ]);
        } catch (Throwable $exception) {
            UploadHelper::delete($imagePath);

            throw $exception;
        }
    }

    public function update(
        CatalogService $service,
        array $data,
        ?UploadedFile $image = null
    ): CatalogService {
        $oldImagePath = $service->image;
        $newImagePath = $image
            ? UploadHelper::store($image, 'catalog/layanan')
            : null;

        if (($data['sort_order'] ?? null) === null) {
            unset($data['sort_order']);
        }

        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        try {
            if ($newImagePath !== null) {
                $data['image'] = $newImagePath;
            }

            $service->update($data);
        } catch (Throwable $exception) {
            UploadHelper::delete($newImagePath);

            throw $exception;
        }

        if ($newImagePath !== null) {
            $this->deleteUploadedImage($oldImagePath);
        }

        return $service->refresh();
    }

    public function updateDetails(
        CatalogService $service,
        array $data,
        ?UploadedFile $detailImage = null
    ): CatalogService {
        $oldImagePath = $service->detail_image;
        $newImagePath = $detailImage
            ? UploadHelper::store($detailImage, 'catalog/layanan/detail')
            : null;

        if (array_key_exists('title_second', $data)) {
            $data['title_second'] ??= '';
        }

        try {
            if ($newImagePath !== null) {
                $data['detail_image'] = $newImagePath;
            }

            $service->update($data);
        } catch (Throwable $exception) {
            UploadHelper::delete($newImagePath);

            throw $exception;
        }

        if ($newImagePath !== null) {
            $this->deleteUploadedImage($oldImagePath);
        }

        return $service->refresh();
    }

    public function delete(CatalogService $service): void
    {
        $imagePath = $service->image;
        $detailImagePath = $service->detail_image;

        $service->delete();

        $this->deleteUploadedImage($imagePath);

        if ($detailImagePath !== $imagePath) {
            $this->deleteUploadedImage($detailImagePath);
        }
    }

    private function makeUniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'layanan';
        $slug = $baseSlug;
        $number = 2;

        while (CatalogService::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$number;
            $number++;
        }

        return $slug;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            UploadHelper::delete($path);
        }
    }
}