<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\BerandaService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Throwable;

class BerandaServiceService
{
    public function getForPublic(): Collection
    {
        return BerandaService::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return BerandaService::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate($perPage);
    }

    public function store(array $data): BerandaService
    {
        /** @var UploadedFile $image */
        $image = $data['image'];
        $imagePath = UploadHelper::store($image, 'beranda/layanan');

        try {
            unset($data['image']);

            return BerandaService::query()->create([
                ...$data,
                'image' => $imagePath,
            ]);
        } catch (Throwable $exception) {
            UploadHelper::delete($imagePath);

            throw $exception;
        }
    }

    public function update(BerandaService $service, array $data): BerandaService
    {
        $oldImagePath = $service->image;
        $newImagePath = null;

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $newImagePath = UploadHelper::store(
                $data['image'],
                'beranda/layanan'
            );
        }

        try {
            unset($data['image']);

            if ($newImagePath !== null) {
                $data['image'] = $newImagePath;
            }

            $service->update($data);
        } catch (Throwable $exception) {
            if ($newImagePath !== null) {
                UploadHelper::delete($newImagePath);
            }

            throw $exception;
        }

        if ($newImagePath !== null) {
            UploadHelper::delete($oldImagePath);
        }

        return $service->refresh();
    }

    public function delete(BerandaService $service): void
    {
        $imagePath = $service->image;

        $service->delete();

        UploadHelper::delete($imagePath);
    }
}