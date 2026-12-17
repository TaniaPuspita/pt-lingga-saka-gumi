<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\GalleryContent;
use Illuminate\Http\UploadedFile;

class GalleryContentService
{
    public function getForEditing(): GalleryContent
    {
        return GalleryContent::query()
            ->where('slug', 'utama')
            ->firstOrFail();
    }

    public function getForPublic(): GalleryContent
    {
        return $this->getForEditing();
    }

    public function update(array $data): GalleryContent
    {
        $content = $this->getForEditing();
        $image = $data['hero_image'] ?? null;

        unset($data['hero_image']);

        if ($image instanceof UploadedFile) {
            $data['hero_image'] = UploadHelper::replaceImage(
                $image,
                $content->hero_image,
                'gallery'
            );
        }

        $content->update($data);

        return $content->refresh();
    }
}