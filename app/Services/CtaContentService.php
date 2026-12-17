<?php

namespace App\Services;

use App\Models\CtaContent;

class CtaContentService
{
    public function getForEditing(): CtaContent
    {
        return CtaContent::query()
            ->where('slug', 'utama')
            ->firstOrFail();
    }

    public function getForPublic(): CtaContent
    {
        return $this->getForEditing();
    }

    public function update(array $data): CtaContent
    {
        $content = $this->getForEditing();
        $content->update($data);

        return $content->refresh();
    }
}