<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CmsActivity extends Model
{
    protected $fillable = [
        'user_id',
        'module',
        'action',
        'description',
        'user_name',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}