<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsActivity;
use Illuminate\Contracts\View\View;

class CmsActivityController extends Controller
{
    public function index(): View
    {
        $activities = CmsActivity::query()
            ->latest()
            ->paginate(15);

        return view('admin.cms-activities.index', [
            'activities' => $activities,
        ]);
    }
}