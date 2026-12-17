<?php

namespace App\Services;

use App\Models\CmsActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CmsActivityLogger
{
    public function log(
        string $module,
        string $action,
        string $description
    ): void {
        $user = Auth::user();

        CmsActivity::create([
            'user_id' => $user?->id,
            'module' => $module,
            'action' => $action,
            'description' => $description,
            'user_name' => $user
                ? Str::limit($user->name, 150, '')
                : 'Admin',
        ]);
    }
}