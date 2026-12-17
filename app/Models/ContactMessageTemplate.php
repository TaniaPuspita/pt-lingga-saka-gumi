<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessageTemplate extends Model
{
    protected $fillable = [
        'name',
        'body',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }
}