<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class BerandaService extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'image_alt',
        'category',
        'process',
        'slug',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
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
}