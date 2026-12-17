<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CtaContent extends Model
{
    protected $fillable = [
        'slug',
        'heading',
        'description',
        'button_label',
    ];
}