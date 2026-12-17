<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\ContactPageContent;
use Illuminate\Http\UploadedFile;

class ContactPageContentService
{
    public function getForEditing(): ContactPageContent
    {
        return ContactPageContent::query()
            ->where('slug', 'utama')
            ->firstOrFail();
    }

    public function getForPublic(): ContactPageContent
    {
        return $this->getForEditing();
    }

    public function update(array $data): ContactPageContent
    {
        $content = $this->getForEditing();
        $image = $data['hero_image'] ?? null;

        unset($data['hero_image']);

        if ($image instanceof UploadedFile) {
            $data['hero_image'] = UploadHelper::replaceImage(
                $image,
                $content->hero_image,
                'contact'
            );
        }

        $content->update($data);

        return $content->refresh();
    }
}