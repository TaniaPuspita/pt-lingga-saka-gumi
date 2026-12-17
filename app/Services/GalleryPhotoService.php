<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\GalleryPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Throwable;

class GalleryPhotoService
{
    public function paginate(?string $type = null, int $perPage = 10): LengthAwarePaginator
    {
        return GalleryPhoto::query()
            ->when($type, fn ($query) => $query->where('type', $type))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getForPublic(string $type): Collection
    {
        return GalleryPhoto::query()
            ->where('type', $type)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function store(array $data, UploadedFile $image): GalleryPhoto
    {
        $type = $data['type'];
        $imagePath = UploadHelper::store($image, 'gallery/'.$type);

        try {
            $data['sort_order'] ??= ((int) GalleryPhoto::query()
                ->where('type', $type)
                ->max('sort_order')) + 1;

            $data['is_active'] = (bool) ($data['is_active'] ?? true);
            $data['image'] = $imagePath;

            return GalleryPhoto::query()->create($data);
        } catch (Throwable $exception) {
            UploadHelper::delete($imagePath);

            throw $exception;
        }
    }

    public function update(
        GalleryPhoto $photo,
        array $data,
        ?UploadedFile $image = null
    ): GalleryPhoto {
        $oldImagePath = $photo->image;
        $newImagePath = $image
            ? UploadHelper::store($image, 'gallery/'.($data['type'] ?? $photo->type))
            : null;

        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        try {
            if ($newImagePath !== null) {
                $data['image'] = $newImagePath;
            }

            $photo->update($data);
        } catch (Throwable $exception) {
            UploadHelper::delete($newImagePath);

            throw $exception;
        }

        if ($newImagePath !== null) {
            $this->deleteUploadedImage($oldImagePath);
        }

        return $photo->refresh();
    }

    public function delete(GalleryPhoto $photo): void
    {
        $imagePath = $photo->image;

        $photo->delete();

        $this->deleteUploadedImage($imagePath);
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            UploadHelper::delete($path);
        }
    }
}