<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\AboutContent;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;
use Throwable;

class AboutContentService
{
    private const CONTENT_SLUG = 'utama';

    public function getForEditing(): AboutContent
    {
        return AboutContent::query()
            ->where('slug', self::CONTENT_SLUG)
            ->firstOrFail();
    }

    public function getForPublic(): AboutContent
    {
        return $this->getForEditing();
    }

    public function updateSection(string $section, array $data): AboutContent
    {
        $content = $this->getForEditing();
        $imageField = $this->imageFieldFor($section);
        $oldImagePath = $imageField ? $content->{$imageField} : null;
        $newImagePath = null;

        if ($imageField && ($data[$imageField] ?? null) instanceof UploadedFile) {
            $directory = $section === 'hero'
                ? 'tentang-kami/hero'
                : 'tentang-kami/profil';

            $newImagePath = UploadHelper::store($data[$imageField], $directory);
            $data[$imageField] = $newImagePath;
        }

        try {
            $content->update($data);
        } catch (Throwable $exception) {
            if ($newImagePath !== null) {
                UploadHelper::delete($newImagePath);
            }

            throw $exception;
        }

        if ($newImagePath !== null) {
            UploadHelper::delete($oldImagePath);
        }

        return $content->refresh();
    }

    private function imageFieldFor(string $section): ?string
    {
        return match ($section) {
            'hero' => 'hero_image',
            'profil-perusahaan' => 'profile_image',
            'informasi-utama', 'visi-misi' => null,
            default => throw new InvalidArgumentException(
                'Section Tentang Kami tidak dikenali.'
            ),
        };
    }
}