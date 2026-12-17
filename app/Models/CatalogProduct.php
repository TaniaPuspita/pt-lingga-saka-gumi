<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class CatalogProduct extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'description',
        'image',
        'image_alt',
        'sort_order',
        'is_active',
        'eyebrow',
        'title_first',
        'title_second',
        'detail_heading',
        'detail_description',
        'detail_image',
        'detail_image_alt',
        'highlights',
        'benefits',
        'product_information',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'highlights' => 'array',
            'benefits' => 'array',
            'product_information' => 'array',
        ];
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (str_starts_with($this->image, 'images/')) {
                return asset($this->image);
            }

            return asset('storage/'.$this->image);
        });
    }

    protected function imagePath(): Attribute
    {
        if (str_starts_with($this->image, 'images/')) {
            return Attribute::get(fn (): string => $this->image);
        }

        return Attribute::get(fn (): string => 'storage/'.$this->image);
    }

    protected function detailImageUrl(): Attribute
    {
        $image = $this->detail_image ?: $this->image;

        if (str_starts_with($image, 'images/')) {
            return Attribute::get(fn (): string => asset($image));
        }

        return Attribute::get(fn (): string => asset('storage/'.$image));
    }
}