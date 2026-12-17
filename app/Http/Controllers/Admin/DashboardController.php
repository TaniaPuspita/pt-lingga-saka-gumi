<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogProduct;
use App\Models\CatalogService;
use App\Models\CmsActivity;
use App\Models\GalleryPhoto;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'userName' => auth()->user()->name,
            'activities' => CmsActivity::query()
                ->latest()
                ->take(5)
                ->get(),
            'productCount' => CatalogProduct::query()->count(),
            'serviceCount' => CatalogService::query()->count(),
            'galleryPhotoCount' => GalleryPhoto::query()->count(),
        ]);
    }
}