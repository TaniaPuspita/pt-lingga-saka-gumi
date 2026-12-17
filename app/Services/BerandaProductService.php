<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\BerandaProduct;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Throwable;

class BerandaProductService
{
    public function getForPublic(): Collection
    {
        return BerandaProduct::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return BerandaProduct::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate($perPage);
    }

    public function store(array $data, UploadedFile $image): BerandaProduct
    {
        $path = UploadHelper::store($image, 'beranda/produk');

        try {
            $data['sort_order'] ??= ((int) BerandaProduct::max('sort_order')) + 1;

            return BerandaProduct::create([
                ...$data,
                'image' => $path,
            ]);
        } catch (Throwable $e) {
            UploadHelper::delete($path);

            throw $e;
        }
    }

    public function update(
        BerandaProduct $product,
        array $data,
        ?UploadedFile $image = null
    ): BerandaProduct {
        $oldPath = $product->image;
        $newPath = $image
            ? UploadHelper::store($image, 'beranda/produk')
            : null;

        if (($data['sort_order'] ?? null) === null) {
            unset($data['sort_order']);
        }

        try {
            $product->update(
                $newPath
                    ? [...$data, 'image' => $newPath]
                    : $data
            );
        } catch (Throwable $e) {
            UploadHelper::delete($newPath);

            throw $e;
        }

        if ($newPath) {
            UploadHelper::delete($oldPath);
        }

        return $product->refresh();
    }

    public function delete(BerandaProduct $product): void
    {
        $imagePath = $product->image;

        $product->delete();

        UploadHelper::delete($imagePath);
    }
}