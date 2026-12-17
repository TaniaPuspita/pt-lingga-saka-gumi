<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\FooterContent;
use Illuminate\Http\UploadedFile;

class FooterContentService
{
    public function getForEditing(): FooterContent
    {
        return FooterContent::query()
            ->where('slug', 'utama')
            ->firstOrFail();
    }

    public function getForPublic(): FooterContent
    {
        return $this->getForEditing();
    }

    public function update(array $data): FooterContent
    {
        $content = $this->getForEditing();
        $logo = $data['logo'] ?? null;

        unset($data['logo']);

        if ($logo instanceof UploadedFile) {
            $data['logo_path'] = UploadHelper::replaceImage(
                $logo,
                $content->logo_path,
                'footer'
            );
        }

        $content->update($data);

        return $content->refresh();
    }
}