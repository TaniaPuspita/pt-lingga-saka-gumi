<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\ProductServiceContent;
use Illuminate\Http\UploadedFile;

class ProductServiceContentService
{
    public function getForEditing(): ProductServiceContent
    {
        return ProductServiceContent::query()
            ->where('slug', 'utama')
            ->firstOrFail();
    }

    public function getForPublic(): ProductServiceContent
    {
        return $this->getForEditing();
    }

    public function update(array $data): ProductServiceContent
    {
        $content = $this->getForEditing();
        $image = $data['hero_image'] ?? null;

        unset($data['hero_image']);

        if ($image instanceof UploadedFile) {
            $data['hero_image'] = UploadHelper::replaceImage(
                $image,
                $content->hero_image,
                'product-service'
            );
        }

        $content->update($data);

        return $content->refresh();
    }
}